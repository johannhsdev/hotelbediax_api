# HotelBediaX Backend API (Laravel)

API REST desarrollada en **Laravel** como parte de una **prueba técnica** para la gestión administrativa de destinos turísticos de la plataforma **HotelBediaX**.

Este backend expone endpoints autenticados para manejar destinos, sesión de usuarios y operaciones CRUD, siendo consumido por el frontend en React.

---

## 🛠️ Tecnologías Utilizadas

El proyecto fue construido utilizando las siguientes tecnologías:

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Sanctum](https://img.shields.io/badge/Laravel_Sanctum-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)

---

## 📌 Características Principales

- API REST estructurada
- Autenticación basada en tokens (Laravel Sanctum)
- CRUD completo de Destinos
- Validaciones centralizadas
- Uso de Resources para respuestas consistentes
- Seeders configurables por variables de entorno
- Arquitectura limpia y escalable

---

## 📦 Instalación y Ejecución

### 1️⃣ Clonar el repositorio
```bash
git clone <url-del-repositorio>
```

### 2️⃣ Entrar al directorio del proyecto
```bash
cd hotelbediax_api
```

3️⃣ Instalar dependencias
```bash
composer install
```

4️⃣ Configurar variables de entorno
```bash
cp .env.example .env
```

```bash
Configura la conexión a base de datos y agrega obligatoriamente las siguientes variables para el seeding del usuario administrador:

SEED_ADMIN_NAME=
SEED_ADMIN_EMAIL=
SEED_ADMIN_PASSWORD=
```

5️⃣ Generar la key de la aplicación
```bash
php artisan key:generate
```

6️⃣ Ejecutar migraciones
```bash
php artisan migrate
```

7️⃣ Ejecutar seeders (usuario administrador)
```bash
php artisan db:seed --class=UserSeeder
```

8️⃣ Levantar el servidor
```bash
php artisan serve
```

```bash
La API estará disponible, por ejemplo, en:

http://hotelbediax_api.test

O

http://localhost:8000
```

🔐 Autenticación
```bash
La API utiliza autenticación mediante token.
Para acceder a los endpoints protegidos, primero debes iniciar sesión.
```

📡 Documentación de Endpoints
```bash
⚠️ Nota:
Los ejemplos muestran únicamente los nombres de los campos, sin valores, para permitir flexibilidad en las pruebas.
```

🔑 Login
```bash
##post
/api/login

    * Parámetros:
        * email
        * password
        * device_name
```

🔒 Logout
```bash
##post
/api/logout
```

📄 Listar destinos
```bash
##get
/api/destionations
```

🔍 Obtener destino por ID
```bash
##get
/api/destionations/{id}
```

➕ Crear destino
```bash
##post
/api/destionations

    * Campos:
        * name
        * description
        * country_code
        * type
```

✏️ Actualizar destino
```bash
##put
/api/destionations/{id}

    * Campos:
        * name
        * description
        * country_code
        * type
```

🗑️ Eliminar destino
```bash
##put
/api/destionations/{id}
```
#

# 📄 Notas Finales
```bash
Este backend fue desarrollado como prueba técnica, aplicando buenas prácticas de Laravel, validación robusta y estructura limpia, listo para ser consumido por aplicaciones frontend modernas.
```
