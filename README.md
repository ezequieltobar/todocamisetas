# TodoCamisetas API

API RESTful para gestión de inventario y clientes de TodoCamisetas, empresa mayorista de camisetas de fútbol fundada en Santiago, Chile.

---

## Stack Tecnológico

| Tecnología | Versión | Motivo de elección |
|------------|---------|-------------------|
| PHP | 8.2 | Soporte nativo de Attributes (`#[]`), tipado estricto y rendimiento mejorado |
| Laravel | 11 | Framework MVC con Eloquent ORM, validaciones, rutas RESTful y ecosistema maduro |
| MySQL | 8.0 | Motor relacional robusto con soporte de FK, índices y transacciones ACID |
| Docker | Latest | Entorno reproducible e independiente del sistema operativo del desarrollador |

---

## Arquitectura del Proyecto

### ¿Por qué esta arquitectura?

El proyecto sigue el patrón **MVC (Modelo - Vista - Controlador)**, donde:

- **Modelos** encapsulan la lógica de acceso a datos usando **Eloquent ORM**, la capa de abstracción de Laravel sobre PDO. Eloquent permite escribir consultas seguras con *prepared statements* automáticos, evitando inyecciones SQL sin escribir SQL manualmente.
- **Controladores** reciben las peticiones HTTP, validan los datos de entrada y devuelven respuestas JSON. Son stateless (sin estado), lo que los hace eficientes y fáciles de testear.
- **Rutas** mapean URLs + métodos HTTP a métodos específicos de los controladores, siguiendo el estándar RESTful.

Esta separación de responsabilidades permite **modularidad**: cada componente puede modificarse sin afectar los demás.

### Estructura de Directorios

```
todocamisetas/
├── Dockerfile                          ← Imagen PHP 8.2 con extensiones pdo_mysql
├── docker-compose.yml                  ← Orquestación de contenedores app + db
├── README.md                           ← Documentación del proyecto
├── TodoCamisetas.postman_collection.json ← Colección Postman lista para importar
└── src/                                ← Código fuente Laravel
    ├── app/
    │   ├── Http/
    │   │   └── Controllers/
    │   │       ├── Controller.php          ← Clase base + schemas Swagger reutilizables
    │   │       ├── CamisetaController.php  ← CRUD camisetas + lógica precio final
    │   │       ├── ClienteController.php   ← CRUD clientes (con desactivación lógica)
    │   │       └── TallaController.php     ← CRUD tallas (relación 1:N con camisetas)
    │   └── Models/
    │       ├── Camiseta.php                ← Modelo Eloquent: hasMany(CamisetaTalla), cast de precios a float
    │       ├── CamisetaTalla.php           ← Modelo Eloquent: belongsTo(Camiseta)
    │       └── Cliente.php                 ← Modelo Eloquent con campo activo (borrado lógico)
    ├── bootstrap/
    │   └── app.php                         ← Registro de rutas API en Laravel 11
    ├── config/
    │   └── l5-swagger.php                  ← Configuración Swagger/OpenAPI
    ├── database/
    │   └── migrations/
    │       ├── create_clientes_table.php             ← Tabla clientes con ENUM categoria
    │       ├── create_camisetas_table.php             ← Tabla camisetas con precio_oferta nullable
    │       ├── create_camiseta_tallas_table.php       ← Tabla pivote con FK + ON DELETE CASCADE
    │       ├── add_activo_to_clientes_table.php       ← Campo activo para borrado lógico
    │       ├── add_index_to_camiseta_tallas_table.php ← Índice en camiseta_id para rendimiento
    │       └── change_talla_to_enum_in_camiseta_tallas_table.php ← Talla como ENUM para integridad
    └── routes/
        └── api.php                         ← Definición de todas las rutas RESTful
```

### ¿Por qué usar Eloquent en vez de PDO puro?

| Aspecto | PDO puro | Eloquent (Laravel) |
|---------|----------|-------------------|
| Seguridad | Prepared statements manuales | Prepared statements automáticos |
| Relaciones | JOINs manuales en SQL | `hasMany`, `belongsTo` declarativos |
| Validación | Manual | Integrada en Request |
| Mantenibilidad | Baja (SQL disperso) | Alta (lógica centralizada en modelos) |

Eloquent usa PDO internamente, por lo que mantiene todas las ventajas de seguridad de PDO agregando una capa de abstracción que mejora la legibilidad y modularidad del código.

---

