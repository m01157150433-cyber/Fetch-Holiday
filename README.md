# Fetch Holiday

Penang public holiday lookup tool (PHP + MySQL-ready static dataset).

## Features

- Browse Penang public holidays by year
- Month list + interactive calendar
- Next-holiday countdown
- Built-in dataset for 2026–2028, with live scrape / HTML import fallback

## Stack

- Frontend: HTML, CSS, JavaScript
- Backend: PHP
- Data: JSON dataset + optional cache / live fetch from publicholidays.com.my

## Run (XAMPP)

1. Place this folder under `htdocs` (e.g. `C:\xampp\htdocs\Fetch_Holiday`)
2. Start Apache
3. Open `http://localhost/Fetch_Holiday/`

## Main files

| File | Role |
|------|------|
| `index.php` | App homepage UI |
| `api.php` | Holiday API (dataset / cache / scrape) |
| `data/penang_holidays.json` | Built-in holiday dataset |
| `getpublicholiday.php` | Redirects to `index.php` |
