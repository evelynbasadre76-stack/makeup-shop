# Respaldo, monitoreo y continuidad

## Estrategia de respaldo
| Elemento | Qué se respalda | Cómo | Dónde | Frecuencia | Retención |
|---|---|---|---|---|---|
| Base de datos | `mysqldump` comprimido | `deploy/backup.sh` (cron) | Local + **S3** | Diario 02:00 | 7 días local |
| Archivos | Imágenes subidas y `.env` | `tar.gz` en el mismo script | Local + **S3** | Diario 02:00 | 7 días local |
| Instancia | Snapshot del volumen EBS | Consola EC2 > Snapshots | AWS | Al finalizar el proyecto | Manual |
| Código | Repositorio Git | GitHub | GitHub | Cada commit | Historial completo |

## RPO y RTO
- **RPO (pérdida máxima aceptable de datos): 24 horas** — el respaldo es diario. Para reducirlo, cambiar el cron a cada 6 h (RPO = 6 h).
- **RTO (tiempo máximo para volver a operar): 1 hora** — lanzar/arrancar la instancia, `restore.sh` (base + archivos) y verificar la URL. Si se pierde toda la instancia: crear otra con `deploy/setup-servidor.sh`, clonar el repo, crear `.env` y restaurar.

## Prueba de restauración (documentar con capturas)
1. `bash deploy/backup.sh` → captura de la salida y del objeto en S3.
2. Anotar el número de ventas: `mysql -e "SELECT COUNT(*) FROM makeup_shop_cloud.ventas;"`.
3. Simular el desastre en una base de prueba (por ejemplo `DROP TABLE ventas`) o restaurar en una base nueva `makeup_shop_cloud_test`.
4. `bash deploy/restore.sh db-AAAAMMDD-HHMMSS.sql.gz archivos-AAAAMMDD-HHMMSS.tar.gz`.
5. Repetir el conteo y comprobar el login y un listado en la URL pública → captura del resultado.

## Monitoreo y logs
- **CloudWatch + SNS:** alarma `StatusCheckFailed` y alarma de CPU (ver `deploy/monitoreo-cloudwatch.md`).
- **Logs del servidor:** `/var/log/apache2/makeup-access.log` y `makeup-error.log`.
- **Logs de la aplicación:** `storage/logs/app-AAAA-MM-DD.log` (errores 500, accesos denegados, solicitudes CSRF rechazadas) y `storage/logs/php-error.log`.
- **Bitácora en base de datos:** tabla `bitacora` (inicios de sesión y acciones del panel), visible solo para el administrador.
