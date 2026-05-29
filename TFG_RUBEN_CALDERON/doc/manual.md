# Manual de Usuario — Calderón Drive

**DAW | TFG | 2025 – 2026 | Rubén Calderón**

---

## Índice

1. [Introducción](#1-introducción)
2. [Acceso al sistema](#2-acceso-al-sistema)
3. [Rol Cliente — Uso de la plataforma](#3-rol-cliente--uso-de-la-plataforma)
4. [Rol Administrador — Panel de control](#4-rol-administrador--panel-de-control)
5. [Emails del sistema](#5-emails-del-sistema)
6. [Soporte](#6-soporte)

---

## 1. Introducción

**Calderón Drive** es una plataforma web de concesionario premium online que permite explorar, filtrar y adquirir vehículos de alta gama, solicitar citas y gestionar todo desde el área personal.

![Calderón Drive — Página de inicio](img/inicio_hero.png)

| Rol               | Acceso                                              |
| ----------------- | --------------------------------------------------- |
| **Cliente**       | Catálogo, cesta, compras, citas, dashboard personal |
| **Administrador** | Panel completo de gestión del concesionario         |

---

## 2. Acceso al sistema

### 2.1 Registro de nueva cuenta

Haz click en el icono de usuario en el nav → tab **Crear Cuenta**:

![Login — Crear cuenta / Iniciar sesión / Recuperar contraseña](img/login_formulario.png)

Campos obligatorios: nombre, email y contraseña (mínimo 6 caracteres). DNI y teléfono son opcionales pero recomendados. Tras registrarte recibirás un **email de bienvenida** y quedarás logueado automáticamente.

### 2.2 Iniciar sesión

Tab **Iniciar Sesión** → email y contraseña. Tras 5 intentos fallidos la cuenta se bloquea 15 minutos.

### 2.3 Recuperar contraseña

Click en **¿Olvidaste tu contraseña?** → introduce tu email → recibes un **código de 6 dígitos** válido 15 minutos → introduce el código y la nueva contraseña.

---

## 3. Rol Cliente — Uso de la plataforma

### 3.1 Explorar el catálogo

Accede a **Vehículos** en el menú. El **Asistente Calderón Drive** te guía para filtrar por marca, tipo, precio, combustible y transmisión:

![Catálogo — Asistente de filtros y resultados](img/vehiculos_chat_filtros.png)

Los vehículos muestran su estado: sin badge = disponible, **RESERVADO** (amarillo) o **VENDIDO** (rojo).

### 3.2 Detalle del vehículo y financiación

Haz click en **Ver Detalles** para acceder a la ficha completa con galería de 4 fotos, especificaciones técnicas y calculadora de financiación interactiva:

![Detalle — Galería, especificaciones y calculadora de financiación](img/detalle_calculadora.png)

La calculadora muestra la cuota mensual estimada al 6,9% TAE en tiempo real al mover los sliders de entrada y plazo.

### 3.3 Cesta y proceso de compra

Haz click en el icono del carrito en cualquier vehículo disponible. Accede a la cesta desde el nav:

![Cesta — Vehículo seleccionado y métodos de pago](img/cesta_vehiculo_metodos.png)

Elige el método de pago y confirma. Se requiere sesión activa para confirmar la compra.

**Métodos de pago disponibles:**

- **Transferencia bancaria** — recibirás por email el IBAN y el concepto de pago. El vehículo queda reservado hasta confirmar el ingreso.
- **Contado** — pago presencial en el concesionario al recoger el vehículo.
- **Financiación a plazos** — indica tu entrada y el número de cuotas deseado. Un asesor contactará contigo en 24-48 horas para confirmar las condiciones definitivas.

### 3.4 Solicitar una cita

Accede a **Servicios** → selecciona el tipo (Prueba de Conducción, Consulta de Compra o Mantenimiento) → elige fecha y hora disponible → confirma:

![Servicios — Formulario de solicitud de cita](img/servicios_formulario.png)

### 3.5 Contacto

Accede a **Contacto** para enviar una consulta al equipo. Encontrarás el formulario, datos del concesionario y mapa interactivo.

### 3.6 Dashboard personal

Accede desde el menú de usuario → **Ver Perfil**:

![Dashboard — Resumen personal con KPIs y gráficas](img/dashboard_resumen_kpis.png)

Desde el menú lateral accedes a:

- **Mis Citas** — historial con estados (pendiente, confirmada, cancelada, completada) y opción de cancelar

- **Mis Compras** — historial de solicitudes con estado y método de pago

- **Nueva Cita** — formulario directo sin salir del dashboard, con horas disponibles cargadas dinámicamente
- **Mi Perfil** — editar datos personales, DNI, dirección y foto de avatar

---

## 4. Rol Administrador — Panel de control

Inicia sesión con cuenta de administrador. Accederás directamente al panel de control:

![Panel Admin — Dashboard con métricas en tiempo real](img/admin_dashboard_kpis.png)

El panel es una **SPA** (Single Page Application): toda la navegación se realiza sin recargar la página.

### 4.1 Dashboard

Muestra en tiempo real: compras pendientes, citas pendientes, mensajes sin leer, reseñas por aprobar, vehículos disponibles/vendidos, usuarios registrados e ingresos confirmados.

### 4.2 Gestión de compras

![Admin — Gestión de compras](img/admin_compras.png)

Para cada compra pendiente: **Confirmar** (cambia a `completada`, vehículo a `vendido`, envía email al cliente) o **Cancelar**. Filtros por estado y método de pago disponibles.

### 4.3 Gestión de citas

![Admin — Gestión de citas](img/admin_citas.png)

Tabla con cliente, servicio, fecha, hora y estado. Las citas pendientes muestran botones **Confirmar** y **Cancelar**. Al confirmar se envía email automáticamente al cliente.

### 4.4 Gestión de vehículos

![Admin — Gestión de vehículos](img/admin_vehiculos.png)

CRUD completo del catálogo. Botón **+ Añadir vehículo** abre el modal de creación con todos los campos: marca, modelo, año, precio, combustible, tipo, kilómetros, transmisión, potencia, color, etiqueta DGT, garantía, estado y 4 imágenes. Botones **Editar** y **Eliminar** en cada vehículo.

### 4.5 Gestión de usuarios

![Admin — Gestión de usuarios](img/admin_usuarios.png)

Lista completa con rol (ADMIN/CLIENTE), fecha de registro y estado. Protecciones al eliminar: no puedes eliminarte a ti mismo ni dejar el sistema sin administradores.

### 4.6 Mensajes

Los mensajes del formulario de contacto aparecen ordenados por fecha. Los no leídos se muestran resaltados con badge **NUEVO**. Al hacer click se abre el contenido completo y se marca como leído automáticamente.

### 4.7 Reseñas

Las reseñas enviadas por los clientes requieren aprobación antes de mostrarse en la web. Acciones disponibles: **Aprobar** (la reseña se publica en la página de inicio) o **Eliminar**.

---

## 5. Emails del sistema

![Mailtrap — Bandeja de entrada con emails del sistema](img/mailtrap_bandeja.png)

| Acción                      | Email enviado al cliente                               |
| --------------------------- | ------------------------------------------------------ |
| Registro                    | Bienvenida con nombre y email de acceso                |
| Recuperar contraseña        | Código de 6 dígitos (válido 15 min)                    |
| Solicitud de compra         | Confirmación con detalles del vehículo y datos de pago |
| Compra confirmada por admin | Notificación con número de factura                     |
| Solicitud de cita           | Confirmación con fecha, hora y tipo de servicio        |
| Cita confirmada por admin   | Fecha, hora y dirección del concesionario              |
| Formulario de contacto      | Confirmación de recepción del mensaje                  |

![Email — Bienvenida al registrarse](img/email_bienvenida.png)

---

## 6. Soporte

Si encuentras algún problema: verifica tu conexión, recarga la página (F5), cierra y vuelve a iniciar sesión, o prueba con otro navegador.

**Datos de contacto:**

- Email: calderondrive@info.es
- Teléfono: +34 654 611 122
- Dirección: Calle de la Excelencia, 8 — 06340 Fregenal de la Sierra, Badajoz
- Horario: Lunes a Viernes, 09:00 – 20:00
