FROM centos:7.9.2009

# Install for debug
RUN yum update -y && \
    yum install -y  wget telnet nano vim net-tools procps mlocate curl && \
    updatedb

RUN yum install -y php54-php php54-php-common php54-php-cli php54-php-mysql php54-php-pgsql php54-php-zip php54-php-yaml php54-php-xml php54-php-sqlite3 php54-php-soap php54-php-redis php54-php-oauth php54-php-mcrypt php54-php-mbstring php54-php-intl php54-php-imap php54-php-gd php54-php-curl php54-php-ldap php54-php-bcmath php54-php-dev php54-php-pdo php54-php-mssql php54-php-fpm

RUN yum install -y php54-php-pecl-mongo php54-php-pecl-mongodb php54-php-oci8 php54-php-odbc php54-php-pdo 

RUN yum install php54-php-fpm nginx -y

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



RUN sed -i 's/apache/nginx/g' /opt/remi/php54/root/etc/php-fpm.d/www.conf  && \
    sed -i 's/;listen.mode/listen.mode/g' /opt/remi/php54/root/etc/php-fpm.d/www.conf && \
    sed -i 's/;listen.owner = nobody/listen.owner = nginx/g' /opt/remi/php54/root/etc/php-fpm.d/www.conf && \
    sed -i 's/;listen.group = nobody/listen.group = nginx/g' /opt/remi/php54/root/etc/php-fpm.d/www.conf && \
    sed -i 's/127.0.0.1:9000/\/opt\/remi\/php54\/root\/var\/run\/php-fpm\/php5.4-fpm.sock/g' /opt/remi/php54/root/etc/php-fpm.d/www.conf 

# Install for debug
# RUN echo "short_open_tag = On" >> /opt/remi/php54/root/etc/php.ini && \
#     echo "date.timezone = UTC" >> /opt/remi/php54/root/etc/php.ini && \
#     # echo "error_reporting = E_ALL & ~E_DEPRECATED & ~E_STRICT" >> /opt/remi/php54/root/etc/php.ini && \
#     echo "error_reporting = 0" >> /opt/remi/php54/root/etc/php.ini && \
#     echo "display_errors = On" >> /opt/remi/php54/root/etc/php.ini && \
#     echo "display_startup_errors = ON" >> /opt/remi/php54/root/etc/php.ini && \
#     ln -sf /usr/bin/php54 /usr/bin/php

RUN echo "short_open_tag = On" >> /opt/remi/php54/root/etc/php.ini && \
    echo "date.timezone = UTC" >> /opt/remi/php54/root/etc/php.ini && \
    echo "error_reporting = 0" >> /opt/remi/php54/root/etc/php.ini && \
    echo "display_errors = Off" >> /opt/remi/php54/root/etc/php.ini && \
    echo "display_startup_errors = Off" >> /opt/remi/php54/root/etc/php.ini && \
    echo "disable_functions = phpinfo" >> /opt/remi/php54/root/etc/php.ini && \
    ln -sf /usr/bin/php54 /usr/bin/php

RUN chown nginx:nginx -R /opt/remi/php54/root/var/lib/php

COPY --chmod=755 --chown=1001:nogroup index.php /var/www/html/index.php 
COPY --chmod=755 --chown=1001:nogroup getenv.php /var/www/html/getenv.php
COPY --chmod=755 --chown=1001:nogroup .env /var/www/html/.env

COPY nginx.conf /etc/nginx/nginx.conf 

COPY default.conf /etc/nginx/conf.d/default.conf 

RUN usermod -u 1001 nginx
EXPOSE 80

# CMD /opt/remi/php54/root/usr/sbin/php-fpm && nginx -g 'daemon off;'

# Copy your entrypoint script
COPY --chmod=755 entrypoint.sh /entrypoint.sh
ENTRYPOINT ["/entrypoint.sh"]


# docker build -t phpn-php5.4.45:0.0.8 .
# docker run --rm -it phpn-php5.4.45:0.0.8 /bin/bash

# docker build -t phpn-php5.4.45:debug-0.0.8 .
# docker build -t phpn-php5.4.45:prod-0.0.8 .
