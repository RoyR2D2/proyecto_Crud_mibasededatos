# CRUD Gestión de Eventos y Bodas

Aplicación web desarrollada en PHP puro y MySQL para la gestión de contrataciones en la organización de bodas. Este proyecto forma parte del trabajo práctico evaluable de Bases de Datos.

## Descripción
El sistema permite realizar operaciones CRUD (Create, Read, Update, Delete) sobre una relación de "muchos a muchos". Específicamente, gestiona la tabla `contratacion`, que actúa como puente entre las tablas `boda` y `proveedor`. 

El listado principal (`index.php`) ejecuta un script que muestra una consulta con las tres tablas enlazadas (JOIN), mostrando:
- ID de la boda y su fecha.
- ID del proveedor y su nombre fiscal.
- El costo total acordado por el servicio.

## Requisitos
- Servidor web con soporte PHP (ej. XAMPP).
- Base de datos MySQL.
- El script de creación y poblamiento de la base de datos se encuentra adjunto en el repositorio (archivo `.sql`).

## Autor
Desarrollado por: RB

