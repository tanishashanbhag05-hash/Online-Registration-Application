FROM php:8.3-apache

WORKDIR /var/www/html

COPY index.php process.php .htaccess ./
COPY css/ ./css/
COPY js/ ./js/

EXPOSE 80

CMD ["sh", "-c", "PORT=${PORT:-80}; sed -i \"s/Listen 80/Listen $PORT/\" /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:$PORT>/\" /etc/apache2/sites-available/000-default.conf && apache2-foreground"]
