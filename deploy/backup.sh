#!/usr/bin/env bash
# Respaldo automático: base de datos + archivos subidos + .env, y copia a S3 (fuera de la instancia).
# Se ejecuta por cron (ver deploy/crontab.txt). Requiere: awscli configurado (rol IAM de la instancia o aws configure).
set -euo pipefail

PROYECTO="/var/www/makeup-shop"
DESTINO="$PROYECTO/storage/backups"
BUCKET="${BACKUP_BUCKET:-s3://TU-BUCKET-DE-RESPALDOS/makeup-shop}"
RETENCION_DIAS=7
FECHA=$(date +%Y%m%d-%H%M%S)

# Lee las credenciales de la base desde el .env (no se escriben en este script)
set -a; source <(grep -E '^(DB_HOST|DB_NAME|DB_USER|DB_PASS)=' "$PROYECTO/.env"); set +a

mkdir -p "$DESTINO"

# 1. Base de datos
mysqldump --no-tablespaces --single-transaction --routines -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" \
    | gzip > "$DESTINO/db-$FECHA.sql.gz"

# 2. Archivos del proyecto que no están en Git: imágenes subidas y .env
tar -czf "$DESTINO/archivos-$FECHA.tar.gz" -C "$PROYECTO" public/assets/img .env

# 3. Copia fuera de la instancia (S3)
aws s3 cp "$DESTINO/db-$FECHA.sql.gz" "$BUCKET/"
aws s3 cp "$DESTINO/archivos-$FECHA.tar.gz" "$BUCKET/"

# 4. Limpieza de copias locales antiguas
find "$DESTINO" -type f \( -name 'db-*.sql.gz' -o -name 'archivos-*.tar.gz' \) -mtime +$RETENCION_DIAS -delete

echo "[$(date '+%F %T')] Respaldo OK: db-$FECHA.sql.gz, archivos-$FECHA.tar.gz"
