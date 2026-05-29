<p align="center">
  <img src="img/logoForma.webp" alt="Calderón Drive" width="120" />
</p>

<h1 align="center">Calderón Drive — Concesionario Premium Online</h1>

**Ciclo Formativo:** Desarrollo de Aplicaciones Web — Grado Superior  
**Centro educativo:** I.E.S. Suárez de Figueroa  
**Autor:** Rubén Calderón  
**Tutor:** José Andrés Paredes Arribas  
**Fecha de presentación:** Mayo / Junio 2026  
**Repositorio:** [https://github.com/suarezfigueroa/2025-2026_RubenCalderon](https://github.com/suarezfigueroa/2025-2026_RubenCalderon.git)

---

## Índice

1. [Introducción](#1-introducción)
2. [Objetivos del proyecto](#2-objetivos-del-proyecto)
3. [Justificación del proyecto](#3-justificación-del-proyecto)
4. [Recursos utilizados](#4-recursos-utilizados)
5. [Tecnologías de desarrollo](#5-tecnologías-de-desarrollo)
6. [Diseño del proyecto](#6-diseño-del-proyecto)
7. [Lógica y codificación del proyecto](#7-lógica-y-codificación-del-proyecto)
8. [Despliegue web del proyecto](#8-despliegue-web-del-proyecto)
9. [Manual de usuario](#9-manual-de-usuario)
10. [Conclusiones y aspectos a mejorar](#10-conclusiones-y-aspectos-a-mejorar)
11. [Bibliografía](#11-bibliografía)

- [Anexo I — Script SQL completo](#anexo-i--script-sql-completo)

---

## 1. Introducción

**Calderón Drive** es una plataforma web de concesionario premium online desarrollada como Proyecto Final del Ciclo Formativo de Grado Superior en Desarrollo de Aplicaciones Web. El proyecto simula un negocio real de venta de vehículos de alta gama, proporcionando una experiencia completa para el cliente y un sistema de administración integral para el personal del concesionario.

La plataforma permite explorar un catálogo de vehículos premium con un asistente de filtros inteligente, consultar el detalle completo de cada vehículo con galería de imágenes y calculadora de financiación, añadirlos a una cesta de compra, solicitar citas y gestionar todo desde un dashboard personal.

El proyecto ha sido desarrollado íntegramente con PHP 8 en el backend, MySQL como base de datos, y CSS y JavaScript vanilla en el frontend, sin ningún framework externo.

![Calderón Drive — Página de inicio](img/inicio_hero.png)

---

## 2. Objetivos del proyecto

### 2.1 Objetivo general

Desarrollar una aplicación web funcional y profesional que simule un concesionario de vehículos premium online, integrando un flujo de compra completo, sistema de citas, emails transaccionales y paneles diferenciados por rol.

### 2.2 Objetivos específicos

**Funcionales:**

- Catálogo con filtrado dinámico mediante asistente conversacional con AJAX
- Sistema de autenticación seguro con control de intentos y recuperación de contraseña
- Proceso de compra completo con tres métodos de pago
- Sistema de citas con horas disponibles en tiempo real
- Dashboard personal del cliente con gráficas de actividad
- Panel de administración SPA con gestión completa del negocio
- Emails transaccionales para todos los eventos del sistema

**Técnicos:**

- PHP 8 puro con PDO y prepared statements
- Base de datos relacional normalizada en MySQL con 9 tablas
- Diseño responsive 100% personalizado sin frameworks CSS
- Seguridad: bcrypt, control de sesiones, protección de rutas por rol

---

## 3. Justificación del proyecto

### 3.1 Análisis de mercado

El sector de la venta de vehículos de ocasión en España está dominado por plataformas generalistas como **AutoScout24**, **Coches.net** o **Wallapop**, que presentan limitaciones evidentes para concesionarios premium: son plataformas de listado masivo sin personalización de marca propia y no ofrecen un sistema de gestión integrado con el catálogo, citas y compras.

Calderón Drive cubre esta necesidad: un concesionario local con presencia digital propia, identidad visual definida, catálogo bajo control total y sistema de gestión integrado, sin depender de plataformas de terceros.

### 3.2 Vinculación con el Ciclo Formativo

| Módulo                             | Aplicación en el proyecto                          |
| ---------------------------------- | -------------------------------------------------- |
| Desarrollo Web en Entorno Servidor | Backend PHP 8, controladores, sesiones, PDO        |
| Desarrollo Web en Entorno Cliente  | JavaScript vanilla, AJAX, DOM, Chart.js            |
| Diseño de Interfaces Web           | CSS custom responsive sin frameworks               |
| Bases de Datos                     | MySQL normalizado, relaciones, prepared statements |
| Despliegue de Aplicaciones Web     | Entorno local con XAMPP, configuración Apache      |

---

## 4. Recursos utilizados

### 4.1 Entornos de desarrollo

- **Visual Studio Code** — editor principal con extensiones PHP Intelephense y GitLens
- **XAMPP** — entorno local con Apache 2.4, MySQL 10.4 y PHP 8.2
- **phpMyAdmin** — gestión visual de la base de datos
- **Mailtrap** — sandbox SMTP para pruebas de email
- **Git + GitHub** — control de versiones

### 4.2 Lenguajes y versiones

| Lenguaje   | Versión | Uso                                      |
| ---------- | ------- | ---------------------------------------- |
| PHP        | 8.2     | Backend: controladores, sesiones, emails |
| MySQL      | 10.4    | Base de datos relacional con PDO         |
| HTML5      | —       | Estructura de vistas                     |
| CSS3       | —       | Estilos, animaciones, responsive         |
| JavaScript | ES6+    | Interactividad, AJAX, Chart.js           |

### 4.3 Librerías y utilidades

- **PHPMailer** — emails transaccionales via SMTP
- **Chart.js** — gráficas en el dashboard del cliente
- **Google Maps Embed** — mapa interactivo en la página de contacto
- **Fuentes locales:** Inter, Playfair Display, Material Icons

---

## 5. Tecnologías de desarrollo

### PHP 8 — Backend sin frameworks

PHP 8 gestiona todo el backend siguiendo un patrón MVC parcial. La decisión de no usar frameworks demuestra el dominio real del lenguaje sin abstracciones. Cada acción del usuario tiene su propio controlador PHP independiente.

```php
$stmt = $pdo->prepare("SELECT * FROM vehiculo WHERE estado = :estado");
$stmt->execute([':estado' => 'disponible']);
$vehiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);
```

### MySQL con PDO

9 tablas relacionadas con claves foráneas. Toda interacción usa **PDO con prepared statements** para prevenir inyección SQL.

### CSS Vanilla — Diseño 100% personalizado

Sistema de variables CSS globales con diseño **mobile-first** sin ningún framework:

```css
:root {
  --dorado: #d4a017;
  --gris-profundo: #1f2226;
}
```

Breakpoints: 480px, 768px, 1024px y 1440px+.

### JavaScript ES6+ — Frontend modular

Cada página tiene su propio archivo JS. Comunicación con el backend mediante **Fetch API** para AJAX sin recargas. La cesta de compra usa `sessionStorage` para persistir datos sin login previo.

### PHPMailer — Emails transaccionales

6 tipos de emails diseñados en HTML: bienvenida, recuperación de contraseña, confirmación de contacto, confirmación de compra, compra confirmada por admin y cita confirmada.

---

## 6. Diseño del proyecto

### 6.1 Diseño de la base de datos

#### Modelo Relacional

![Modelo Relacional — phpMyAdmin Designer](img/modelo_relacional.png)

#### Tablas de la base de datos

| Tabla                     | Descripción                                                              |
| ------------------------- | ------------------------------------------------------------------------ |
| `usuario`                 | Todos los usuarios con control de intentos y bloqueo. Contraseñas bcrypt |
| `cliente`                 | Datos personales del cliente (teléfono, DNI, dirección, ciudad, CP)      |
| `empleado`                | Personal del concesionario (cargo, departamento, fecha_alta)             |
| `vehiculo`                | Catálogo con especificaciones, 4 imágenes, etiqueta DGT y garantía       |
| `compra_vehiculo`         | Solicitudes de compra con método de pago, entrada, plazo y estado        |
| `cita`                    | Citas con tipo, fecha, hora y estado                                     |
| `resena`                  | Reseñas con puntuación de estrellas, requieren aprobación del admin      |
| `recuperacion_contrasena` | Códigos de 6 dígitos con expiración de 15 minutos                        |
| `contacto`                | Mensajes del formulario público, tabla independiente sin FK              |

### 6.2 Diseño de la interfaz

#### Paleta de colores

| Color         | Código    | Uso                                     |
| ------------- | --------- | --------------------------------------- |
| Dorado        | `#d4a017` | Color principal de marca, CTAs, precios |
| Gris profundo | `#1f2226` | Fondo general                           |
| Verde         | `#4ade80` | Confirmado, disponible                  |
| Rojo          | `#f87171` | Cancelado, error                        |
| Amarillo      | `#fbbf24` | Pendiente, reservado                    |

#### Páginas públicas

![Página de inicio — Hero](img/inicio_hero.png)

![Login — Iniciar sesión, crear cuenta y recuperar contraseña](img/login_formulario.png)

#### Catálogo y detalle de vehículo

![Catálogo — Asistente de filtros y grid de vehículos](img/vehiculos_chat_filtros.png)

![Detalle — Galería, especificaciones y calculadora de financiación](img/detalle_calculadora.png)

#### Proceso de compra

![Cesta — Vehículo seleccionado y métodos de pago](img/cesta_vehiculo_metodos.png)

#### Dashboard del cliente

![Dashboard — Resumen personal con KPIs y gráficas](img/dashboard_resumen_kpis.png)

#### Panel de administración

![Panel Admin — Dashboard con métricas en tiempo real](img/admin_dashboard_kpis.png)

### 6.3 Roles del sistema

**Rol `cliente`:** explorar catálogo, añadir a la cesta, solicitar compra, solicitar citas, dashboard personal con historial y gráficas, editar perfil y foto de avatar.

**Rol `admin`:** dashboard con KPIs en tiempo real, confirmar o cancelar compras y citas, CRUD completo de vehículos, gestión de usuarios, leer mensajes y moderar reseñas.

### 6.4 Usuarios de prueba

**Administrador:** ruben@calderondrive.es / password

**Clientes:** antonio.garcia@gmail.com, maria.lopez@gmail.com, sofia.jimenez@gmail.com — todos con contraseña `password`

---

## 7. Lógica y codificación del proyecto

### 7.1 Principales flujos

#### Registro y autenticación

El registro valida en dos niveles (JS en cliente y PHP en servidor), cifra la contraseña con bcrypt, crea la sesión automáticamente y envía un email de bienvenida. El login implementa bloqueo temporal tras 5 intentos fallidos. La recuperación de contraseña usa códigos de 6 dígitos con expiración de 15 minutos enviados por email.

```php
if ($intentos_fallidos >= 5) {
    $bloqueado_hasta = date('Y-m-d H:i:s', strtotime('+15 minutes'));
}
if (password_verify($password_input, $password_hash)) {
    session_regenerate_id(true);
    $_SESSION['id_usuario'] = $usuario['id_usuario'];
}
```

#### Flujo de compra

1. Vehículo añadido a `sessionStorage` desde el catálogo
2. Selección de método de pago en la cesta: **transferencia** (recibe email con IBAN), **contado** (pago presencial) o **financiación a plazos** (entrada + cuotas, confirmado por asesor en 24-48h)
3. INSERT en `compra_vehiculo` con estado `pendiente` y email de confirmación al cliente
4. Admin confirma → estado `completada`, vehículo pasa a `vendido`, email de confirmación con número de factura

#### Flujo de citas

AJAX consulta horas ocupadas para la fecha elegida y renderiza dinámicamente las disponibles. Tras confirmar, el admin puede aprobar la cita enviando un email automático con todos los detalles.

#### Control de acceso por rol

```php
session_start();
if (!isset($_SESSION['id_usuario'])) {
    header('Location: ../views/login.php');
    exit;
}
if ($_SESSION['rol'] !== 'admin') {
    header('Location: ../views/inicio.php');
    exit;
}
```

### 7.2 Estructura del proyecto

```
app/
  config/       → conexion.php (PDO)
  controllers/  → un controlador por acción
    admin/      → controladores exclusivos del panel
  views/        → plantillas HTML/PHP
public/
  css/          → un archivo CSS por página
  js/           → un archivo JS por página
  img/          → imágenes estáticas y vehículos
vendor/         → PHPMailer
```

### 7.3 Emails transaccionales

| Evento                 | Email enviado al cliente                  |
| ---------------------- | ----------------------------------------- |
| Registro               | Bienvenida con nombre y email de acceso   |
| Recuperar contraseña   | Código de 6 dígitos (válido 15 min)       |
| Solicitud de compra    | Detalles del vehículo y datos de pago     |
| Compra confirmada      | Notificación con número de factura        |
| Solicitud de cita      | Confirmación con fecha y hora             |
| Cita confirmada        | Fecha, hora y dirección del concesionario |
| Formulario de contacto | Confirmación de recepción del mensaje     |

![Mailtrap — Bandeja con emails del sistema](img/mailtrap_bandeja.png)

![Email — Bienvenida al registrarse](img/email_bienvenida.png)

---

## 8. Despliegue web del proyecto

La aplicación está desarrollada para ejecutarse en un entorno local con **XAMPP** (Apache + MySQL + PHP).

### 8.1 Requisitos

- XAMPP con Apache 2.4, MySQL 10.4 y PHP 8.2
- Navegador web moderno (Chrome, Firefox, Edge)

### 8.2 Pasos de instalación

1. Clonar o descargar el repositorio en `C:\xampp\htdocs\proyectoFinalGrado`
2. Importar la base de datos: abrir phpMyAdmin → crear BD `calderon_drive` → importar `BBDD/calderon_drive.sql`
3. Arrancar Apache y MySQL desde el panel de XAMPP
4. Acceder a la aplicación en el navegador:

```
http://localhost/proyectoFinalGrado/calderonDrive/app/views/inicio.php
```

### 8.3 Credenciales de acceso

**Administrador:** ruben@calderondrive.es / password

**Cliente:** antonio.garcia@gmail.com / password

### 8.4 Seguridad implementada

- Contraseñas cifradas con **bcrypt**
- Consultas SQL con **PDO prepared statements**
- `session_regenerate_id()` en cada login para prevenir session hijacking
- Protección de rutas por rol en todos los controladores
- Bloqueo de cuenta tras 5 intentos fallidos durante 15 minutos

---

## 9. Manual de usuario

El manual de usuario completo se encuentra en [manual.md](./manual.md), separado por roles:

- **Sección cliente** — registro, catálogo, compra, citas, dashboard
- **Sección administrador** — panel completo de gestión

---

## 10. Conclusiones y aspectos a mejorar

### Logros

El desarrollo de Calderón Drive ha consolidado de forma práctica todos los conocimientos del ciclo formativo. El mayor logro ha sido construir una aplicación web completa sin depender de frameworks, lo que ha requerido un dominio real de PHP, CSS y JavaScript desde sus fundamentos.

El diseño premium, coherente en todas las páginas y totalmente responsive, demuestra que es posible obtener resultados profesionales con CSS nativo bien estructurado. El panel de administración tipo SPA y el sistema de emails transaccionales son las funcionalidades técnicamente más complejas y de las que más satisfecho estoy con el resultado.

### Dificultades superadas

- **Chat de filtros AJAX** — sincronización entre panel desktop y toggle móvil manteniendo el estado en ambas vistas
- **Panel admin SPA** — gestión del estado sin framework reactivo
- **Diseño responsive sin framework** — todas las páginas adaptadas a móvil, tablet y escritorio
- **Emails transaccionales** — configuración PHPMailer y diseño de templates HTML

### Futuras mejoras

- Pasarela de pago real (Stripe o Redsys)
- Aplicación móvil nativa o PWA
- Chat en vivo entre cliente y asesor mediante WebSockets
- SEO y mejoras de accesibilidad (ARIA, contraste, navegación teclado)
- Tasación online de vehículos usados

---

## 11. Bibliografía

| Recurso                   | URL                                                  |
| ------------------------- | ---------------------------------------------------- |
| PHP Manual oficial        | https://www.php.net/manual/es/                       |
| MDN Web Docs — JavaScript | https://developer.mozilla.org/es/docs/Web/JavaScript |
| MDN Web Docs — CSS        | https://developer.mozilla.org/es/docs/Web/CSS        |
| MySQL Reference Manual    | https://dev.mysql.com/doc/refman/8.0/en/             |
| PDO — PHP Data Objects    | https://www.php.net/manual/es/book.pdo.php           |
| PHPMailer GitHub          | https://github.com/PHPMailer/PHPMailer               |
| Chart.js Documentation    | https://www.chartjs.org/docs/latest/                 |
| Mailtrap Documentation    | https://mailtrap.io/blog/phpmailer/                  |
| Stack Overflow            | https://stackoverflow.com                            |
| CSS-Tricks                | https://css-tricks.com                               |

---

## Anexo I — Script SQL completo

El script completo está en el repositorio en `BBDD/calderon_drive.sql`. Incluye: 9 tablas, 4 admins, 7 clientes, 12 vehículos con 4 fotos cada uno, 4 compras, 5 citas, 4 mensajes de contacto y 7 reseñas.
