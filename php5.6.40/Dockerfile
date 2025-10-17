FROM centos:7.9.2009

# Install for debug
RUN yum update -y && \
    yum install -y  wget telnet nano vim net-tools procps mlocate curl && \
    updatedb

RUN yum install -y php56-php php56-php-common php56-php-cli php56-php-mysql php56-php-pgsql php56-php-zip php56-php-yaml php56-php-xml php56-php-sqlite3 php56-php-soap php56-php-redis php56-php-oauth php56-php-mcrypt php56-php-mbstring php56-php-intl php56-php-imap php56-php-gd php56-php-curl php56-php-ldap php56-php-bcmath php56-php-dev php56-php-pdo php56-php-mssql php56-php-fpm

RUN yum install -y php56-php-pecl-mongo php56-php-pecl-mongodb php56-php-odbc php56-php-pdo 

RUN yum install php56-php-fpm nginx -y

# RUN wget https://www.oracle.com/database/technologies/instant-client/linux-x86-64-downloads.html
COPY oracle /tmp/

RUN yum install -y libaio && \
    rpm -ivh /tmp/oracle-instantclient-basic-21.18.0.0.0-1.x86_64.rpm && \
    rpm -ivh /tmp/oracle-instantclient-devel-21.18.0.0.0-1.x86_64.rpm && \
    echo "/usr/lib/oracle/21.18/client64/lib" >> /etc/ld.so.conf.d/oracle-instantclient.conf

ENV LD_LIBRARY_PATH=/usr/lib/oracle/21.18/client64/lib:$LD_LIBRARY_PATH
RUN yum install -y php56-php-oci8

RUN yum install -y openssl openssl-devel

# /usr/lib/oracle/21.18/client64/lib/libclntsh.so.21.18

# Redirect logs to Docker's stdout/stderr
RUN ln -sf /dev/stdout /var/log/nginx/access.log && \
    ln -sf /dev/stderr /var/log/nginx/error.log



RUN sed -i 's/apache/nginx/g' /opt/remi/php56/root/etc/php-fpm.d/www.conf  && \
    sed -i 's/;listen.mode/listen.mode/g' /opt/remi/php56/root/etc/php-fpm.d/www.conf && \
    sed -i 's/;listen.owner = nobody/listen.owner = nginx/g' /opt/remi/php56/root/etc/php-fpm.d/www.conf && \
    sed -i 's/;listen.group = nobody/listen.group = nginx/g' /opt/remi/php56/root/etc/php-fpm.d/www.conf && \
    sed -i 's/127.0.0.1:9000/\/opt\/remi\/php56\/root\/var\/run\/php-fpm\/php5.6-fpm.sock/g' /opt/remi/php56/root/etc/php-fpm.d/www.conf 


RUN echo "short_open_tag = On" >> /opt/remi/php56/root/etc/php.ini && \
    echo "date.timezone = UTC" >> /opt/remi/php56/root/etc/php.ini

COPY index.php /var/www/html/index.php 

COPY nginx.conf /etc/nginx/nginx.conf 

COPY default.conf /etc/nginx/conf.d/default.conf 

RUN usermod -u 1001 nginx
EXPOSE 80

CMD /opt/remi/php56/root/usr/sbin/php-fpm && nginx -g 'daemon off;'

# docker build -t phpn-php5.6.40:0.0.4 .
# docker run --rm -it phpn-php5.6.40:0.0.4 /bin/bash
