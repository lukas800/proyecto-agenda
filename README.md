# Turnero para Barbería

Aplicación web hecha en Laravel para gestionar los turnos de una barbería.

## Qué hace el proyecto

- **Clientes:** se registran con nombre y teléfono. El sistema les asigna una contraseña aleatoria de 10 dígitos. Con esa contraseña pueden iniciar sesión.
- **Turnos:** cada cliente puede reservar un turno de 30 minutos entre las 10:00 y las 18:00 hs. Hay tres servicios: Corte Clásico, Degradado (Fade) y Corte + Barba. Cada horario tiene un solo lugar.
- **Turnero:** muestra los días de a una semana (7 días) en fila, con el rango "Del X al Y" y flechas para ir a la semana anterior o siguiente. Los horarios aparecen solo después de elegir un día.
- **Panel de administración:** muestra una tabla con los turnos del día (nombre, turno y celular) y un calendario a la derecha. La tabla aparece solo al elegir un día. Tiene un buscador en tiempo real por nombre y navegación de meses desde el mes actual.
- **Roles:** el administrador solo entra al panel. Los usuarios solo pueden reservar turnos y ver sus propios turnos.
- **Admin inicial:** usuario `lucas1`, contraseña `123456`. Se crea automáticamente al ejecutar las migraciones con seeders.
- **Base de datos:** SQLite (archivo `database/database.sqlite`).

## Tecnologías

- PHP 8.3 o superior
- Laravel 13
- Tailwind CSS 4
- Vite
- SQLite

## Requisitos en la nueva computadora

- PHP 8.3 o superior con las extensiones `pdo_sqlite`, `sqlite3`, `mbstring`, `openssl`
- Composer
- Node.js 20 o superior y npm
- Git (opcional, si se descarga el proyecto como ZIP)

Para Windows es fácil usar XAMPP, que incluye PHP y SQLite. Node.js se instala aparte.

## Instalación paso a paso

### 1. Clonar o descargar el proyecto

```bash
git clone <URL-del-repositorio> turnero-barber
cd turnero-barber
```

Si se descargó como ZIP, descomprimirlo y entrar a la carpeta.

### 2. Instalar dependencias de PHP

```bash
composer install
```

### 3. Configurar el archivo de entorno

Linux / macOS:

```bash
cp .env.example .env
```

Windows (símbolo del sistema o PowerShell):

```powershell
copy .env.example .env
```

### 4. Generar la clave de la aplicación

```bash
php artisan key:generate
```

### 5. Crear la base de datos SQLite

Linux / macOS:

```bash
touch database/database.sqlite
```

Windows:

```powershell
type nul > database\database.sqlite
```

### 6. Crear las tablas y el usuario administrador

```bash
php artisan migrate --seed
```

Esto crea las tablas y el usuario administrador `lucas1` con contraseña `123456`.

Si ya tenías una base de datos y querés reiniciarla desde cero:

```bash
php artisan migrate:fresh --seed
```

Atención: ese comando borra todos los datos.

### 7. Instalar dependencias del frontend y compilar

```bash
npm install
npm run build
```

### 8. Iniciar el servidor

```bash
php artisan serve
```

La aplicación abre en: http://127.0.0.1:8000

## Cómo usar la aplicación

### Cliente

1. Entrar a http://127.0.0.1:8000
2. Hacer clic en "Registrarse" y completar nombre y teléfono.
3. Anotar la contraseña de 10 dígitos que muestra el sistema.
4. Elegir corte, día y horario.
5. Confirmar el turno. Aparece la tarjeta verde "¡Turno guardado con éxito!".
6. En el menú del usuario se puede ver "Mis turnos" y "Cerrar sesión".

Para volver a entrar: botón "Iniciar sesión" con el nombre y la contraseña de 10 dígitos.

### Administrador

1. Entrar a http://127.0.0.1:8000/admin/login
2. Ingresar usuario `lucas1` y contraseña `123456`.
3. En el panel, elegir un día en el calendario para ver los turnos y datos de los clientes.
4. Usar el buscador para filtrar por nombre.
5. El botón "Ir a ver turnos" lleva al turnero. Desde el turnero, el botón "Ir al panel de control" vuelve al panel.

El administrador no puede reservar turnos.

## Estructura principal

```
app/
  Http/Controllers/
    TurneroController.php   Turnero, registro, login y reserva de turnos
    AdminController.php     Login y panel de administración
  Models/
    User.php                Usuarios (clientes y admin)
    Appointment.php         Turnos, servicios y horarios
database/
  migrations/               Tablas de usuarios y turnos
  seeders/
    AdminUserSeeder.php     Crea el admin lucas1
resources/views/
  layouts/app.blade.php     Diseño base
  turnero.blade.php         Vista del cliente
  admin.blade.php           Panel de administración
  admin-login.blade.php     Login del admin
routes/web.php              Rutas de la aplicación
```

## Rutas principales

| Método | Ruta | Descripción |
| --- | --- | --- |
| GET | `/` | Turnero |
| POST | `/registro` | Crear cuenta de cliente |
| POST | `/iniciar-sesion` | Iniciar sesión como cliente |
| POST | `/cerrar-sesion` | Cerrar sesión de cliente |
| POST | `/turnos` | Guardar un turno |
| GET | `/admin/login` | Formulario de login del admin |
| POST | `/admin/login` | Validar login del admin |
| GET | `/admin` | Panel de administración |
| POST | `/admin/cerrar-sesion` | Cerrar sesión del admin |

## Problemas comunes

- **"could not find driver":** falta la extensión `pdo_sqlite` de PHP. En XAMPP, abrir `php.ini` y habilitar `extension=pdo_sqlite` y `extension=sqlite3`.
- **No aparece el diseño:** falta ejecutar `npm run build`.
- **Error de clave de aplicación:** falta ejecutar `php artisan key:generate`.
- **Puerto 8000 ocupado:** usar `php artisan serve --port=8001`.
- **No puedo entrar como admin:** verificar que se haya ejecutado `php artisan migrate --seed`.
