<?php
/**
 * Penang Public Holidays API
 * Sources (in order): built-in dataset → local cache → live scrape
 */
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

function json_out(array $payload, int $code = 200): void {
    http_response_code($code);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function normalize_holiday_row(string $date, string $weekday, string $name): ?array {
    $date = trim(preg_replace('/\s+/', ' ', $date));
    $weekday = trim($weekday);
    $name = trim(preg_replace('/\s+/', ' ', $name));

    if (!preg_match('/^\d{1,2}\s+[A-Za-z]{3}$/', $date)) return null;
    if ($name === '' || preg_match('/^(date|day|holiday)$/i', $name)) return null;
    // Skip footer notes accidentally scraped as rows
    if (stripos($name, 'visit ') === 0 || stripos($name, 'the dates in this table') === 0) return null;

    return ['date' => $date, 'weekday' => $weekday, 'holiday' => $name];
}

function dedupe_holidays(array $holidays): array {
    $seen = [];
    $clean = [];
    foreach ($holidays as $h) {
        if (!is_array($h)) continue;
        $row = normalize_holiday_row(
            (string)($h['date'] ?? ''),
            (string)($h['weekday'] ?? ''),
            (string)($h['holiday'] ?? '')
        );
        if (!$row) continue;
        $key = strtolower($row['date'] . '|' . $row['holiday']);
        if (isset($seen[$key])) continue;
        $seen[$key] = true;
        $clean[] = $row;
    }
    return $clean;
}

function parse_holidays_from_html(string $html, int $year): array {
    libxml_use_internal_errors(true);
    $dom = new DOMDocument();
    @$dom->loadHTML('<?xml encoding="UTF-8">' . $html);
    libxml_clear_errors();
    $xpath = new DOMXPath($dom);

    // Prefer the table under the matching year heading (multi-year page layout)
    $headingQuery = sprintf(
        "//*[self::h1 or self::h2 or self::h3][contains(translate(normalize-space(.), 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), '%d public holidays')]",
        $year
    );
    $headings = $xpath->query($headingQuery);
    if ($headings && $headings->length > 0) {
        $table = $xpath->query("following::table[contains(concat(' ', normalize-space(@class), ' '), ' publicholidays ')][1]", $headings->item(0));
        if (!$table || $table->length === 0) {
            $table = $xpath->query('following::table[1]', $headings->item(0));
        }
        if ($table && $table->length > 0) {
            return extract_rows_from_table($xpath, $table->item(0));
        }
    }

    // On multi-year pages, do NOT guess another year's table.
    $yearMentions = $xpath->query(sprintf(
        "//*[self::h1 or self::h2 or self::h3][contains(translate(normalize-space(.), 'ABCDEFGHIJKLMNOPQRSTUVWXYZ', 'abcdefghijklmnopqrstuvwxyz'), 'public holidays')]"
    ));
    $multiYearPage = $yearMentions && $yearMentions->length > 1;
    if ($multiYearPage) {
        return [];
    }

    // Single-year page fallback: use the main holidays table
    $tables = $xpath->query("//table[contains(concat(' ', normalize-space(@class), ' '), ' publicholidays ')]");
    if ($tables && $tables->length > 0) {
        return extract_rows_from_table($xpath, $tables->item(0));
    }

    return [];
}

function extract_rows_from_table(DOMXPath $xpath, DOMNode $table): array {
    $rows = $xpath->query('.//tr', $table);
    $holidays = [];
    if (!$rows) return [];

    foreach ($rows as $row) {
        $cells = $row->getElementsByTagName('td');
        if ($cells->length < 3) continue;
        $rowData = normalize_holiday_row(
            $cells->item(0)->textContent ?? '',
            $cells->item(1)->textContent ?? '',
            $cells->item(2)->textContent ?? ''
        );
        if ($rowData) $holidays[] = $rowData;
    }
    return dedupe_holidays($holidays);
}

function http_get(string $url): array {
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 25,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_ENCODING => '',
        CURLOPT_HTTPHEADER => [
            'Accept: text/html,application/xhtml+xml',
            'Accept-Language: en-MY,en;q=0.9',
        ],
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
    ]);
    $html = curl_exec($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);
    return [$html, $httpCode, $curlError];
}

function looks_like_cloudflare(string $html): bool {
    $lower = strtolower($html);
    return strpos($lower, 'just a moment') !== false
        || strpos($lower, '/cdn-cgi/challenge-platform') !== false
        || strpos($lower, 'cf-mitigated') !== false;
}

$year = isset($_GET['year']) ? (int)$_GET['year'] : (int)date('Y');

