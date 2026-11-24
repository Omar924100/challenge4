FROM php:8.1-apache
RUN docker-php-ext-install mysqli pdo_mysql
# Configuration CTF : sessions dans /tmp + open_basedir limite
# (empêche notamment la lecture de /proc/self/environ via LFI)
RUN { \
      echo "session.save_path = /tmp"; \
      echo "open_basedir = /var/www/html:/tmp"; \
    } > /usr/local/etc/php/conf.d/zz-ctf.ini
# Listing du repertoire /docs (legacy)
RUN { echo 'Options +Indexes'; } > /etc/apache2/conf-available/zz-indexes.conf \
 && a2enconf zz-indexes >/dev/null
COPY src/ /var/www/html/
