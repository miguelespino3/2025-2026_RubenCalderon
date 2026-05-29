<?php
session_start();

$errores = [
    'campos_vacios'          => 'Por favor rellena todos los campos.',
    'email_invalido'         => 'El formato del email no es válido.',
    'credenciales'           => 'Email o contraseña incorrectos.',
    'servidor'               => 'Error del servidor, inténtalo más tarde.',
    'email_existe'           => 'Este correo ya está registrado.',
    'password_corta'         => 'La contraseña debe tener mínimo 6 caracteres.',
    'cuenta_bloqueada'       => 'Cuenta bloqueada temporalmente por demasiados intentos.',
    'passwords_no_coinciden' => 'Las contraseñas no coinciden.',
    'codigo_invalido'        => 'El código introducido no es válido.',
    'codigo_expirado'        => 'El código ha expirado. Solicita uno nuevo.',
];
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login | Calderon Drive</title>
    <link rel="icon" type="image/png" href="../../public/img/logoForma.webp" />
    <link rel="stylesheet" href="../../public/css/fontLocal.css">
    <link rel="stylesheet" href="../../public/css/base.css">
    <link rel="stylesheet" href="../../public/css/nav.css">
    <link rel="stylesheet" href="../../public/css/footer.css">
    <link rel="stylesheet" href="../../public/css/login.css">