## Modelo de Datos

### Diagrama de Relaciones

```
┌─────────────────────────────────┐
│           clientes              │
├─────────────────────────────────┤
│ id                INT PK        │
│ nombre_comercial  VARCHAR       │
│ rut               VARCHAR UNIQUE│
│ direccion         VARCHAR       │
│ categoria         ENUM          │◄── 'Regular' | 'Preferencial'
│ contacto_nombre   VARCHAR       │
│ contacto_email    VARCHAR       │
│ porcentaje_oferta DECIMAL(5,2)  │
│ activo            BOOLEAN       │◄── true = activo, false = desactivado
│ created_at        TIMESTAMP     │
│ updated_at        TIMESTAMP     │
└─────────────────────────────────┘
           │
           │ (lógica de negocio: precio_final)
           │ No FK directa, relación por consulta
           ▼
┌─────────────────────────────────┐        ┌──────────────────────────────────┐
│           camisetas             │        │        camiseta_tallas           │
├─────────────────────────────────┤        ├──────────────────────────────────┤
│ id               INT PK         │1──────N│ id          INT PK               │
│ titulo           VARCHAR        │        │ camiseta_id INT FK  (INDEX)      │◄── ON DELETE CASCADE
│ club             VARCHAR        │        │ talla       ENUM                 │◄── S,M,L,XL,XXL
│ pais             VARCHAR        │        │ created_at  TIMESTAMP            │
│ tipo             VARCHAR        │        │ updated_at  TIMESTAMP            │
│ color            VARCHAR        │        └──────────────────────────────────┘
│ precio           DECIMAL(10,2)  │
│ precio_oferta    DECIMAL(10,2)  │◄── nullable
│ detalles         TEXT           │◄── nullable
│ codigo_producto  VARCHAR UNIQUE │◄── SKU único
│ created_at       TIMESTAMP      │
│ updated_at       TIMESTAMP      │
└─────────────────────────────────┘
```

### Decisiones de diseño del modelo

- **`categoria` como ENUM**: restringe los valores a `Regular` o `Preferencial` a nivel de base de datos, garantizando integridad sin validación extra en código.
- **`precio_oferta` nullable**: permite que una camiseta no tenga oferta, lo cual es parte de la lógica de negocio del precio final.
- **`activo` en clientes**: implementa **borrado lógico** en vez de físico. Los clientes nunca se eliminan de la base de datos, solo se desactivan con `activo = false`, preservando el historial de negocio.
- **`talla` como ENUM**: restringe los valores a `S`, `M`, `L`, `XL`, `XXL` a nivel de base de datos. Junto con la validación en el Controller, implementa **defensa en profundidad**: dos capas de validación para el mismo dato.
- **Índice en `camiseta_id`**: mejora el rendimiento de las consultas `WHERE camiseta_id = ?` en la tabla `camiseta_tallas`, especialmente cuando hay miles de registros.
- **`ON DELETE CASCADE` en camiseta_tallas**: cuando se elimina una camiseta, sus tallas se eliminan automáticamente, manteniendo integridad referencial sin intervención manual.
- **Relación Camiseta-Cliente**: no existe FK directa porque la relación es de consulta dinámica (precio final). Un cliente no "posee" camisetas, sino que consulta su precio según su categoría.

### Estrategia de borrado por entidad

| Entidad | Estrategia | Motivo |
|---------|------------|--------|
| Clientes | Borrado lógico (`activo = false`) | Preservar historial de negocio |
| Camisetas | Borrado físico | Producto de inventario descontinuado |
| Tallas | Borrado físico + CASCADE | Atributo de producto |

---

## Requisitos Previos

- Docker Desktop instalado
- Git instalado

---

## Instalación y Configuración

### 1. Clonar el repositorio

```bash
git clone https://github.com/ezequieltobar/todocamisetas
cd todocamisetas
```

### 2. Levantar los contenedores

```bash
docker-compose up -d --build
```

### 3. Instalar dependencias

```bash
docker exec -it todocamisetas_app composer install
```

### 4. Configurar el archivo .env

```bash
cp src/.env.example src/.env
```

Variables de base de datos requeridas:

```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=todocamisetas
DB_USERNAME=laravel
DB_PASSWORD=secret
```

### 5. Ejecutar las migraciones

```bash
docker exec -it todocamisetas_app php artisan migrate
```

### 6. Generar la documentación Swagger

