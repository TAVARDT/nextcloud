#!/bin/bash
# ----------------------------------------------------------------------
# TAVARDT Elite Nextcloud System Cron
# ----------------------------------------------------------------------
# Description: In B2B environments, AJAX-based cron is unreliable and slow.
# This script executes Nextcloud's background tasks directly at the OS level.
#
# Instructions:
# 1. Login as root
# 2. Edit www-data crontab: crontab -u www-data -e
# 3. Add: */5 * * * * /usr/bin/php /var/www/nextcloud/cron.php >/dev/null 2>&1
# ----------------------------------------------------------------------

NC_DIR="/var/www/nextcloud"
PHP_BIN="/usr/bin/php"
WEB_USER="www-data"

# This script is a wrapper for manual triggering or complex logging.
# In a true Elite environment, the crontab handles it directly.

echo "[TAVARDT] Executing Nextcloud Background Tasks..."

# Verify execution as correct user
if [ "$(id -u)" -eq 0 ]; then
    echo "Running as root. Switching to $WEB_USER..."
    su -s /bin/bash -c "$PHP_BIN -f $NC_DIR/cron.php" $WEB_USER
else
    # Running as web user directly
    $PHP_BIN -f $NC_DIR/cron.php
fi

echo "[TAVARDT] Nextcloud Tasks Complete."
