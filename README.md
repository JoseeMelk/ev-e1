# Product Migration - MySQL to PostgreSQL

## Descripción

Este proyecto contiene la migración de una tabla de productos originalmente definida en MySQL hacia una estructura compatible con PostgreSQL utilizando Laravel.

Se incluye:

* Script SQL original en MySQL.
* Script SQL adaptado para PostgreSQL.
* Migración de Laravel para crear la tabla `productos`.
* Modelo Eloquent `Product`.
* Datos de ejemplo para validar la migración.

---

## Estructura Original (MySQL)

La base de datos original contiene una tabla llamada `productos` con la siguiente información:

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

Características principales:

* Llave primaria autoincremental.
* SKU único.
* Campo booleano representado mediante `TINYINT(1)`.
* Fecha de registro con valor por defecto `CURRENT_TIMESTAMP`.

---

## Adaptación para PostgreSQL

Durante la migración se realizaron los siguientes cambios:

| MySQL          | PostgreSQL                                   |
| -------------- | -------------------------------------------- |
| AUTO_INCREMENT | BIGSERIAL / identidad gestionada por Laravel |
| TINYINT(1)     | BOOLEAN                                      |
| DATETIME       | TIMESTAMP                                    |
| 1 / 0          | TRUE / FALSE                                 |

Ejemplo:

```sql
activo TINYINT(1)
```

se transforma en:

```sql
activo BOOLEAN
```

y los valores:

```sql
1
0
```

pasan a:

```sql
TRUE
FALSE
```

---

## Migración Laravel

La tabla se crea mediante una migración utilizando el Schema Builder de Laravel:

```php
Schema::create('productos', function (Blueprint $table) {
    $table->id();
    $table->string('nombre', 150);
    $table->string('sku', 50)->unique();
    $table->string('categoria', 100);
    $table->decimal('precio', 10, 2);
    $table->integer('stock');
    $table->boolean('activo')->default(true);
    $table->timestamp('fecha_registro')->useCurrent();
});
```

---

## Modelo Eloquent

El modelo `Product` representa la tabla `productos`.

Características:

* Nombre de tabla personalizado.
* Timestamps deshabilitados.
* Campos asignables mediante `fillable`.
* Conversión automática de tipos mediante `casts`.

```php
class Product extends Model
{
    protected $table = 'productos';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'sku',
        'categoria',
        'precio',
        'stock',
        'activo',
        'fecha_registro',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'activo' => 'boolean',
        'fecha_registro' => 'datetime',
    ];
}
```

---

## Archivos Incluidos

```text
database/
├── migrations/

```

---

## Ejecución

### Ejecutar migraciones

```bash
php artisan migrate
```

### Cargar datos de prueba

Ejecutar el archivo:

```sql
productos_postgresql.sql
```

sobre una base de datos PostgreSQL.

---

## Resultado

La estructura original de MySQL fue migrada exitosamente a PostgreSQL conservando:

* Integridad de datos.
* Restricciones de unicidad.
* Tipos de datos equivalentes.
* Compatibilidad con Eloquent ORM.
* Compatibilidad con Laravel Migrations.

```
```
