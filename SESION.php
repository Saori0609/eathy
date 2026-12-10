<?php
session_start();
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">

<!--HOLA FAGGOT soy un chud jajajjajasjsdhdasds voy a decender a la locura-->

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>eathy</title>
    <link rel="stylesheet" href="estilos_sesion.css">
</head>

<body>
    <main class="contenedor">
        <section class="seccion-imagen">
            <div class="contenido-imagen">

                <h1>eathy</h1>

            </div>

        </section>
        <section class="seccion-login">
            <div class="formulario-contenedor">
                <div class="logo">
                    <span class="icono"></span>
                    <h2>Login</h2>
                </div>

                <p class="descripcion">
                    Inicia sesion con tu correo.
                </p>

                <?php if ($error) : ?>
                <p class="error" style="color:#c0392bs;font-weight:bold;"><?= htmlspecialchars($error) ?></p>
                <?php endif; ?>

                <form action="login.php" method="POST">
                    <div class="campo">
                        <h3 for="usuario">
                            Email
                        </h3>
                        <input type="text" id="usuario" name="usuario" placeholder="Ingresa tu usuario"
                            autocomplete="username" required>
                    </div>
                    <div class="campo">
                        <h3 for="usuario">
                            Contraseña
                        </h3>
                        <input type="password" id="password" name="password" placeholder="Ingresa tu contraseña"
                            autocomplete="current-password" required>

                    </div>
                    <button type="submit" class="btn-login" name="crear" style="background: #BFDBC5; color: #3F4742;">
                        Crear cuenta
                    </button>
                    <button type="submit" class="btn-login" name="inicio">
                        Iniciar Sesión
                    </button>
                </form>

            </div>
        </section>
    </main>
</body>

</html>