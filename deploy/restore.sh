#!/usr/bin/env bash
# Restaura un respaldo. Uso:
#   bash deploy/restore.sh db-20261127-020000.sql.gz [archivos-20261127-020000.tar.gz]
# Los archivos se buscan en storage/backups; si no están, se descargan de S3.
set -euo pipefail

PROYECTO="/var/www/makeup-shop"
DESTINO="$PROYECTO/storage/backups"
BUCKET="${BACKUP_BUCKET:-s3://TU-BUCKET-DE-RESPALDOS/makeup-shop}"
DB_FILE="${1:?Indica el archivo .sql.gz}"
FILES_FILE="${2:-}"

set -a; source <(grep -E '^(DB_HOST|DB_NAME|DB_USER|DB_PASS)=' "$PROYECTO/.env"); set +a
mkdir -p "$DESTINO"

[ -f "$DESTINO/$DB_FILE" ] || aws s3 cp "$BUCKET/$DB_FILE" "$DESTINO/"
echo "Restaurando base de datos desde $DB_FILE ..."
gunzip -c "$DESTINO/$DB_FILE" | mysql -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASS" "$DB_NAME"

if [ -n "$FILES_FILE" ]; then
    [ -f "$DESTINO/$FILES_FILE" ] || aws s3 cp "$BUCKET/$FILES_FILE" "$DESTINO/"
    echo "Restaurando archivos desde $FILES_FILE ..."
    tar -xzf "$DESTINO/$FILES_FILE" -C "$PROYECTO"
fi
echo "Restauración terminada. Verifica con: mysql -u $DB_USER -p $DB_NAME -e 'SHOW TABLES;'"
