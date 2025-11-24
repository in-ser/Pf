<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistema DGI</title>
    <link rel="stylesheet" href="util/css/styles.css">
    <style>
        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-primary) 100%);
        }

        .login-card {
            background-color: var(--bg-secondary);
            border: 1px solid var(--border-default);
            border-radius: var(--radius-lg);
            padding: 40px;
            max-width: 450px;
            width: 100%;
            box-shadow: var(--shadow-lg);
        }

        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-logo {
            width: 80px;
            height: 80px;
            margin: 0 auto 16px;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-emphasis));
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 36px;
            font-weight: bold;
        }

        .login-title {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-primary);
        }

        .login-subtitle {
            color: var(--text-secondary);
            font-size: 14px;
        }

        .login-footer {
            text-align: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid var(--border-default);
        }

        .login-footer a {
            color: var(--accent-primary);
            text-decoration: none;
            font-weight: 500;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        .theme-toggle-login {
            position: absolute;
            top: 20px;
            right: 20px;
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 24px;
            }

            .login-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <button id="theme-toggle" class="theme-toggle theme-toggle-login"></button>

    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">SI</div>
                <h1 class="login-title">Iniciar Sesión</h1>
                <p class="login-subtitle">Sistema de Gestión DGI - Servicios Integrales S.A.</p>
            </div>

            <div id="alert-container"></div>

            <form id="loginForm" method="POST" action="util/fphp/auth.php">
                <input type="hidden" name="action" value="login">
                
                <div class="form-group">
                    <label for="email" class="form-label required">Correo Electrónico</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        class="form-input" 
                        placeholder="usuario@ejemplo.com"
                        required
                        autocomplete="email"
                    >
                </div>

                <div class="form-group">
                    <label for="password" class="form-label required">Contraseña</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        class="form-input" 
                        placeholder="••••••••"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-block mt-3">
                    <svg width="16" height="16" fill="currentColor">
                        <path d="M3 3a2 2 0 012-2h6a2 2 0 012 2v2a1 1 0 11-2 0V3H5v10h6v-2a1 1 0 112 0v2a2 2 0 01-2 2H5a2 2 0 01-2-2V3zm9.707 4.293a1 1 0 00-1.414 1.414L12.586 10H7a1 1 0 100 2h5.586l-1.293 1.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3z"/>
                    </svg>
                    Iniciar Sesión
                </button>
            </form>

            <div class="login-footer">
                <p style="color: var(--text-secondary); margin-bottom: 8px;">¿No tienes una cuenta?</p>
                <a href="register.php">Crear cuenta nueva</a>
            </div>

            <div style="margin-top: 24px; padding: 16px; background: var(--accent-subtle); border-radius: var(--radius-sm); font-size: 13px; color: var(--text-secondary);">
                <strong>Cuenta de prueba:</strong><br>
                Email: admin@serviciosintegrales.com<br>
                Password: admin123
            </div>
        </div>
    </div>

    <script src="util/js/main.js"></script>
    <script>
        // Mostrar mensajes de error/éxito desde PHP
        <?php if (isset($_SESSION['error'])): ?>
            showAlert('<?php echo addslashes($_SESSION['error']); ?>', 'danger');
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            showAlert('<?php echo addslashes($_SESSION['success']); ?>', 'success');
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
    </script>
</body>
</html>
