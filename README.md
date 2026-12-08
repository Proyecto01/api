# Proyecto Laravel + MySQL (entorno local en Windows)

Esta guía explica cómo preparar el entorno local para trabajar con un proyecto Laravel conectado a **MySQL oficial** y administrado con **MySQL Workbench**.

Configuración de base de datos usada en el proyecto (`.env`):

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=api
DB_USERNAME=root
DB_PASSWORD=root
```

---

## Índice

1. [Requisitos previos](#1-requisitos-previos)
2. [Instalar MySQL (oficial)](#2-instalar-mysql-oficial)
3. [Instalar y configurar MySQL Workbench](#3-instalar-y-configurar-mysql-workbench)
4. [Crear la base de datos](#4-crear-la-base-de-datos)
5. [Opción A: crear un proyecto nuevo con Composer](#5-opción-a-crear-un-proyecto-nuevo-con-composer)
6. [Opción B: instalar un proyecto existente con git clone](#6-opción-b-instalar-un-proyecto-existente-con-git-clone)
7. [Comandos útiles](#7-comandos-útiles)
8. [Solución de problemas](#8-solución-de-problemas)

---

## 1. Requisitos previos

| Herramienta | Para qué se usa | Descarga |
|---|---|---|
| **PHP 8.2 o superior** | Ejecutar Laravel | https://windows.php.net/download/ |
| **Composer** | Instalar dependencias de PHP y crear proyectos Laravel | https://getcomposer.org/download/ |
| **Git** | Clonar repositorios | https://git-scm.com/downloads |
| **Visual C++ Redistributable 2015-2022 (x64)** | Lo pide el instalador de MySQL | https://aka.ms/vs/17/release/vc_redist.x64.exe |
| **MySQL Installer** | Servidor de base de datos | https://dev.mysql.com/downloads/installer/ |
| **MySQL Workbench** | Interfaz gráfica para administrar MySQL | https://dev.mysql.com/downloads/workbench/ |

Verificar las instalaciones desde una terminal:

```bash
php -v
composer -V
git --version
```

### Extensiones de PHP necesarias

En el archivo `php.ini` tienen que estar habilitadas (sin `;` adelante) al menos estas líneas:

```ini
extension=pdo_mysql
extension=mysqli
extension=openssl
extension=mbstring
extension=fileinfo
extension=curl
extension=zip
```

> Para saber qué `php.ini` está usando PHP: `php --ini`

---

## 2. Instalar MySQL (oficial)

### 2.1 Instalar Visual C++ Redistributable

Si al ejecutar el MySQL Installer aparece un aviso que pide **"Visual C++ 2019 Redistributable x64"**:

1. Descargar e instalar: https://aka.ms/vs/17/release/vc_redist.x64.exe
2. Reiniciar la PC si lo pide.
3. Volver a ejecutar el MySQL Installer.

> No hace falta tener Visual Studio. El paquete 2015-2022 cubre la versión 2019.
> Si el instalador también pide la versión x86: https://aka.ms/vs/17/release/vc_redist.x86.exe

### 2.2 Instalar MySQL Server

1. Descargar el **MySQL Installer** desde https://dev.mysql.com/downloads/installer/
   (si pide iniciar sesión en Oracle, hacer clic en **"No thanks, just start my download"**).
2. Ejecutarlo e instalar **MySQL Server** (y opcionalmente **MySQL Workbench** desde el mismo instalador).
3. En la configuración del servidor:
   - **Port:** `3306`
   - **Root Password:** `root` (tiene que coincidir con `DB_PASSWORD` del `.env`)
   - **Windows Service:** dejar marcado para que MySQL se inicie con Windows (nombre habitual: `MySQL80`).
4. Finalizar la instalación.

> ⚠️ Si se elige otra contraseña para `root`, hay que poner esa misma contraseña en `DB_PASSWORD` del `.env`.

---

## 3. Instalar y configurar MySQL Workbench

1. Descargar e instalar desde https://dev.mysql.com/downloads/workbench/ (si no se instaló junto con el servidor).
2. Abrir Workbench y hacer clic en el **+** al lado de **MySQL Connections**.
3. Completar la ventana **Database Connection Configuration**:

| Campo | Valor | Corresponde a |
|---|---|---|
| Caption | `Laravel API` | — |
| Connection Method | `mysql` | — |
| User Name | `root` | `DB_USERNAME` |
| Host Name or IP Address | `127.0.0.1` | `DB_HOST` |
| Port | `3306` | `DB_PORT` |
| Default Schema | *(vacío por ahora)* | — |
| Factor 1 | `password` | — |
| Factor 2 / Factor 3 | `None` | — |

4. Hacer clic en **Store Password**, escribir `root` (valor de `DB_PASSWORD`) y aceptar.
5. Hacer clic en **Test Connection**. Si la conexión es exitosa, presionar **OK**.

> Una vez creada la base de datos (paso 4), se puede editar la conexión y poner `api` en **Default Schema** para que se abra directamente en esa base.

---

## 4. Crear la base de datos

Entrar a la conexión en Workbench y ejecutar:

```sql
CREATE DATABASE api CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

