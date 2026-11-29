#!/usr/bin/env bash
# Prepara una instancia Ubuntu 24.04 con Apache, PHP y MySQL.
# Uso (como usuario ubuntu):  bash deploy/setup-servidor.sh
set -euo pipefail

sudo apt update && sudo apt upgrade -y
sudo apt install -y apache2 mysql-server php libapache2-mod-php php-mysql php-mbstring \
    php-curl php-xml php-zip unzip git certbot python3-certbot-apache
sudo a2enmod rewrite headers
sudo systemctl enable --now apache2 mysql

# Seguridad SSH: solo clave, sin root
sudo sed -i 's/^#\?PasswordAuthentication.*/PasswordAuthentication no/' /etc/ssh/sshd_config
sudo sed -i 's/^#\?PermitRootLogin.*/PermitRootLogin no/' /etc/ssh/sshd_config
sudo systemctl restart ssh

echo "Listo. Siguiente paso: crear la base de datos, copiar el proyecto a /var/www/makeup-shop (ver README, sección Despliegue)."
sudo snap install aws-cli --classic
sudo snap install aws-cli --classic
