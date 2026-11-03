# SGI Electro

Sistema de gestión integral para una empresa de servicios eléctricos, migrado de Symfony 4 a **Symfony 8.1** y **PHP 8.4**.

Permite administrar usuarios, clientes, direcciones, sectores, trabajos por hora, gastos, entradas, valores de hora y resúmenes por cliente, con informes filtrables y exportación a PDF con el encabezado de la empresa.

## Tecnologías

- PHP 8.4+
- Symfony 8.1
- Doctrine ORM 3 / Doctrine Migrations
- MySQL 5.7+ o MariaDB 10.4+
- Twig, Bootstrap 4, jQuery, DataTables y Gijgo (calendarios)
- Dompdf para la generación de PDF

## Requisitos

- PHP 8.4 o superior con las extensiones: `ctype`, `iconv`, `mbstring`, `dom`, `xml`, `pdo_mysql`, `zip` y `gd` (recomendada para las imágenes del PDF).
- Composer 2.
- MySQL o MariaDB. Funciona con XAMPP, WAMP o un servidor MySQL independiente.
- Opcional: [Symfony CLI](https://symfony.com/download) para levantar el servidor de desarrollo.

Verificá tu entorno con:

```bash
php -v
composer --version
php -m
```

## Instalación

### 1. Clonar el repositorio

```bash
git clone https://github.com/HCVilla/SGI-Electro.git
cd sgi-electro
```

### 2. Instalar dependencias

```bash
composer install
```

### 3. Configurar las variables de entorno

Creá tu archivo local a partir de `.env`:

```bash
# Linux / macOS
cp .env .env.local

# Windows PowerShell
Copy-Item .env .env.local
```

Editá `.env.local` con tus datos:

```env
APP_ENV=dev
APP_SECRET=una_clave_aleatoria
DATABASE_URL=mysql://root@127.0.0.1:3306/sgi_electro
```

Si tu usuario de MySQL tiene contraseña:

```env
DATABASE_URL=mysql://root:TU_PASSWORD@127.0.0.1:3306/sgi_electro
```

> Si la contraseña tiene caracteres especiales (`@`, `:`, `/`, `#`), codificalos en formato URL.
>
> `.env.local` está incluido en `.gitignore`: es tu configuración local y **no se sube al repositorio**.

Para generar un `APP_SECRET` aleatorio:

```bash
php -r "echo bin2hex(random_bytes(16)), PHP_EOL;"
```

### 4. Preparar la base de datos

Elegí una de las dos opciones.

#### Opción A — Restaurar un dump (recomendado si tenés datos)

El repositorio no incluye la base de datos. Si tenés un backup de `sgi_electro`, creá la base y restaurá el dump:

```bash
php bin/console doctrine:database:create
mysql -u root -p sgi_electro < ruta/al/sgi_electro.sql
```

En Windows con XAMPP (PowerShell no soporta `<`):

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -p sgi_electro -e "source C:/ruta/al/sgi_electro.sql"
```

Si el usuario `root` no tiene contraseña, quitá `-p`.

#### Opción B — Crear la base vacía desde las entidades

Sirve para probar la aplicación sin datos. Crea todas las tablas a partir de las entidades de Doctrine:

```bash
php bin/console doctrine:database:create
php bin/console doctrine:schema:create
```

Después creá el primer usuario desde:

```
http://127.0.0.1:8000/registroUsuario
```

> **Importante:** las migraciones incluidas (`src/Migrations`) son del sistema anterior y asumen que las tablas base (`usuarios`, `clientes`, etc.) ya existen. No ejecutes `doctrine:migrations:migrate` sobre una base vacía.

### 5. Levantar la aplicación

Con Symfony CLI:

```bash
symfony serve
```

O con el servidor embebido de PHP:

```bash
php -S 127.0.0.1:8000 -t public
```

Abrí:

```
http://127.0.0.1:8000
```

Si usás Apache (XAMPP/WAMP), configurá el `DocumentRoot` del sitio apuntando a la carpeta `public/` y habilitá `mod_rewrite`.

### 6. Iniciar sesión

- Si restauraste un dump, ingresá con un usuario existente de esa base.
- Si creaste la base vacía, registrate primero en `/registroUsuario` y luego iniciá sesión en `/login`.

## Estructura del proyecto

```
├── bin/                  Consola de Symfony
├── config/               Configuración de la aplicación
├── public/               Document root
│   ├── index.php         Punto de entrada
│   └── Styles/           CSS, JS, imágenes y librerías front-end
├── src/
│   ├── Controller/       Controladores
│   ├── Entity/           Entidades de Doctrine
│   ├── Form/             Formularios
│   ├── Migrations/       Migraciones (heredadas del sistema anterior)
│   └── Twig/             Extensiones de Twig
├── templates/            Vistas Twig
├── tests/                Pruebas
├── translations/         Traducciones
├── .env                  Variables de entorno de ejemplo
├── .env.local            Variables locales (no se versiona)
└── composer.json
```

## Funcionalidades principales

- Usuarios: alta, listado, edición y eliminación.
- Clientes: datos generales, direcciones, teléfonos y sectores/subdivisiones.
- Trabajos: carga de horas por cliente, sector y usuario.
- Gastos: por cliente y por usuario.
- Entradas: cobros y movimientos por cliente o usuario.
- Valores de hora por usuario.
- Resúmenes por cliente.
- Informes con filtros por fecha y cliente.
- Exportación a PDF con encabezado de la empresa, totales y saldos.
- Listados con búsqueda, paginación y orden por fecha descendente.

## Notas de desarrollo

- No se requiere Node.js ni compilación de assets: las librerías front-end están en `public/Styles`.
- Los calendarios están configurados en español (`es-es`) de forma global.
- El PDF usa la imagen `public/Styles/imagenes/prueba.png` como encabezado de cada hoja.
- La caché y los logs se generan en `var/` (no se versiona).
- Las dependencias de Composer se instalan en `vendor/` (no se versiona).

## Solución de problemas

**`could not find driver`**

Falta la extensión `pdo_mysql`. Habilitala en tu `php.ini` y reiniciá el servidor.

**`Access denied for user`**

Revisá el usuario y la contraseña en `DATABASE_URL` dentro de `.env.local`.

**La base existe pero la aplicación no conecta**

Confirmá el puerto (`3306` por defecto) y que el servicio de MySQL esté iniciado.

**Error de permisos al escribir en `var/`**

En Linux/macOS:

```bash
chmod -R 775 var
```

**El PDF no descarga**

Verificá que las fechas y el cliente estén seleccionados en el formulario del informe. Si faltan datos, la aplicación redirige nuevamente al formulario.

## Autor

**Ing. Villanueva Cesar** — Versión 1.0.0

## Licencia

Proyecto privado. Todos los derechos reservados.
