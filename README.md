# API REST de Películas con Laravel Sanctum

<p align="center">
  API REST desarrollada con <strong>Laravel</strong> para la administración de películas, implementando autenticación mediante <strong>Laravel Sanctum</strong>, CRUD completo, validación de datos, API Resources y paginación.
</p>

---

#  Descripción

Este proyecto consiste en una **API REST** desarrollada en **Laravel** para la gestión de películas.

La aplicación implementa autenticación mediante **Laravel Sanctum**, permitiendo que únicamente los usuarios autenticados puedan acceder a los endpoints protegidos del CRUD.

Además, se implementaron:

- 🌱 Autenticación con Tokens (Sanctum)
- 🌱 CRUD completo de películas
- 🌱 Validación de datos mediante Form Requests
- 🌱 API Resources
- 🌱 Paginación
- 🌱 Factory y Seeder
- 🌱 Pruebas utilizando Bruno
- 🌱 Despliegue en VPS con Nginx

---

#  Tecnologías utilizadas

| Tecnología | Descripción |
|------------|-------------|
| Laravel | Framework PHP |
| PHP | Lenguaje de programación |
| MySQL | Base de datos |
| Laravel Sanctum | Autenticación mediante Tokens |
| Eloquent ORM | Manejo de base de datos |
| API Resources | Formato de respuestas JSON |
| Bruno | Pruebas de la API |
| Composer | Administrador de dependencias |
| Nginx | Servidor Web |
| Ubuntu Server | VPS |

---

#  Autenticación

La API utiliza **Laravel Sanctum** para generar Tokens de acceso.

## Registro

```http
POST /api/register
```

Permite registrar un nuevo usuario y devuelve un Token de acceso.

---

## Login

```http
POST /api/login
```

Autentica un usuario existente y genera un nuevo Token.

---

## Logout

```http
POST /api/logout
```

Invalida el Token utilizado por el usuario.

---

#  CRUD de Películas

Todas las rutas están protegidas mediante:

```php
auth:sanctum
```

Por lo tanto es obligatorio enviar el Token:

```http
Authorization: Bearer TU_TOKEN
```

---

##  Listar películas

```http
GET /api/peliculas
```

✔ Incluye paginación utilizando Laravel.

```php
paginate(10)
```

---

##  Consultar película

```http
GET /api/peliculas/{id}
```

Obtiene la información de una película específica.

---

##  Crear película

```http
POST /api/peliculas
```

Ejemplo:

```json
{
    "titulo":"Interstellar",
    "director":"Christopher Nolan",
    "anio":2014,
    "genero":"Ciencia Ficción",
    "precio":320
}
```

---

##  Actualizar película

```http
PUT /api/peliculas/{id}
```

Permite modificar la información de una película.

---

##  Eliminar película

```http
DELETE /api/peliculas/{id}
```

Elimina una película existente.

---

#  Validación de Datos

La aplicación utiliza **Form Requests** para validar la información recibida.

Campos validados:

- Título obligatorio
- Director obligatorio
- Año válido
- Género obligatorio
- Precio obligatorio y numérico

Cuando la información es incorrecta Laravel responde automáticamente con:

```http
422 Unprocessable Entity
```

en formato JSON.

---

#  API Resource

Se implementó:

```php
PeliculaResource
```

para controlar la estructura de todas las respuestas JSON.

Información enviada:

- ID
- Título
- Director
- Año
- Género
- Precio
- Fecha de creación
- Fecha de actualización

No se exponen datos sensibles del sistema.

---

#  Factory y Seeder

Se implementó un Factory para generar películas automáticamente.

```
database/factories/PeliculaFactory.php
```

También se configuró un Seeder:

```
database/seeders/DatabaseSeeder.php
```

Ejecutar:

```bash
php artisan db:seed
```

---

#  Endpoints disponibles

| Método | Endpoint | Descripción |
|---------|----------|-------------|
| POST | /api/register | Registrar usuario |
| POST | /api/login | Iniciar sesión |
| POST | /api/logout | Cerrar sesión |
| GET | /api/peliculas | Listar películas |
| GET | /api/peliculas/{id} | Mostrar película |
| POST | /api/peliculas | Crear película |
| PUT | /api/peliculas/{id} | Actualizar película |
| DELETE | /api/peliculas/{id} | Eliminar película |

---

# 🌱 Evidencias de pruebas en Bruno

##  Registro

> <img width="1118" height="380" alt="image" src="https://github.com/user-attachments/assets/b319a5fb-f9db-43de-b606-cd14eeda5c69" />


---

##  Login

> <img width="1114" height="383" alt="image" src="https://github.com/user-attachments/assets/24c7070e-718d-4458-8ea4-b2bbf30b0be9" />


---

##  Crear Película

> <img width="1115" height="352" alt="image" src="https://github.com/user-attachments/assets/23ede39e-156d-4e59-91e0-806dd0efb20c" />


---

##  Listar Películas

> <img width="1119" height="574" alt="image" src="https://github.com/user-attachments/assets/fc31c16c-6a6c-4a87-a63c-3a40503ed01a" />


---

##  Paginación

> <img width="1121" height="572" alt="image" src="https://github.com/user-attachments/assets/25c246ea-6ba2-462f-80f0-f7f92338e976" />


---

##  Consultar Película por ID

> <img width="1118" height="406" alt="image" src="https://github.com/user-attachments/assets/4e71ca50-2ece-4b45-af38-91796ebaa96b" />


---

##  Editar Película

> <img width="1115" height="374" alt="image" src="https://github.com/user-attachments/assets/aa5108c7-e628-418a-a39c-695105b29e60" />


---

##  Eliminar Película

> <img width="1117" height="291" alt="image" src="https://github.com/user-attachments/assets/562d4b9a-f65f-44ec-befa-a2caf2d6c86b" />


---

##  Acceso sin Token (Unauthenticated)

> <img width="1004" height="203" alt="image" src="https://github.com/user-attachments/assets/4738b001-7b73-4949-a069-058c54d17b95" />


---

# Instalación

Clonar el repositorio

```bash
git clone URL_DEL_REPOSITORIO
```

Entrar al proyecto

```bash
cd IMVVact4_t4
```

Instalar dependencias

```bash
composer install
```

Crear archivo de entorno

```bash
cp .env.example .env
```

Generar llave

```bash
php artisan key:generate
```

Configurar la base de datos en `.env`.

Ejecutar migraciones

```bash
php artisan migrate
```

Ejecutar Seeders

```bash
php artisan db:seed
```

Levantar servidor

```bash
php artisan serve
```

---

#  Estructura del Proyecto

```
app
├── Http
│   ├── Controllers
│   │      ├── Api
│   │      └── PeliculaController.php
│   │
│   ├── Requests
│   │      ├── StorePeliculaRequest.php
│   │      └── UpdatePeliculaRequest.php
│   │
│   └── Resources
│          └── PeliculaResource.php
│
├── Models
│      ├── Pelicula.php
│      └── User.php
│
database
├── factories
│      └── PeliculaFactory.php
│
├── migrations
│
└── seeders
│      └── DatabaseSeeder.php
│
routes
└── api.php
```

---

#  Despliegue

La API fue desplegada en un **VPS Ubuntu** utilizando:

- Ubuntu Server
- Nginx
- PHP
- MySQL
- Composer

Configurando Laravel para servir desde:

```
public/
```

---