if ($year < 2018 || $year > 2030) {
    json_out(['success' => false, 'error' => 'Invalid year. Allowed range: 2018–2030.']);
}

// --- POST: save cache ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $raw = file_get_contents('php://input');
    $payload = json_decode($raw, true);
    if (!is_array($payload) || ($payload['action'] ?? '') !== 'cache') {
        json_out(['success' => false, 'error' => 'Invalid request']);
    }

    $pYear = isset($payload['year']) ? (int)$payload['year'] : 0;
    if ($pYear < 2018 || $pYear > 2030) {
        json_out(['success' => false, 'error' => 'Invalid year']);
    }

    $clean = dedupe_holidays(is_array($payload['holidays'] ?? null) ? $payload['holidays'] : []);
    if (empty($clean)) {
        json_out(['success' => false, 'error' => 'No valid holidays to cache']);
    }

    $cacheDir = __DIR__ . '/data/cache';
    if (!is_dir($cacheDir)) {
        @mkdir($cacheDir, 0777, true);
    }
    $cacheFile = $cacheDir . '/penang_' . $pYear . '.json';
    $ok = @file_put_contents(
        $cacheFile,
        json_encode(['year' => $pYear, 'holidays' => $clean], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
    );
    if ($ok === false) {
        json_out(['success' => false, 'error' => 'Failed to write cache file']);
    }

    json_out(['success' => true, 'year' => $pYear, 'count' => count($clean)]);
}

// --- 1) Built-in dataset ---
$datasetFile = __DIR__ . '/data/penang_holidays.json';
if (file_exists($datasetFile)) {
    $dataset = json_decode(@file_get_contents($datasetFile), true);
    if (is_array($dataset) && isset($dataset[(string)$year]) && is_array($dataset[(string)$year])) {
        $holidays = dedupe_holidays($dataset[(string)$year]);
        if (!empty($holidays)) {
            json_out([
                'success' => true,
                'year' => $year,
                'holidays' => $holidays,
                'source' => 'dataset'
            ]);
        }
    }
}

// --- 2) Local cache ---
$cacheDir = __DIR__ . '/data/cache';
if (!is_dir($cacheDir)) {
    @mkdir($cacheDir, 0777, true);
}
$cacheFile = $cacheDir . '/penang_' . $year . '.json';
$forceRefresh = isset($_GET['refresh']) && $_GET['refresh'] === '1';

if (!$forceRefresh && file_exists($cacheFile)) {
    $cached = json_decode(@file_get_contents($cacheFile), true);
    if (is_array($cached) && isset($cached['holidays']) && is_array($cached['holidays'])) {
        $holidays = dedupe_holidays($cached['holidays']);
        if (!empty($holidays)) {
            json_out([
                'success' => true,
                'year' => $year,
                'holidays' => $holidays,
                'source' => 'cache'
            ]);
        }
    }
}

// --- 3) Live scrape (URL patterns that actually work today) ---
$urls = [
    'https://publicholidays.com.my/penang/',                 // current multi-year page
    'https://publicholidays.com.my/Penang/',                 // legacy casing
    'https://publicholidays.com.my/penang/' . $year . '/',   // possible year path
    'https://publicholidays.com.my/Penang/' . $year . '-dates/', // old pattern
];

$lastError = 'Could not fetch holiday data.';
$sawOkPageWithoutYear = false;

foreach ($urls as $url) {
    [$html, $httpCode, $curlError] = http_get($url);

    if ($html === false || $curlError) {
        $lastError = 'Fetch failed: ' . ($curlError ?: 'Unknown error');
        continue;
    }
    if ($httpCode !== 200) {
        $lastError = 'HTTP error: ' . $httpCode;
        continue;
    }
    if (looks_like_cloudflare($html)) {
        $lastError = 'Blocked by Cloudflare. Use the fallback importer, or rely on the built-in dataset / cache.';
        continue;
    }

    $holidays = parse_holidays_from_html($html, $year);
    if (empty($holidays)) {
        $sawOkPageWithoutYear = true;
        $lastError = 'No holidays found for ' . $year;
        continue;
    }

    @file_put_contents(
        $cacheFile,
        json_encode(['year' => $year, 'holidays' => $holidays], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
    );

    json_out([
        'success' => true,
        'year' => $year,
        'holidays' => $holidays,
        'source' => 'live'
    ]);
}

$hint = ' Tip: choose 2026–2028 (built-in ready), or paste HTML via the fallback importer.';
if ($sawOkPageWithoutYear) {
    json_out([
        'success' => false,
        'error' => 'No published holiday list for ' . $year . ' yet.' . $hint
    ]);
}

json_out([
    'success' => false,
    'error' => $lastError . $hint
]);
