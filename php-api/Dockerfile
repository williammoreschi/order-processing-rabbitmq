FROM php:8.2-apache

# Instala dependências do sistema
RUN apt-get update && apt-get install -y \
  git \
  unzip \
  libzip-dev \
  libpng-dev \
  libonig-dev \
  libxml2-dev \
  libicu-dev \
  zip \
  curl \
  && docker-php-ext-install \
  pdo \
  pdo_mysql \
  mysqli \
  intl \
  sockets \
  bcmath \
  && apt-get clean && rm -rf /var/lib/apt/lists/*

# Ativa mod_rewrite do Apache
RUN a2enmod rewrite

# Instala Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Define diretório de trabalho
WORKDIR /var/www/html

# Copia código da aplicação
COPY . /var/www/html

# Ajusta permissões
RUN chown -R www-data:www-data /var/www/html

# Configuração do Apache
COPY apache.conf /etc/apache2/sites-available/000-default.conf

# Script de inicialização
COPY entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

# Porta exposta
EXPOSE 80

# Inicialização
CMD ["/entrypoint.sh"]