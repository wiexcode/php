FROM nginx:1.22

# Install for debug
RUN apt-get update  && \
    apt-get install -y wget telnet nano vim net-tools procps mlocate  && \
    updatedb 

RUN wget https://packages.sury.org/php/apt.gpg -O /usr/share/keyrings/deb.sury.org-php.gpg  && \
    osname=`grep VERSION_CODENAME /etc/os-release | cut -d= -f2`  && \
    echo "deb [signed-by=/usr/share/keyrings/deb.sury.org-php.gpg] https://packages.sury.org/php/ ${osname} main" > /etc/apt/sources.list.d/deb.sury.org.list 

RUN apt-get update  && \
    apt-get install -y php8.2-fpm  && \
    updatedb 

RUN apt-get install -y php8.2 php8.2-common php8.2-cli php8.2-mysql php8.2-pgsql php8.2-zip php8.2-yaml php8.2-xml php8.2-sqlite3 php8.2-soap php8.2-redis php8.2-oauth php8.2-mcrypt php8.2-mbstring php8.2-intl php8.2-imap php8.2-gd php8.2-curl php8.2-ldap php8.2-bcmath php8.2-dev php8.2-fpm

RUN apt-get install -y php8.2-bz2 php8.2-rdkafka php8.2-mongodb php8.2-mailparse php8.2-memcache php8.2-memcached php8.2-snmp php8.2-uploadprogress php8.2-fpm


# install sqlsrv & pdo_sqlsrv
RUN curl -s https://packages.microsoft.com/keys/microsoft.asc | apt-key add - && \
    bash -c "curl -s https://packages.microsoft.com/config/debian/11/prod.list > /etc/apt/sources.list.d/mssql-release.list" && \
    apt-get update -y && \
    ACCEPT_EULA=Y apt -y install msodbcsql18 && \
    ACCEPT_EULA=Y apt -y install mssql-tools18 && \
    apt -y install unixodbc-dev && \
    wget https://pecl.php.net/get/pdo_sqlsrv-5.12.0.tgz && \
    wget https://pecl.php.net/get/sqlsrv-5.12.0.tgz && \
    tar -xvf pdo_sqlsrv-5.12.0.tgz && \
    tar -xvf sqlsrv-5.12.0.tgz && \
    cd sqlsrv-5.12.0 && \
    /usr/bin/phpize8.2 && \
    ./configure --with-php-config=/usr/bin/php-config8.2 && \
    make && \
    make install && \
    printf "; priority=20\nextension=sqlsrv.so\n" > /etc/php/8.2/mods-available/sqlsrv.ini && \
    phpenmod -v 8.2 sqlsrv && \
    cd /pdo_sqlsrv-5.12.0 && \
    /usr/bin/phpize8.2 && \
    ./configure --with-php-config=/usr/bin/php-config8.2 && \
    make && \
    make install && \
    printf "; priority=30\nextension=pdo_sqlsrv.so\n" > /etc/php/8.2/mods-available/pdo_sqlsrv.ini && \
    phpenmod -v 8.2 pdo_sqlsrv


RUN sed -i 's/www-data/nginx/g' /etc/php/8.2/fpm/pool.d/www.conf  && \
    sed -i 's/;listen.mode/listen.mode/g' /etc/php/8.2/fpm/pool.d/www.conf 

RUN sed -i 's/--nodaemonize/--allow-to-run-as-root --nodaemonize/g' /lib/systemd/system/php8.2-fpm.service 

RUN mkdir -p /var/cache/nginx/client_temp && \
    chown nginx:nginx -R /var/cache/  && \
    mkdir -p /run/php/  && \
    chown nginx:nginx -R /var/run && \
    chown nginx:nginx -R /run && \
    chown nginx:nginx /lib/systemd/system/php8.2-fpm.service  && \
    chown nginx:nginx /etc/systemd/system/multi-user.target.wants/php8.2-fpm.service  && \
    chown nginx:nginx /usr/sbin/php-fpm8.2  && \
    chown nginx:nginx /etc/php/8.2/fpm/php-fpm.conf  && \
    chown nginx:nginx -R /etc/php/8.2/  && \
    chown nginx:nginx /var/log  && \
    chown nginx:nginx /usr/lib/php/php-fpm-socket-helper  && \
    mkdir -p /var/www/html  && \
    chown nginx:nginx -R /var/www 

COPY index.php /var/www/html/index.php 

COPY nginx.conf /etc/nginx/nginx.conf 

COPY default.conf /etc/nginx/conf.d/default.conf 

RUN echo "short_open_tag = On" >> /etc/php/8.2/cli/php.ini && \
    echo "short_open_tag = On" >> /etc/php/8.2/fpm/php.ini

RUN apt-get install -y php8.2 php8.2-common php8.2-cli php8.2-bz2 php8.2-rdkafka php8.2-mongodb php8.2-mailparse php8.2-memcache php8.2-memcached php8.2-snmp php8.2-uploadprogress php8.2-fpm


RUN usermod -u 1001 nginx
EXPOSE 80

#USER nginx
#CMD /usr/sbin/php-fpm8.2 --fpm-config /etc/php/8.2/fpm/php-fpm.conf && nginx -g 'daemon off;' 
#USER root
CMD service php8.2-fpm start && nginx -g 'daemon off;'

# CMD ["/bin/sh" "-c" "/usr/sbin/php-fpm8.2 --fpm-config /etc/php/8.2/fpm/php-fpm.conf  && nginx -g 'daemon off;'"]
# CMD /usr/sbin/php-fpm8.2 --fpm-config /etc/php/8.2/fpm/php-fpm.conf && nginx -g 'daemon off;' 
# CMD service php8.2-fpm start  && nginx -g 'daemon off;'


# docker build -t phpn-php8.2:0.0.4 .
# docker run -it -p 80:80 phpn-php8.2:0.0.1 /bin/bash
