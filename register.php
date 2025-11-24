<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Sistema DGI</title>
    <link rel="stylesheet" href="util/css/styles.css">
    <style>
        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: linear-gradient(135deg, var(--bg-secondary) 0%, var(--bg-primary) 100%);
        }

        .register-card {
            background-color: var(--bg-secondary);
            border: 1px solid var(--border-default);
            border-radius: var(--radius-lg);
            padding: 40px;
            max-width: 500px;
            width: 100%;
            box-shadow: var(--shadow-lg);
        }

        .register-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .register-logo {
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

        .register-title {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-primary);
        }

        .register-subtitle {
            color: var(--text-secondary);
            font-size: 14px;
        }

        .register-footer {
            text-align: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid var(--border-default);
        }

        .register-footer a {
            color: var(--accent-primary);
            text-decoration: none;
            font-weight: 500;
        }

        .register-footer a:hover {
            text-decoration: underline;
        }

        .password-requirements {
            margin-top: 8px;
            padding: 12px;
            background: var(--bg-tertiary);
            border-radius: var(--radius-sm);
            font-size: 12px;
            color: var(--text-secondary);
        }

        .password-requirements ul {
            margin: 8px 0 0 20px;
            padding: 0;
        }

        .theme-toggle-register {
            position: absolute;
            top: 20px;
            right: 20px;
        }

        @media (max-width: 480px) {
            .register-card {
                padding: 24px;
            }

            .register-title {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <button id="theme-toggle" class="theme-toggle theme-toggle-register"></button>

    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <div class="register-logo">SI</div>
                <h1 class="register-title">Crear Cuenta</h1>
                <p class="register-subtitle">Sistema de Gestión DGI - Servicios Integrales S.A.</p>
            </div>

            <div id="alert-container"></div>

            <form id="registerForm" method="POST" action="util/fphp/auth.php">
                <input type="hidden" name="action" value="register">
                
                <div class="form-group">
                    <label for="nombre_completo" class="form-label required">Nombre Completo</label>
                    <input 
                        type="text" 
                        id="nombre_completo" 
                        name="nombre_completo" 
                        class="form-input" 
                        placeholder="Juan Pérez"
                        required
                        minlength="3"
                        autocomplete="name"
                    >
                </div>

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
                        minlength="6"
                        autocomplete="new-password"
                    >
                    <div class="password-requirements">
                        <strong>Requisitos de contraseña:</strong>
                        <ul>
                            <li>Mínimo 6 caracteres</li>
                            <li>Se recomienda usar letras, números y símbolos</li>
                        </ul>
                    </div>
                </div>

                <div class="form-group">
                    <label for="confirm_password" class="form-label required">Confirmar Contraseña</label>
                    <input 
                        type="password" 
                        id="confirm_password" 
                        name="confirm_password" 
                        class="form-input" 
                        placeholder="••••••••"
                        required
                        minlength="6"
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-block mt-3">
                    <svg width="16" height="16" fill="currentColor">
                        <path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6z"/>
                    </svg>
                    Crear Cuenta
                </button>
            </form>

            <div class="register-footer">
                <p style="color: var(--text-secondary); margin-bottom: 8px;">¿Ya tienes una cuenta?</p>
                <a href="login.php">Iniciar sesión</a>
            </div>
        </div>
    </div>

    <script src="util/js/main.js"></script>
    <script>
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirm_password').value;

            if (password !== confirmPassword) {
                e.preventDefault();
                showAlert('Las contraseñas no coinciden', 'danger');
                return false;
            }

            if (password.length < 6) {
                e.preventDefault();
                showAlert('La contraseña debe tener al menos 6 caracteres', 'danger');
                return false;
            }
        });
    </script>
</body>
</html>