</head>
<body>

    <?php include __DIR__ . '/partials/header.php'; ?>

    <main class="alta-usuario-contenedor">
        <section class="alta-usuario-izquierdo">
            <div class="alta-usuario-fondo" style="background-image: url('../../public/img/ferrarif40llanta.avif')">
                <div class="alta-usuario-overlay"></div>
            </div>
            <div class="alta-usuario-hero">
                <span class="alta-usuario-etiqueta">Exclusivo para Miembros</span>
                <h1 class="alta-usuario-titulo">Precisión. Potencia. Elegancia.</h1>
                <p class="alta-usuario-texto">
                    Descubra la colección más selecta de ingeniería automotriz, diseñada
                    para los que buscan la perfección en cada detalle.
                </p>
            </div>
        </section>

        <section class="alta-usuario-derecho">
            <div class="alta-usuario-formulario-contenedor" id="loginContenedor">

                <!-- ==============================
                     ESTADO 0 — Login / Registro
                ================================= -->
                <div id="estadoLogin" class="login-estado">

                    <div class="alta-usuario-switch">
                        <button class="alta-usuario-switch-btn active" data-form="login">Iniciar Sesión</button>
                        <button class="alta-usuario-switch-btn" data-form="register">Crear Cuenta</button>
                    </div>

                    <?php if (isset($_GET['error']) && array_key_exists($_GET['error'], $errores)): ?>
                        <div class="login-error"><?= $errores[$_GET['error']] ?></div>
                    <?php endif; ?>

                    <div id="loginMsgGlobal"></div>

                    <!-- Formulario login -->
                    <form class="alta-usuario-formulario" id="login-form" method="POST" action="../../app/controllers/iniciarSesion.php">
                        <input type="hidden" name="redirect" value="<?= htmlspecialchars($_GET['redirect'] ?? '') ?>">
                        <div class="alta-usuario-campo">
                            <input type="email" name="email" id="loginEmail" placeholder="Correo electrónico" autocomplete="email" />
                        </div>
                        <div class="alta-usuario-campo">
                            <input type="password" name="password" id="loginPassword" placeholder="Contraseña" autocomplete="current-password" />
                        </div>
                        <button class="alta-usuario-boton" type="submit">Iniciar Sesión</button>
                        <div class="login-recuperar-link-wrap">
                            <button type="button" id="btnOlvideContrasena" class="login-recuperar-link">
                                ¿Olvidaste tu contraseña?
                            </button>
                        </div>
                    </form>

                
                   <!-- Formulario registro -->
                    <form class="alta-usuario-formulario" id="register-form" style="display:none" method="POST" action="../../app/controllers/registro.php">
                        <div class="alta-usuario-form-fila">
                            <div class="alta-usuario-campo">
                                <input type="text" name="nombre" id="registerNombre" placeholder="Nombre" autocomplete="given-name" required />
                            </div>
                            <div class="alta-usuario-campo">
                                <input type="text" name="apellido" id="registerApellido" placeholder="Apellidos" autocomplete="family-name" />
                            </div>
                        </div>
                        <div class="alta-usuario-campo">
                            <input type="email" name="email" id="registerEmail" placeholder="Correo electrónico" autocomplete="email" required />
                        </div>
                        <div class="alta-usuario-form-fila">
                            <div class="alta-usuario-campo">
                                <input type="tel" name="telefono" id="registerTelefono" placeholder="Teléfono" autocomplete="tel" />
                            </div>
                            <div class="alta-usuario-campo">
                                <input type="text" name="dni" id="registerDni" placeholder="DNI" autocomplete="off" />
                            </div>
                        </div>
                        <div class="alta-usuario-campo">
                            <input type="password" name="password" id="registerPassword" placeholder="Contraseña" autocomplete="new-password" required />
                        </div>
                        <div class="alta-usuario-campo">
                            <input type="password" name="password2" id="registerPassword2" placeholder="Repite la contraseña" autocomplete="new-password" />
                        </div>
                        <button class="alta-usuario-boton" type="submit">Crear Cuenta</button>
                        <p style="font-size:0.72rem;color:rgba(212,160,23,0.5);margin-top:0.5rem;margin-bottom:0;font-style:italic;">* Campos obligatorios</p>
                    </form>

                </div>

                <!-- ==============================
                     ESTADO 1 — Introduce email
                ================================= -->
                <div id="estadoRecuperar" class="login-estado" style="display:none">

                    <div class="login-recuperar-encabezado">
                        <span class="login-recuperar-etiqueta">Recuperar contraseña</span>
                        <div class="login-recuperar-linea"></div>
                    </div>
                    <p class="login-recuperar-desc">
                        Introduce tu email y te enviaremos un código para restablecer tu contraseña.
                    </p>

                    <div id="recuperarMsg1"></div>

                    <div class="alta-usuario-campo">
                        <input type="email" id="recuperarEmail" placeholder="Tu correo electrónico" autocomplete="email" />
                    </div>

                    <button class="login-recuperar-boton" id="btnEnviarCodigo" type="button">
                        Enviar código <span class="login-recuperar-flecha">→</span>
                    </button>

                    <div class="login-recuperar-link-wrap" style="margin-top:0.75rem;">
                        <button type="button" id="btnVolverLogin" class="login-recuperar-link">
                            ← Volver al login
                        </button>
                    </div>

                </div>

                <!-- ==============================
                     ESTADO 2 — Nueva contraseña
                ================================= -->
                <div id="estadoRestablecer" class="login-estado" style="display:none">

                    <div class="login-recuperar-encabezado">
                        <span class="login-recuperar-etiqueta">Nueva contraseña</span>
                        <div class="login-recuperar-linea"></div>
                    </div>
                    <p class="login-recuperar-desc">
                        Introduce el código recibido en tu email y tu nueva contraseña.
                    </p>

                    <div id="recuperarMsg2"></div>

                    <div class="alta-usuario-campo" id="campoCodigo">
                        <input type="text" id="recuperarCodigo" placeholder="Código de 6 dígitos"
                               maxlength="6" autocomplete="off"
                               style="letter-spacing:0.3em;font-size:1.2rem;text-align:center;" />
                    </div>
                    <div class="alta-usuario-campo" id="campoPass1">
                        <input type="password" id="recuperarPassword" placeholder="Nueva contraseña" autocomplete="new-password" />
                    </div>
                    <div class="alta-usuario-campo" id="campoPass2">
                        <input type="password" id="recuperarPassword2" placeholder="Confirmar contraseña" autocomplete="new-password" />
                    </div>

                    <button class="login-recuperar-boton" id="btnRestablecerPassword" type="button">
                        Restablecer contraseña <span class="login-recuperar-flecha">→</span>
                    </button>

                </div>

            </div>
        </section>
    </main>

    <?php include __DIR__ . '/partials/footer.php'; ?>

    <script src="../../public/js/nav.js"></script>
    <script src="../../public/js/bocadilloUsuario.js"></script>
    <script src="../../public/js/login.js"></script>
</body>
</html>