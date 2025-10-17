FROM centos:7.9.2009

# Install for debug
RUN yum update -y && \
    yum install -y  wget telnet nano vim net-tools procps mlocate curl && \
    updatedb

RUN yum install -y php55-php php55-php-common php55-php-cli php55-php-mysql php55-php-pgsql php55-php-zip php55-php-yaml php55-php-xml php55-php-sqlite3 php55-php-soap php55-php-redis php55-php-oauth php55-php-mcrypt php55-php-mbstring php55-php-intl php55-php-imap php55-php-gd php55-php-curl php55-php-ldap php55-php-bcmath php55-php-dev php55-php-pdo php55-php-mssql php55-php-fpm

RUN yum install -y php55-php-pecl-mongo php55-php-pecl-mongodb php55-php-oci8 php55-php-odbc php55-php-pdo 

RUN yum install php55-php-fpm nginx -y

# RUN wget https://www.oracle.com/database/technologies/instant-client/linux-x86-64-downloads.html
COPY oracle /tmp/

RUN yum install -y libaio && \
    rpm -ivh /tmp/oracle-instantclient12.1-basic-12.1.0.2.0-1.x86_64.rpm && \
    rpm -ivh /tmp/oracle-instantclient12.1-devel-12.1.0.2.0-1.x86_64.rpm && \
    echo "/usr/lib/oracle/12.1/client64/lib" >> /etc/ld.so.conf.d/oracle-instantclient.conf

ENV LD_LIBRARY_PATH=/usr/lib/oracle/12.1/client64/lib:$LD_LIBRARY_PATH

RUN yum install -y openssl openssl-devel

# /usr/lib/oracle/12.1/client64/lib/libclntsh.so.12.1

# Redirect logs to Docker's stdout/stderr
RUN ln -sf /dev/stdout /var/log/nginx/access.log && \
    ln -sf /dev/stderr /var/log/nginx/error.log



RUN sed -i 's/apache/nginx/g' /opt/remi/php55/root/etc/php-fpm.d/www.conf  && \
    sed -i 's/;listen.mode/listen.mode/g' /opt/remi/php55/root/etc/php-fpm.d/www.conf && \
    sed -i 's/;listen.owner = nobody/listen.owner = nginx/g' /opt/remi/php55/root/etc/php-fpm.d/www.conf && \
    sed -i 's/;listen.group = nobody/listen.group = nginx/g' /opt/remi/php55/root/etc/php-fpm.d/www.conf && \
    sed -i 's/127.0.0.1:9000/\/opt\/remi\/php55\/root\/var\/run\/php-fpm\/php5.5-fpm.sock/g' /opt/remi/php55/root/etc/php-fpm.d/www.conf 

# Install for debug
# RUN echo "short_open_tag = On" >> /opt/remi/php55/root/etc/php.ini && \
#     echo "date.timezone = UTC" >> /opt/remi/php55/root/etc/php.ini && \
#     # echo "error_reporting = E_ALL & ~E_DEPRECATED & ~E_STRICT" >> /opt/remi/php55/root/etc/php.ini && \
#     echo "error_reporting = 0" >> /opt/remi/php55/root/etc/php.ini && \
#     echo "display_errors = On" >> /opt/remi/php55/root/etc/php.ini && \
#     echo "display_startup_errors = ON" >> /opt/remi/php55/root/etc/php.ini && \
#     ln -sf /usr/bin/php55 /usr/bin/php

RUN echo "short_open_tag = Off" >> /opt/remi/php55/root/etc/php.ini && \
    echo "date.timezone = UTC" >> /opt/remi/php55/root/etc/php.ini && \
    echo "error_reporting = 0" >> /opt/remi/php55/root/etc/php.ini && \
    echo "display_errors = Off" >> /opt/remi/php55/root/etc/php.ini && \
    echo "display_startup_errors = Off" >> /opt/remi/php55/root/etc/php.ini && \
    echo "disable_functions = phpinfo" >> /opt/remi/php55/root/etc/php.ini && \
    ln -sf /usr/bin/php55 /usr/bin/php

RUN chown nginx:nginx -R /opt/remi/php55/root/var/lib/php

COPY --chmod=755 --chown=1001:nogroup index.php /var/www/html/index.php 
COPY --chmod=755 --chown=1001:nogroup getenv.php /var/www/html/getenv.php
COPY --chmod=755 --chown=1001:nogroup .env /var/www/html/.env

COPY nginx.conf /etc/nginx/nginx.conf 

COPY default.conf /etc/nginx/conf.d/default.conf 

RUN usermod -u 1001 nginx
EXPOSE 80

# CMD /opt/remi/php55/root/usr/sbin/php-fpm && nginx -g 'daemon off;'

# Copy your entrypoint script
COPY --chmod=755 entrypoint.sh /entrypoint.sh
ENTRYPOINT ["/entrypoint.sh"]


# docker build -t phpn-php5.5.38:0.0.10 .
# docker run --rm -it phpn-php5.5.38:0.0.7 /bin/bash

# docker build -t phpn-php5.5.38:debug-0.0.10 .
# docker build -t phpn-php5.5.38:prod-0.0.10 .
