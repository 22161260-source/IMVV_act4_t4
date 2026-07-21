# API de Películas - Laravel Sanctum

## Descripción del proyecto

Este proyecto consiste en una API REST desarrollada con Laravel para la gestión de películas. La aplicación implementa autenticación mediante Laravel Sanctum, protección de rutas con tokens, CRUD completo de películas, validación de datos, API Resources, paginación, Factory y Seeder para generación de datos de prueba.

El proyecto fue desarrollado como parte de la actividad de construcción y despliegue de una API utilizando Laravel.

---

## Tecnologías utilizadas

* Laravel
* PHP
* MySQL
* Laravel Sanctum
* Eloquent ORM
* API Resources
* Bruno para pruebas de API
* Composer

---

## Funcionalidades implementadas

### Autenticación

La API cuenta con autenticación mediante tokens usando Laravel Sanctum.

Endpoints disponibles:

### Registro de usuario

```
POST /api/register
```

Permite crear usuarios y obtener acceso mediante autenticación.

---

### Inicio de sesión

```
POST /api/login
```

Genera un token de acceso para consumir los endpoints protegidos.

---

### Cierre de sesión

```
POST /api/logout
```

Elimina el token de autenticación actual.

---

# CRUD de Películas

Todas las rutas de películas están protegidas mediante:

```
auth:sanctum
```

Por lo tanto requieren enviar el token:

```
Authorization: Bearer TOKEN
```

---

## Listar películas

```
GET /api/peliculas
```

Permite consultar todas las películas registradas.

Incluye paginación utilizando Laravel:

```
paginate(10)
```

---

## Consultar una película

```
GET /api/peliculas/{id}
```

Obtiene la información de una película específica.

---

## Crear película

```
POST /api/peliculas
```

Ejemplo de datos:

```json
{
    "titulo": "Interestelar",
    "director": "Christopher Nolan",
    "anio": 2014,
    "genero": "Ciencia Ficcion",
    "precio": 150
}
```

---

## Actualizar película

```
PUT /api/peliculas/{id}
```

Permite modificar la información de una película existente.

---

## Eliminar película

```
DELETE /api/peliculas/{id}
```

Elimina una película registrada.

---

# Validación de datos

La API cuenta con validaciones mediante Form Requests.

Campos validados:

* Título obligatorio.
* Director obligatorio.
* Año válido.
* Género obligatorio.
* Precio obligatorio y numérico.

Cuando los datos no cumplen las reglas, la API responde con errores en formato JSON con código HTTP 422.

---

# API Resource

Se implementó:

```
PeliculaResource
```

para controlar la estructura de las respuestas JSON.

Los datos enviados por la API incluyen únicamente la información necesaria de la película:

* ID
* Título
* Director
* Año
* Género
* Precio

No se exponen datos sensibles.

---

# Factory y Seeder

Se creó un Factory para generar películas automáticamente:

```
database/factories/PeliculaFactory.php
```

También se configuró un Seeder:

```
database/seeders/DatabaseSeeder.php
```

que permite crear registros de prueba ejecutando:

```
php artisan db:seed
```

---

# Pruebas de API

Las pruebas fueron realizadas utilizando:

```
Bruno
```

La colección incluye pruebas para:

* Registro de usuario.
* Login.
* Listar películas.
* Consultar película individual.
* Crear película.
* Actualizar película.
* Eliminar película.
* Validación de acceso sin token.

Ejemplo de respuesta al intentar acceder sin autenticación:

```json
{
    "message": "Unauthenticated."
}
```

Esto demuestra que las rutas protegidas mediante Sanctum funcionan correctamente.

---

# Instalación del proyecto

Clonar repositorio:

```
git clone URL_DEL_REPOSITORIO
```

Entrar al proyecto:

```
cd IMVVact4_t4
```

Instalar dependencias:

```
composer install
```

Crear archivo de configuración:

```
cp .env.example .env
```

Generar llave de Laravel:

```
php artisan key:generate
```

Configurar la conexión a la base de datos en `.env`.

Ejecutar migraciones:

```
php artisan migrate
```

Ejecutar Seeder:

```
php artisan db:seed
```

Iniciar servidor:

```
php artisan serve
```

---

# Estructura importante del proyecto

```
app
 ├── Http
 │    ├── Controllers
 │    ├── Requests
 │    └── Resources
 │
 └── Models
      └── Pelicula.php

database
 ├── factories
 │    └── PeliculaFactory.php
 │
 └── seeders
      └── DatabaseSeeder.php

routes
 └── api.php
```

---

# Despliegue

La API fue preparada para desplegarse en un VPS utilizando:

* Ubuntu Server
* Nginx
* PHP
* MySQL
* Composer

La configuración de producción utiliza el directorio:

```
public/
```

como punto de entrada de Laravel.

---

# Autor

VARGAS VICENTE IVONEE MONTSERRAT

Proyecto académico - Desarrollo de API REST con Laravel
