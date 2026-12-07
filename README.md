# BookManager

Sistema de gestión de librería: CRUD de **Tiendas** y **Títulos** sobre la base de datos `dblibreria`.
PHP 8 orientado a objetos, PDO con sentencias preparadas, MySQL y dashboard con Bootstrap 5.

## Estructura

```
bookmanager/
├── assets/css/dashboard.css
├── config/database.php        Clase Database (conexión PDO)
├── models/Tienda.php          CRUD + validaciones de tiendas
├── models/Titulo.php          CRUD + validaciones de títulos + editoriales
├── views/tiendas/             index, crear, editar, eliminar, _form
├── views/titulos/             index, crear, editar, eliminar, _form
├── includes/                  header (sidebar), footer, helpers
├── sql/dblibreria.sql         Script de la base de datos
└── index.php                  Inicio del dashboard
```

## Ejecutar en local (XAMPP / WAMP)

1. Copia la carpeta `bookmanager` en `htdocs`.
2. En phpMyAdmin crea la base `dblibreria` e importa `sql/dblibreria.sql`.
3. Si tu MySQL local tiene usuario/clave distintos de `root` / vacío, edítalos en `config/database.php`.
4. Abre `http://localhost/bookmanager/`.

## Publicar en InfinityFree

1. Crea la cuenta de hosting y una base de datos en **MySQL Databases**; anota host, nombre, usuario y contraseña.
2. En phpMyAdmin (del panel) selecciona esa base e importa `sql/dblibreria.sql`.
3. En `config/database.php` reemplaza las constantes `HOST`, `DB_NAME`, `USER` y `PASS` por las del panel.
4. Sube todo el contenido de la carpeta a `htdocs` con el Online File Manager (o FTP).
5. Visita tu URL y crea una tienda y un título de prueba para verificar la escritura.

## Notas

- Toda consulta usa `prepare()` + parámetros enlazados; la salida HTML se escapa con `e()`.
- La eliminación se hace solo por POST y se bloquea si el registro tiene datos relacionados
  (la BD es MyISAM y no tiene llaves foráneas).
- Antes de subir a GitHub, quita las credenciales reales de `config/database.php`.
