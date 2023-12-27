# Configuração de Servidor

Configuração para a instalação do monitor legislativo PHP E Mysql

## 📋 Sumário

- [📋 Sumário](#📋-sumário)
- [ Atualização do Sistema](#-Atualização do Sistema)
- [ Configuração do Firewall (ufw)](#-Configuração do Firewall (ufw))
- [ Instalação do Editor de Texto (Nano)](#-Instalação do Editor de Texto (Nano))
- [ Configuração de Limites](#-Configuração de Limites)
- [ Configuração do MySQL](#-Configuração do MySQL)
- [ Edite o arquivo de configuração do MySQL](#-Edite o arquivo de configuração do MySQL)
- [ Crie um usuário remoto](#-Crie um usuário remoto)
- [ Configuração do PHP 8.1](#-Configuração do PHP 8.1)
- [ Instale certbot](#-Instale certbot)
- [ Mover os Aquivos](#-Mover os Aquivos )
- [ Exemplo Nginx](#-Exemplo Nginx )

## Atualização do Sistema

```
sudo apt-get update
```
```
sudo apt-get upgrade
```

## Configuração do Firewall (ufw)

Habilite e reinicie o firewall:

```
sudo ufw enable
```
```
sudo ufw allow ssh
sudo ufw allow http
sudo ufw allow https
sudo ufw allow 3306
sudo ufw allow 27017
```
```
sudo ufw status numbered
```
```
sudo ufw reload
```


## Instalação do Editor de Texto (Nano)

Instale o editor de texto Nano: sudo apt-get install nano

## Configuração de Limites

Edite o arquivo de configuração do systemd: sudo nano /etc/security/limits.conf

DefaultLimitNOFILE=64000

Reinicie o sistema: sudo systemctl reboot

## Configuração do MySQL

Instale o servidor MySQL: sudo apt-get install mysql-server

Acesse o MySQL e altere a senha do usuário root:

mysql
ALTER USER 'root'@'localhost' IDENTIFIED WITH mysql_native_password by 'adicione uma senha';
exit;
mysql_secure_installation

### Edite o arquivo de configuração do MySQL
```
nano /etc/mysql/mysql.conf.d/mysqld.cnf
```
Faça as seguintes configurações:

1. bind-address=0.0.0.0
2. innodb_ft_min_token_size=2
3. ft_min_word_len=2
4. innodb_ft_enable_stopword=OFF
5. max_allowed_packet=64M
6. disable_log_bin
7. sort_buffer_size=1048576

## Teste o servidor MySQL

```
sudo systemctl restart mysql
sudo systemctl status mysql
```


## Crie um usuário remoto
```
mysql -uroot -pSenha
```
- CREATE USER 'root'@'%' IDENTIFIED BY 'Senha';
- GRANT ALL PRIVILEGES ON . TO 'root'@'%' WITH GRANT OPTION;
- ALTER USER 'root'@'localhost' IDENTIFIED WITH caching_sha2_password BY 'Senha';
- ALTER USER 'root'@'%' IDENTIFIED WITH caching_sha2_password BY 'Senha';
- ALTER USER root IDENTIFIED WITH mysql_native_password BY 'Senha';
- FLUSH PRIVILEGES;


## Configuração do Nginx
```
sudo apt-get install nginx
```
```
sudo nano /etc/nginx/nginx.conf
```
Descomente a linha que contém `gzip_types` e adicione limit_req_status 429;
```
sudo systemctl restart nginx
```
```
sudo systemctl status nginx
```

## Configuração do PHP 8.1

```
sudo apt-get install software-properties-common
```
```
sudo add-apt-repository ppa:ondrej/php
```
```
sudo apt update
```
```
sudo apt upgrade
```
```
sudo apt-get install php8.1-common php8.1-fpm php8.1-mysql php8.1-xml php8.1-curl php8.1-gd php8.1-cli php8.1-mbstring php8.1-exif php8.1-opcache php8.1-zip php8.1-redis php8.1-mongodb
```
```
php -v
php-fpm8.1 -v
```
```
sudo nano /etc/php/8.1/fpm/php.ini
```

Encontre as seguintes entradas e as modifiquem de acordo:

- display_errors = On
- session.save_handler = redis
- session.save_path = "tcp://127.0.0.1:6379"
- session.gc_maxlifetime = 315360000 #dez anos
- session.cookie_lifetime = 315360000 #dez anos
- session.cookie_secure = On
- session.cookie_samesite = "None"
- upload_max_filesize = 32M
- post_max_size = 32M
- max_file_uploads = 64

```
sudo nano /etc/php/8.1/cli/php.ini
```
Encontre as seguintes entradas e as modifiquem de acordo:

- display_errors = On
- session.save_handler = redis
- session.save_path = "tcp://127.0.0.1:6379"
- session.gc_maxlifetime = 315360000 #dez anos
- session.cookie_lifetime = 315360000 #dez anos
- session.cookie_secure = On
- session.cookie_samesite = "None"
- upload_max_filesize = 32M
- post_max_size = 32M
- max_file_uploads = 64

```
sudo systemctl restart nginx php8.1-fpm
sudo systemctl status nginx php8.1-fpm
```

## Instale certbot
```
sudo apt update
sudo apt install certbot python3-certbot-nginx
```
troque seu_domínio.com para o dominio real
```
sudo certbot --nginx -d seu_domínio.com -d www.seu_domínio.com
```

## Para Acesso ao bd adicione em `federal/conf/mysql.php`

```
'dominio' => [
    'federal' => [
        'servidor' => '172.25.0.3',
        'usuario' => 'root',
        'senha' => 'Password123',
        'banco' => 'federal'
    ],
],
```

Em dominio coloque o url do site ex: www.seu_domínio.com

## Mover os Aquivos 

Os arquivos da pasta federal devem ir para 

```
cp -r federal/* /var/www/html/
```

A pastas Lib devera ir para 
```
sudo mkdir /var/www/lib/
cp -r lib/* /var/www/lib/
```

## Exemplo Nginx

```txt
##
# You should look at the following URL's in order to grasp a solid understanding
# of Nginx configuration files in order to fully unleash the power of Nginx.
# https://www.nginx.com/resources/wiki/start/
# https://www.nginx.com/resources/wiki/start/topics/tutorials/config_pitfalls/
# https://wiki.debian.org/Nginx/DirectoryStructure
#
# In most cases, administrators will remove this file from sites-enabled/ and
# leave it as reference inside of sites-available where it will continue to be
# updated by the nginx packaging team.
#
# This file will automatically load configuration files provided by other
# applications, such as Drupal or Wordpress. These applications will be made
# available underneath a path with that package name, such as /drupal8.
#
# Please see /usr/share/doc/nginx-doc/examples/ for more detailed examples.
##

# Default server configuration

server {
    server_name monitorlegislativo.com.br;
    root /var/www/html;
    index index.html index.php;
    client_max_body_size 20M;
    location / {
        try_files $uri $uri/ =404;
        # use $_SERVER['REQUEST_URI'] para URLs personalizadas        
        # try_files $uri $uri/ /app/agendaqui.php;
    }
    location ~ \.php$ {
        include snippets/fastcgi-php.conf;
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        access_log /var/log/nginx/monitor-access.log combined;
        error_log /var/log/nginx/monitor-error.log;
    }
    location ~* \.(js|css|png|jpg|jpeg|gif|svg|ico)$ {
        expires 15m;
        add_header Cache-Control "public, no-transform";
    }
    #rewrite ^/home/(.*)$ /app/home.php?u=$1 last;

    listen 443 ssl; # managed by Certbot
    ssl_certificate /etc/letsencrypt/live/monitorlegislativo.com.br/fullchain.pem; # managed by Certbot
    ssl_certificate_key /etc/letsencrypt/live/monitorlegislativo.com.br/privkey.pem; # managed by Certbot
    include /etc/letsencrypt/options-ssl-nginx.conf; # managed by Certbot
    ssl_dhparam /etc/letsencrypt/ssl-dhparams.pem; # managed by Certbot


}


server {
    if ($host = monitorlegislativo.com.br) {
        return 301 https://$host$request_uri;
    } # managed by Certbot


    listen 80 ;
    server_name monitorlegislativo.com.br;
    return 404; # managed by Certbot


}
```

