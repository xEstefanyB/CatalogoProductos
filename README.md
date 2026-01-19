Catálogo de Productos – CRUD en PHP

Descripción del proyecto.
Este proyecto consiste en un sistema de catálogo de productos desarrollado como prueba técnica para un perfil Desarrollador Junior.

El sistema permite realizar operaciones CRUD (Crear, Leer, Actualizar y Eliminar) sobre productos, cumpliendo buenas prácticas básicas de desarrollo, validaciones y organización del código.

Tecnologías utilizadas:

Backend: PHP

Frontend: HTML5, CSS

Framework: Bootstrap 5

Base de datos: MySQL

JavaScript: Validaciones de formularios

Servidor local: XAMPP (Apache + MySQL)

Funcionalidades

- Registrar productos

- Listar productos en una tabla

- Editar productos existentes

- Eliminar productos con confirmación

- Validaciones en JavaScript

- Validaciones en backend (PHP)

- Evitar duplicidad de SKU

- Diseño responsivo con Bootstrap 5

Estructura del proyecto:
CatalogoProductos/
├── config/
│   └── conexion.php
│
├── backend/
│   ├── producto_model.php
│   └── producto_controller.php
│
├── frontend/
│   ├── index.php
│   ├── crear.php
│   └── editar.php
│
├── css/
│   └── styles.css
│
├── js/
│   └── validaciones.js
│
├── database/
│   └── catalogo.sql
│
└── README.md