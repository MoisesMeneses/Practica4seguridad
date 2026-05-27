# INF781 - Práctica 4

## Implementación de Cloudflare Turnstile en Laravel 13

Autor: Eloy Moises Meneses Jancko

---

# 1. Descripción del proyecto

Este proyecto implementa un mecanismo CAPTCHA alternativo utilizando Cloudflare Turnstile en Laravel 13.

Se eligió Turnstile porque es una alternativa moderna a reCAPTCHA, gratuita, enfocada en privacidad y fácil de integrar con validación server-side.

El formulario protegido corresponde al registro de usuarios.

---

# 2. Requisitos previos

- PHP 8.3+
- Composer
- Node.js
- PostgreSQL
- Cuenta de Cloudflare
- Laravel 13

---

# 3. Obtención de claves de Cloudflare Turnstile

1. Crear cuenta en Cloudflare.
2. Entrar a Turnstile Dashboard.
3. Crear un nuevo widget.
4. Configurar:
    - Hostname: localhost
    - Widget Mode: Managed
5. Obtener:
    - Site Key
    - Secret Key

Documentación oficial:

https://developers.cloudflare.com/turnstile/

---

# 4. Instalación del proyecto

Clonar repositorio:

```bash
git clone URL_DEL_REPOSITORIO
```

Entrar al proyecto:

```bash
cd INF781-Tarea4-Meneses
```

Instalar dependencias PHP:

```bash
composer install
```

Instalar dependencias Node:

```bash
npm install
```

Copiar variables de entorno:

```bash
cp .env.example .env
```

Configurar base de datos PostgreSQL en `.env`

Ejecutar migraciones:

```bash
php artisan migrate
```

Iniciar servidor:

```bash
php artisan serve
```

Compilar frontend:

```bash
npm run dev
```

---

# 5. Uso del sistema

Abrir:

```text
http://127.0.0.1:8000/register
```

El formulario de registro está protegido con Cloudflare Turnstile.

---

# 6. Ejecución de pruebas

Ejecutar:

```bash
php artisan test --filter=CaptchaAlternativeTest
```

Resultado esperado:

```text
PASS Tests\Feature\CaptchaAlternativeTest
```

---

# 7. Decisiones de diseño

Se eligió Cloudflare Turnstile debido a que ofrece una alternativa moderna y gratuita frente a Google reCAPTCHA. Una de sus principales ventajas es el respeto a la privacidad del usuario y la facilidad de integración con Laravel.

La validación del CAPTCHA fue implementada del lado servidor utilizando una regla personalizada llamada `TurnstileRule`. Esta regla envía el token recibido hacia el endpoint oficial de verificación de Cloudflare utilizando el HTTP Client de Laravel.

El proyecto utiliza Laravel Breeze con Blade para simplificar la autenticación y mantener una arquitectura limpia y organizada. Las claves privadas fueron almacenadas exclusivamente en variables de entorno para evitar exponer secretos en el repositorio.

Una de las principales dificultades fue la correcta carga del widget y la configuración del archivo `services.php` junto con `.env`. También fue necesario adaptar las pruebas PHPUnit para trabajar correctamente con PostgreSQL.

La solución final cumple con la verificación server-side, manejo de errores y pruebas automatizadas solicitadas en la práctica.

---

# 8. Capturas de pantalla

Agregar capturas en:

```text
/docs/screenshots/
```

Capturas requeridas:

- Formulario funcionando correctamente
  ![Formulario](docs/dashboard.png)

- CAPTCHA visible
  ![Formulario](docs/capchat.png)

- Error cuando CAPTCHA falla
  ![Formulario](docs/error%20capchat.png)

- Tests pasando
  ![Formulario](docs/testing.png)

---

# 9. Licencia

Proyecto académico para la materia INF781 — Seguridad de Software.

---

# Autor

Eloy Moises Meneses Jancko