```bash
docker exec -it todocamisetas_app php artisan l5-swagger:generate
```

---

## Endpoints Disponibles

### Camisetas

| Método | Ruta | Descripción | Códigos HTTP |
|--------|------|-------------|--------------|
| GET | `/api/camisetas` | Listar todas las camisetas con tallas | 200, 500 |
| GET | `/api/camisetas/{id}` | Obtener una camiseta por ID | 200, 404, 500 |
| POST | `/api/camisetas` | Crear una camiseta | 201, 422, 500 |
| PUT | `/api/camisetas/{id}` | Actualizar una camiseta | 200, 404, 422, 500 |
| DELETE | `/api/camisetas/{id}` | Eliminar una camiseta | 200, 404, 500 |
| GET | `/api/camisetas/{id}/precio/{clienteId}` | Precio final según cliente | 200, 400, 404, 500 |

### Clientes

| Método | Ruta | Descripción | Códigos HTTP |
|--------|------|-------------|--------------|
| GET | `/api/clientes` | Listar todos los clientes | 200, 500 |
| GET | `/api/clientes/{id}` | Obtener un cliente por ID | 200, 404, 500 |
| POST | `/api/clientes` | Crear un cliente | 201, 422, 500 |
| PUT | `/api/clientes/{id}` | Actualizar un cliente | 200, 404, 422, 500 |
| DELETE | `/api/clientes/{id}` | Desactivar un cliente | 200, 400, 404, 500 |

### Tallas

| Método | Ruta | Descripción | Códigos HTTP |
|--------|------|-------------|--------------|
| GET | `/api/camisetas/{id}/tallas` | Listar tallas de una camiseta | 200, 404, 500 |
| POST | `/api/camisetas/{id}/tallas` | Agregar talla a una camiseta | 201, 404, 422, 500 |
| PUT | `/api/camisetas/{id}/tallas/{tallaId}` | Actualizar una talla | 200, 404, 422, 500 |
| DELETE | `/api/camisetas/{id}/tallas/{tallaId}` | Eliminar una talla | 200, 404, 500 |

---

## Lógica de Precio Final

El endpoint `GET /api/camisetas/{id}/precio/{clienteId}` implementa las siguientes reglas de negocio:

```
SI cliente.categoria == 'Preferencial' Y camiseta.precio_oferta != NULL
    precio_final = precio_oferta
SINO
    precio_final = precio (base)
```

### Ejemplo de respuesta cliente Preferencial

```json
{
    "camiseta": "Camiseta Local 2025 - Selección Chilena",
    "club": "Selección Chilena",
    "tallas": [...],
    "precio_base": 45000,
    "precio_oferta": 38000,
    "cliente": "90minutos",
    "categoria": "Preferencial",
    "precio_final": 38000
}
```

### Ejemplo de respuesta cliente Regular

```json
{
    "camiseta": "Camiseta Local 2025 - Selección Chilena",
    "club": "Selección Chilena",
    "tallas": [...],
    "precio_base": 45000,
    "precio_oferta": 38000,
    "cliente": "tdeportes",
    "categoria": "Regular",
    "precio_final": 45000
}
```

---

## Validaciones Implementadas

- No se puede crear una camiseta con `codigo_producto` duplicado
- No se puede crear un cliente con `rut` duplicado
- Un cliente no se elimina, solo se desactiva (`activo = false`)
- No se puede desactivar un cliente que ya está inactivo
- Las tallas solo aceptan valores: `S`, `M`, `L`, `XL`, `XXL` (validado en Controller y ENUM en BD)
- La categoría del cliente solo acepta: `Regular` o `Preferencial` (validado en Controller y ENUM en BD)
- Un cliente inactivo no puede consultar precios
- Todos los controllers implementan manejo de excepciones con `try/catch`
- Las operaciones de escritura usan transacciones `DB::beginTransaction()` / `DB::commit()` / `DB::rollBack()`

---

## Documentación Swagger

Con el servidor corriendo, accede a:

```
http://localhost:8000/api/documentation
```

El JSON de OpenAPI está disponible en:

```
http://localhost:8000/docs?api-docs.json
```

---

## Colección Postman

Importa el archivo `TodoCamisetas.postman_collection.json` incluido en el proyecto para acceder a todos los endpoints con ejemplos de request y response listos para usar.

Selecciona la opción **OpenAPI 3.0** al importar en Postman y configura la variable `baseUrl` con el valor `http://localhost:8000/api`.
