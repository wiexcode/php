FROM centos:7.9.2009

# Install for debug
RUN yum update -y && \
    yum install -y  wget telnet nano vim net-tools procps mlocate curl && \
    updatedb

RUN yum install -y php74-php php74-php-common php74-php-cli php74-php-mysql php74-php-pgsql php74-php-zip php74-php-yaml php74-php-xml php74-php-sqlite3 php74-php-soap php74-php-redis php74-php-oauth php74-php-mcrypt php74-php-mbstring php74-php-intl php74-php-imap php74-php-gd php74-php-curl php74-php-ldap php74-php-bcmath php74-php-dev php74-php-pdo php74-php-mssql php74-php-fpm

RUN yum install -y php74-php-pecl-mongo php74-php-pecl-mongodb php74-php-odbc php74-php-pdo 

RUN yum install php74-php-fpm nginx -y

# RUN wget https://www.oracle.com/database/technologies/instant-client/linux-x86-64-downloads.html
COPY oracle /tmp/

RUN yum install -y libaio && \
    rpm -ivh /tmp/oracle-instantclient-basic-21.18.0.0.0-1.x86_64.rpm && \
    rpm -ivh /tmp/oracle-instantclient-devel-21.18.0.0.0-1.x86_64.rpm && \
    echo "/usr/lib/oracle/21.18/client64/lib" >> /etc/ld.so.conf.d/oracle-instantclient.conf

ENV LD_LIBRARY_PATH=/usr/lib/oracle/21.18/client64/lib:$LD_LIBRARY_PATH
RUN yum install -y php74-php-oci8

RUN yum install -y openssl openssl-devel

# /usr/lib/oracle/21.18/client64/lib/libclntsh.so.21.18

# Redirect logs to Docker's stdout/stderr
RUN ln -sf /dev/stdout /var/log/nginx/access.log && \
    ln -sf /dev/stderr /var/log/nginx/error.log




RUN sed -i 's/apache/nginx/g' /etc/opt/remi/php74/php-fpm.d/www.conf  && \
    sed -i 's/;listen.mode/listen.mode/g' /etc/opt/remi/php74/php-fpm.d/www.conf && \
    sed -i 's/;listen.owner = nobody/listen.owner = nginx/g' /etc/opt/remi/php74/php-fpm.d/www.conf && \
    sed -i 's/;listen.group = nobody/listen.group = nginx/g' /etc/opt/remi/php74/php-fpm.d/www.conf && \
    sed -i 's/127.0.0.1:9000/\/var\/opt\/remi\/php74\/run\/php-fpm\/php7.4-fpm.sock/g' /etc/opt/remi/php74/php-fpm.d/www.conf 


RUN echo "short_open_tag = On" >> /etc/opt/remi/php74/php.ini && \
    echo "date.timezone = UTC" >> /etc/opt/remi/php74/php.ini

COPY index.php /var/www/html/index.php 

COPY nginx.conf /etc/nginx/nginx.conf 

COPY default.conf /etc/nginx/conf.d/default.conf 

RUN usermod -u 1001 nginx
EXPOSE 80

CMD /opt/remi/php74/root/usr/sbin/php-fpm && nginx -g 'daemon off;'

# docker build -t phpn-php7.4.33:0.0.4 .
# docker run --rm -it phpn-php7.4.33:0.0.4 /bin/bash
