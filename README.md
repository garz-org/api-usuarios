# PinEat · API de Usuarios

API REST de **PinEat** (red social gastronómica) que gestiona **usuarios, autenticación, perfiles y amistades**.

Hecha con **Laravel 8** y **Laravel Passport** (OAuth2).

## Endpoints

Todas las rutas llevan el prefijo `/api`.

### Autenticación

| Método | Ruta | Descripción |
|---|---|---|
| POST | `/user` | Registro de usuario |
| POST | `/oauth/token` | Login (OAuth2, password grant de Passport). Esta ruta no lleva `/api` |
| GET | `/validate` | Valida el token actual 🔒 |
| GET | `/logout` | Cierra sesión y revoca el token 🔒 |
| GET | `/user-id` | Devuelve el id del usuario autenticado |

🔒 = requiere `Authorization: Bearer <token>`

### Personas (perfiles)

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/personas` | Listar perfiles |
| GET | `/personas/{id}` | Ver un perfil |
| POST | `/personas` | Crear perfil |
| PUT | `/personas/{id}` | Modificar perfil |
| PATCH | `/personas/{id}` | Modificar algunos campos del perfil |
| DELETE | `/personas/{id}` | Eliminar perfil (soft delete) |

### Amistades

| Método | Ruta | Descripción |
|---|---|---|
| GET | `/amistades` | Listar amistades |
| GET | `/amistades/{persona_id}` | Amigos de una persona |
| POST | `/amistades` | Agregar amistad |
| DELETE | `/amistades/{id}` | Eliminar amistad |

## Tecnologías

- PHP 8 / Laravel 8
- Laravel Passport (OAuth2) y Sanctum
- MySQL
- PHPUnit, con tests de feature para usuarios, personas y amistades

## Instalación

```bash
composer install
cp .env.example .env        # completar los datos de la base de datos
php artisan key:generate
php artisan passport:install
php artisan serve --port=8003
```

La base de datos se crea con los scripts de [pineatDB](https://github.com/garz-org/pineatDB). También se puede levantar todo junto con [docker](https://github.com/garz-org/docker).

## Tests

```bash
php artisan test
```

## Proyecto PinEat

Parte de un sistema de microservicios: [frontend](https://github.com/garz-org/diseno-web) · [api-posts](https://github.com/garz-org/api-posts) · [api-grupos](https://github.com/garz-org/api-grupos) · [backoffice](https://github.com/garz-org/backoffice) · [pineatDB](https://github.com/garz-org/pineatDB) · [docker](https://github.com/garz-org/docker) · [ansible](https://github.com/garz-org/ansible)

## Autores

Proyecto del grupo **GARZ**, 3.º BH de la Escuela Superior de Informática (ESI, UTU), Uruguay, 2024.

| Integrante | Rol | Trabajo principal |
|---|---|---|
| **Anna Mourelle** | Coordinadora (líder) | Infraestructura (Ansible, Docker), APIs, backoffice, frontend y base de datos |
| **Zoé Cardoso** | Sub-coordinadora | Frontend, organización del [tablero del proyecto](https://github.com/orgs/garz-org/projects/1/views/1) y plan de empresa (Formación Empresarial) |
| **Gonzalo Gaite** | Miembro | Base de datos y documentación de Análisis y Diseño de Aplicaciones |
