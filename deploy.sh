#!/usr/bin/env bash
# ------------------------------------------------------------------
#  Deen The Bookman - server setup / update script for cPanel Terminal
#
#  Usage (in cPanel -> Terminal, inside the project folder):
#      bash deploy.sh            first install or update
#      bash deploy.sh --demo     first install + sample books, posts & reviews
#
#  Safe to run again after every update: it only adds what is missing.
# ------------------------------------------------------------------
set -euo pipefail
cd "$(dirname "$0")"

green() { printf '\033[32m%s\033[0m\n' "$*"; }
yellow() { printf '\033[33m%s\033[0m\n' "$*"; }
red() { printf '\033[31m%s\033[0m\n' "$*"; }
trap 'red "Stopped: the step above failed. Read the message, fix it, then run: bash deploy.sh"' ERR

DEMO=0
[ "${1:-}" = "--demo" ] && DEMO=1

# 1. Find PHP 8.2+ (cPanel's default "php" command can be older than the website's PHP)
PHP="${PHP:-php}"
php_ok() { [ -x "$(command -v "$1" 2>/dev/null || echo "$1")" ] && [ "$("$1" -r 'echo PHP_VERSION_ID >= 80200 ? 1 : 0;' 2>/dev/null)" = "1" ]; }
if ! php_ok "$PHP"; then
  for v in 84 83 82; do
    for b in "/opt/cpanel/ea-php$v/root/usr/bin/php" "/usr/local/bin/ea-php$v" "/opt/alt/php$v/usr/bin/php"; do
      if php_ok "$b"; then PHP="$b"; break 2; fi
    done
  done
fi
if ! php_ok "$PHP"; then
  red "PHP 8.2 or newer was not found. In cPanel open 'MultiPHP Manager', select PHP 8.2+, then run again."
  exit 1
fi
green "1/7  Using $("$PHP" -r 'echo "PHP ".PHP_VERSION;') ($PHP)"

# 2. Required PHP extensions
missing=""
MODULES="$("$PHP" -m | tr '[:upper:]' '[:lower:]')"
for ext in pdo_mysql mbstring openssl fileinfo tokenizer xml dom ctype curl; do
  grep -qx "$ext" <<< "$MODULES" || missing="$missing $ext"
done
if [ -n "$missing" ]; then
  red "Missing PHP extensions:$missing"
  red "Enable them in cPanel -> 'Select PHP Version' -> Extensions (or ask your host), then run again."
  exit 1
fi
green "2/7  PHP extensions OK"

# 2b. PHP packages (vendor/). Missing after a GitHub clone; refreshed when composer.lock changes.
if [ ! -f vendor/autoload.php ] || [ composer.lock -nt vendor/autoload.php ]; then
  yellow "     Installing PHP packages with Composer (first time takes 1-2 minutes)..."
  if command -v composer >/dev/null 2>&1 && php_ok php; then
    COMPOSER_RUN=(composer)
  else
    if [ ! -f composer.phar ]; then
      if command -v curl >/dev/null 2>&1; then
        curl -sSfL -o composer.phar https://getcomposer.org/download/latest-stable/composer.phar
      else
        "$PHP" -r "copy('https://getcomposer.org/download/latest-stable/composer.phar', 'composer.phar');"
      fi
    fi
    COMPOSER_RUN=("$PHP" composer.phar)
  fi
  "${COMPOSER_RUN[@]}" install --no-dev --optimize-autoloader --no-interaction --no-progress
  touch vendor/autoload.php
  green "     PHP packages installed"
fi

# 3. .env file
if [ ! -f .env ]; then
  cp .env.example .env
  chmod 600 .env
  yellow "3/7  Created .env from .env.example."
  yellow "     Edit it now:  nano .env   (set APP_URL, DB_DATABASE, DB_USERNAME, DB_PASSWORD and MAIL_* values)"
  yellow "     Then run:     bash deploy.sh"
  exit 0
fi
if grep -qE '^DB_PASSWORD=$' .env || grep -qE '^DB_DATABASE=cpaneluser_bookshop$' .env; then
  red "3/7  .env still has the example database settings. Edit it with:  nano .env   then run again."
  exit 1
fi
if ! grep -qE '^APP_KEY=base64:.+' .env; then
  "$PHP" artisan key:generate --force --no-interaction
fi
chmod 600 .env
green "3/7  .env OK"

# 4. Folder permissions (folders 755, files 644; storage, cache and uploads writable by you)
mkdir -p storage/framework/{cache/data,sessions,views} storage/logs storage/app bootstrap/cache public/uploads/books public/uploads/posts
find storage bootstrap/cache public/uploads -type d -exec chmod 755 {} +
find storage bootstrap/cache public/uploads -type f ! -name '.env' -exec chmod 644 {} +
green "4/7  Permissions set"

# 5. Database: create/upgrade tables, add categories (existing data is kept)
"$PHP" artisan optimize:clear --no-interaction >/dev/null
"$PHP" artisan migrate --force --no-interaction
"$PHP" artisan db:seed --force --no-interaction
if [ "$DEMO" = "1" ]; then
  "$PHP" artisan db:seed --class=DemoSeeder --force --no-interaction
  yellow "     Sample books, blog posts and reviews added - replace them before you advertise the shop."
fi
# The web installer is not needed when deploying from the Terminal: lock it.
touch storage/app/installed.lock
green "5/7  Database ready"

# 6. Admin account (only asked the first time)
if ! "$PHP" artisan shop:admin-exists --no-interaction >/dev/null 2>&1; then
  yellow "6/7  No admin account yet - let's create one."
  read -r -p "     Admin email: " ADMIN_EMAIL
  "$PHP" artisan shop:admin "$ADMIN_EMAIL" --name="Admin"
else
  green "6/7  Admin account exists"
fi

# 7. Speed: cache config, routes and views
"$PHP" artisan config:cache --no-interaction >/dev/null
"$PHP" artisan route:cache --no-interaction >/dev/null
"$PHP" artisan view:cache --no-interaction >/dev/null
green "7/7  Caches built"

APP_URL="$(grep -E '^APP_URL=' .env | cut -d= -f2- | tr -d '"')"
echo
green "Done! Open ${APP_URL:-your website} - admin panel: ${APP_URL:-}/admin"
yellow "If you edit .env later, run:  bash deploy.sh   (or: $PHP artisan config:cache)"
