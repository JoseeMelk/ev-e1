# Product Migration - MySQL to PostgreSQL with Laravel

## Descripción

Este proyecto consiste en la migración de una estructura de datos originalmente creada en MySQL hacia PostgreSQL utilizando Laravel.

Además de la migración de la base de datos, se implementó una capa básica de gestión de productos mediante:

* Modelo Eloquent.
* Migración Laravel.
* Controlador para operaciones CRUD.
* Validación mediante Form Requests.
* Rutas RESTful.
* Scripts SQL de origen y destino.

---

## Base de Datos Original (MySQL)

La base de datos original contiene una tabla llamada `productos` con información de inventario.

### Estructura

| Campo          | Tipo               |
| -------------- | ------------------ |
| id             | INT AUTO_INCREMENT |
| nombre         | VARCHAR(150)       |
| sku            | VARCHAR(50) UNIQUE |
| categoria      | VARCHAR(100)       |
| precio         | DECIMAL(10,2)      |
| stock          | INT                |
| activo         | TINYINT(1)         |
| fecha_registro | DATETIME           |

---

## Adaptación a PostgreSQL

Durante la migración se realizaron las siguientes conversiones:

| MySQL          | PostgreSQL        |
| -------------- | ----------------- |
| AUTO_INCREMENT | IDENTITY / SERIAL |
| TINYINT(1)     | BOOLEAN           |
| DATETIME       | TIMESTAMP         |
| 1 / 0          | TRUE / FALSE      |

Se conservaron:

* Llave primaria.
* Restricción UNIQUE sobre SKU.
* Precisión decimal para precios.
* Fecha de registro.
* Datos de ejemplo.

---

## Migración Laravel

La tabla `productos` fue recreada mediante una migración de Laravel utilizando el Schema Builder.

Características:

* Identificador autoincremental.
* SKU único.
* Precio decimal con precisión `(10,2)`.
* Campo booleano para estado activo.
* Fecha de registro automática.

---

## Modelo Product

Se creó el modelo `Product` para representar la tabla `productos`.

### Configuración

* Tabla personalizada: `productos`
* Timestamps deshabilitados
* Campos asignables mediante `$fillable`
* Conversión automática de tipos mediante `$casts`

Tipos convertidos:

| Campo          | Cast      |
| -------------- | --------- |
| precio         | decimal:2 |
| activo         | boolean   |
| fecha_registro | datetime  |

---

## Controlador

Se implementó `ProductController` para gestionar productos.

### Funcionalidades

#### Listar productos

```php
GET /products
```

Obtiene todos los registros y los envía a la vista.

#### Crear producto

```php
POST /products
```

* Valida la información recibida.
* Inicia una transacción.
* Guarda el producto.
* Registra errores en logs en caso de fallo.

#### Actualizar producto

```php
PUT/PATCH /products/{product}
```

* Valida la información.
* Actualiza únicamente los campos permitidos.
* Utiliza transacciones para garantizar consistencia.

#### Eliminar producto

```php
DELETE /products/{product}
```

* Elimina el registro.
* Utiliza transacciones.
* Registra errores mediante Laravel Log.

---

## Validaciones

### StoreProductRequest

Validaciones para creación:

* nombre requerido
* sku requerido y único
* categoria requerida
* precio numérico y mayor o igual a cero
* stock entero y mayor o igual a cero
* activo booleano

Además:

```php
activo = true
```

por defecto cuando no es enviado.

### UpdateProductRequest

Validaciones para actualización:

* Todos los campos son opcionales.
* Se mantiene la restricción de SKU único ignorando el producto actual.
* Validaciones de tipo y longitud equivalentes a las de creación.

---

## Rutas

Se utilizaron rutas tipo Resource de Laravel:

```php
Route::resource('products', ProductController::class)
    ->only([
        'index',
        'store',
        'update',
        'destroy'
    ]);
```

Endpoints disponibles:

| Método    | Endpoint            | Acción     |
| --------- | ------------------- | ---------- |
| GET       | /products           | Listar     |
| POST      | /products           | Crear      |
| PUT/PATCH | /products/{product} | Actualizar |
| DELETE    | /products/{product} | Eliminar   |

---

## Estructura del Proyecto

```text
app/
├── Http/
│   ├── Controllers/
│   │   └── ProductController.php
│   │
│   └── Requests/
│       ├── StoreProductRequest.php
│       └── UpdateProductRequest.php
│
├── Models/
│   └── Product.php

database/
├── migrations/
│   └── create_productos_table.php
│
└── scripts/
    ├── data_pgsql.sql
    └── respaldo_origen.sql

routes/
└── web.php

resources/
└── views/
    └── products/
```

---

## Ejecución

### Ejecutar migraciones

```bash
php artisan migrate
```

### Cargar datos de ejemplo

Ejecutar el script PostgreSQL incluido en el proyecto.

### Iniciar servidor local

```bash
php artisan serve
```

---

## Consideraciones

* Se mantuvo compatibilidad con la estructura original.
* Se adaptaron los tipos de datos a PostgreSQL.
* Se implementó validación centralizada mediante Form Requests.
* Se utilizaron transacciones para operaciones de escritura.
* Se registran errores mediante el sistema de logs de Laravel.
* Las vistas Blade fueron creadas como estructura base para futuras implementaciones de interfaz.

```
```
