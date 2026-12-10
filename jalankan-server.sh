#!/bin/bash
PHP_BIN="/Applications/XAMPP/xamppfiles/bin/php"
if ! command -v "$PHP_BIN" >/dev/null 2>&1; then
    PHP_BIN="php"
fi

echo "Menjalankan website Laravel di http://127.0.0.1:8000 ..."
echo "Login Admin: http://127.0.0.1:8000/login"
"$PHP_BIN" artisan serve --host=127.0.0.1 --port=8000
