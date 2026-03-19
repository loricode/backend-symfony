# Proyecto Book

Proyecto basado en Symfony 6.4.

## Requisitos

- PHP >= 8.1 con extensiones `ctype` y `iconv`
- Composer
- Base de datos compatible con Doctrine (MySQL, PostgreSQL, etc.)

## Instalación

Clona el repositorio y entra en la carpeta del proyecto:

git clone <URL_DEL_REPOSITORIO>
cd coora

# Instalacion de paquete por medio de composer
composer install

## Creacion de base de datos toma la que esta escrita en la conexion a la base de datos
php bin/console doctrine:database:create

# Crear archivo de migracion
php bin/console make:migration

# Migrar tablas en base a las entidades [ORM\Entity]
php bin/console doctrine:migrations:migrate

# Cargar la data en la tablas dependiendo de los modelos utilizados en DataFixtures 
php bin/console doctrine:fixtures:load

# para correr el servidor
php -S localhost:8000 -t public