O bien: clic derecho en el panel **Schemas** → **Create Schema** → nombre `api` → **Apply**.

---

## 5. Opción A: crear un proyecto nuevo con Composer

```bash
# 1. Crear el proyecto (reemplazar "api" por el nombre de carpeta deseado)
composer create-project laravel/laravel api

# 2. Entrar a la carpeta
cd api
```

3. Abrir el archivo `.env` y reemplazar la sección de base de datos por la siguiente.
   Los proyectos nuevos vienen configurados con SQLite, por eso hay que cambiarlo y quitar el `#` de las líneas comentadas:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=api
DB_USERNAME=root
DB_PASSWORD=root
```

4. Limpiar la configuración y ejecutar las migraciones:

```bash
php artisan config:clear
php artisan migrate
```

5. Levantar el servidor de desarrollo:

```bash
php artisan serve
```

El proyecto queda disponible en http://127.0.0.1:8000

---

## 6. Opción B: instalar un proyecto existente con git clone

```bash
# 1. Clonar el repositorio (reemplazar por la URL real)
git clone https://github.com/usuario/repositorio.git

# 2. Entrar a la carpeta del proyecto
cd repositorio

# 3. Instalar las dependencias de PHP
composer install
```

4. Crear el archivo `.env` a partir del ejemplo:

```bash
# Windows (CMD)
copy .env.example .env

# Windows (PowerShell) / Git Bash / Linux / macOS
cp .env.example .env
```

5. Generar la clave de la aplicación:

```bash
php artisan key:generate
```

6. Editar el `.env` con los datos de la base de datos:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=api
DB_USERNAME=root
DB_PASSWORD=root
```

7. Limpiar la configuración, ejecutar las migraciones y levantar el servidor:

```bash
php artisan config:clear
php artisan migrate
php artisan serve
```

> Si el proyecto tiene datos de prueba (seeders): `php artisan migrate --seed`
> Si el proyecto usa archivos públicos subidos: `php artisan storage:link`
> Si el proyecto tiene frontend con Vite: `npm install` y `npm run dev` (requiere Node.js: https://nodejs.org/)

---

## 7. Comandos útiles

| Comando | Qué hace |
|---|---|
| `php artisan serve` | Levanta el servidor de desarrollo en http://127.0.0.1:8000 |
| `php artisan migrate` | Crea las tablas definidas en las migraciones |
| `php artisan migrate:fresh` | Borra todas las tablas y las vuelve a crear (**se pierden los datos**) |
| `php artisan migrate --seed` | Migra y carga datos de prueba |
| `php artisan config:clear` | Borra la caché de configuración para que Laravel vuelva a leer el `.env` |
| `php artisan config:cache` | Genera la caché de configuración (solo para producción) |
| `php artisan optimize:clear` | Limpia todas las cachés (config, rutas, vistas, etc.) |

> **Sobre `config:clear`:** Laravel puede guardar la configuración en caché (`bootstrap/cache/config.php`). Mientras esa caché exista, los cambios en el `.env` no se aplican. Conviene ejecutarlo cada vez que se modifica el `.env`.

---

## 8. Solución de problemas

| Error | Causa probable | Solución |
|---|---|---|
| `SQLSTATE[HY000] [1045] Access denied for user 'root'@'localhost'` | La contraseña del `.env` no coincide con la de MySQL | Usar en `DB_PASSWORD` la contraseña elegida al instalar MySQL y ejecutar `php artisan config:clear` |
| `SQLSTATE[HY000] [2002] No connection could be made...` / `Can't connect to MySQL server` | El servicio de MySQL no está corriendo | `Win + R` → `services.msc` → buscar **MySQL80** → **Iniciar** |
| `SQLSTATE[HY000] [1049] Unknown database 'api'` | La base de datos no existe | Crearla (ver [paso 4](#4-crear-la-base-de-datos)) |
| `could not find driver` | Falta la extensión `pdo_mysql` en PHP | Habilitar `extension=pdo_mysql` en `php.ini` y reiniciar la terminal |
| Los cambios del `.env` no tienen efecto | Configuración cacheada | `php artisan config:clear` |
| `No application encryption key has been specified` | Falta `APP_KEY` en el `.env` | `php artisan key:generate` |
| El MySQL Installer pide Visual C++ 2019 | Falta el redistribuible | Instalar https://aka.ms/vs/17/release/vc_redist.x64.exe |
