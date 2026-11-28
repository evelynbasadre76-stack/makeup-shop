# Despliegue en AWS (paso a paso)

> Reemplaza `TU_IP`, `tuproyecto.duckdns.org`, `tu-clave.pem` y las contraseñas por tus valores.

## 1. Infraestructura (consola de AWS)
1. **EC2 > Launch instance:** nombre `makeup-shop`, AMI **Ubuntu Server 24.04 LTS**, tipo **t3.small**, key pair nuevo (`.pem`), almacenamiento **gp3 de 20–30 GiB**.
2. **Security Group:** 22/TCP → *My IP*; 80/TCP y 443/TCP → 0.0.0.0/0. **No abrir el 3306.**
3. **Elastic IP:** EC2 > Elastic IPs > Allocate > Associate con la instancia.
4. Capturas: instancia *running*, Security Group, Elastic IP.

## 2. Acceso y servidor
```bash
chmod 400 tu-clave.pem
ssh -i tu-clave.pem ubuntu@TU_IP
sudo apt update && sudo apt install -y git
git clone https://github.com/TU-USUARIO/makeup-shop.git ~/makeup-shop
bash ~/makeup-shop/deploy/setup-servidor.sh
```
(Sin Git: `scp -i tu-clave.pem makeup-shop.zip ubuntu@TU_IP:~` y `unzip` en el servidor.)

## 3. Proyecto en /var/www
```bash
sudo mkdir -p /var/www/makeup-shop
sudo cp -r ~/makeup-shop/. /var/www/makeup-shop/
cd /var/www/makeup-shop
sudo cp .env.example .env
sudo nano .env            # APP_URL=https://tuproyecto.duckdns.org, DB_*, YAPE_*
sudo chown -R www-data:www-data /var/www/makeup-shop
sudo chmod 640 .env
sudo chmod -R 775 storage public/assets/img
sudo usermod -aG www-data ubuntu     # para que el cron (usuario ubuntu) lea el .env; cierra y abre la sesión SSH
```

## 4. Base de datos (usuario dedicado)
```bash
sudo mysql -e "CREATE USER 'makeup_user'@'localhost' IDENTIFIED BY 'UnaClaveRobusta#2026'; \
  GRANT ALL PRIVILEGES ON makeup_shop_cloud.* TO 'makeup_user'@'localhost'; FLUSH PRIVILEGES;"
sudo mysql < /var/www/makeup-shop/database/makeup_shop_cloud.sql
sudo mysql -e "USE makeup_shop_cloud; SHOW TABLES;"      # deben salir 12 tablas
```
La misma clave debe estar en `DB_PASS` del `.env`.

## 5. Apache
```bash
sudo cp /var/www/makeup-shop/deploy/apache-vhost.conf /etc/apache2/sites-available/makeup-shop.conf
sudo nano /etc/apache2/sites-available/makeup-shop.conf     # cambia ServerName
sudo a2dissite 000-default.conf && sudo a2ensite makeup-shop.conf
sudo apache2ctl configtest && sudo systemctl reload apache2
```
`DocumentRoot` apunta a `/var/www/makeup-shop/public`: el código, `.env` y `database/` no son accesibles desde Internet.

## 6. Dominio y HTTPS
1. En https://www.duckdns.org crea el subdominio y apunta a tu **Elastic IP**.
2. Verifica: `nslookup tuproyecto.duckdns.org` (o `dig`).
3. Certificado y redirección:
```bash
sudo certbot --apache -d tuproyecto.duckdns.org --redirect
sudo certbot renew --dry-run
```
4. Comprueba candado válido, redirección HTTP→HTTPS y que no haya contenido mixto.

## 7. Respaldo automático
```bash
aws configure                       # o asigna un rol IAM con acceso a S3 a la instancia
aws s3 mb s3://TU-BUCKET-DE-RESPALDOS
sudo nano /var/www/makeup-shop/deploy/backup.sh    # revisa BUCKET
bash /var/www/makeup-shop/deploy/backup.sh      # prueba manual (como usuario ubuntu)
crontab -e                          # pega la línea de deploy/crontab.txt
```
Prueba de restauración: ver `docs/RESPALDO_RPO_RTO.md`.

## 8. Monitoreo
Sigue `deploy/monitoreo-cloudwatch.md` (alarma de estado y CPU con aviso por correo).

## 9. Verificación final (checklist del Anexo B)
- [ ] `https://tuproyecto.duckdns.org` abre con candado y redirige desde http
- [ ] `/auth/login` entra con `admin@makeup.com` / `Admin123`
- [ ] CRUD de productos y categorías funcionando
- [ ] `https://tuproyecto.duckdns.org/.env` y `/database/makeup_shop_cloud.sql` dan **404** (no existen en `public/`)
- [ ] `sudo ss -tlnp | grep 3306` muestra MySQL solo en 127.0.0.1
- [ ] Backup en S3 y restauración probada
- [ ] Alarma de CloudWatch creada
- [ ] Probado desde otro dispositivo/red

## 10. Al terminar
Detén la instancia, conserva un **snapshot** del volumen y libera la Elastic IP si ya no se usa (cobra si queda sin asociar).
