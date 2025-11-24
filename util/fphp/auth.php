<?php
require_once '../db/config.php';

header('Content-Type: application/json');

// Procesar Login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    
    if ($_POST['action'] === 'login') {
        $email = sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = 'Por favor complete todos los campos';
            header('Location: ../../login.php');
            exit;
        }

        try {
            $conn = getConnection();
            $stmt = $conn->prepare("SELECT id, nombre_completo, email, password, activo FROM usuarios WHERE email = :email");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                if ($user['activo'] == 0) {
                    $_SESSION['error'] = 'Su cuenta ha sido desactivada. Contacte al administrador.';
                    header('Location: ../../login.php');
                    exit;
                }

                // Actualizar último acceso
                $updateStmt = $conn->prepare("UPDATE usuarios SET ultimo_acceso = NOW() WHERE id = :id");
                $updateStmt->execute(['id' => $user['id']]);

                // Establecer sesión
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_nombre'] = $user['nombre_completo'];
                $_SESSION['user_email'] = $user['email'];

                header('Location: ../../dashboard.php');
                exit;
            } else {
                $_SESSION['error'] = 'Credenciales incorrectas';
                header('Location: ../../login.php');
                exit;
            }
        } catch (PDOException $e) {
            error_log("Error en login: " . $e->getMessage());
            $_SESSION['error'] = 'Error al procesar la solicitud';
            header('Location: ../../login.php');
            exit;
        }
    }
    
    // Procesar Registro
    if ($_POST['action'] === 'register') {
        $nombre_completo = sanitizeInput($_POST['nombre_completo'] ?? '');
        $email = sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';

        // Validaciones
        if (empty($nombre_completo) || empty($email) || empty($password) || empty($confirm_password)) {
            $_SESSION['error'] = 'Por favor complete todos los campos';
            header('Location: ../../register.php');
            exit;
        }

        if ($password !== $confirm_password) {
            $_SESSION['error'] = 'Las contraseñas no coinciden';
            header('Location: ../../register.php');
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['error'] = 'La contraseña debe tener al menos 6 caracteres';
            header('Location: ../../register.php');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = 'Correo electrónico inválido';
            header('Location: ../../register.php');
            exit;
        }

        try {
            $conn = getConnection();
            
            // Verificar si el email ya existe
            $checkStmt = $conn->prepare("SELECT id FROM usuarios WHERE email = :email");
            $checkStmt->execute(['email' => $email]);
            
            if ($checkStmt->fetch()) {
                $_SESSION['error'] = 'Este correo electrónico ya está registrado';
                header('Location: ../../register.php');
                exit;
            }

            // Crear usuario
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO usuarios (nombre_completo, email, password) VALUES (:nombre, :email, :password)");
            $stmt->execute([
                'nombre' => $nombre_completo,
                'email' => $email,
                'password' => $hashedPassword
            ]);

            $_SESSION['success'] = 'Cuenta creada exitosamente. Por favor inicie sesión.';
            header('Location: ../../login.php');
            exit;

        } catch (PDOException $e) {
            error_log("Error en registro: " . $e->getMessage());
            $_SESSION['error'] = 'Error al crear la cuenta';
            header('Location: ../../register.php');
            exit;
        }
    }
}

// Procesar Logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    logout();
}

// Si llega aquí, redirigir al login
header('Location: ../../login.php');
exit;
?>
