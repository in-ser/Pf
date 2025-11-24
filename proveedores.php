<?php
require_once 'util/db/config.php';
requireAuth();
$user = getCurrentUser();

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    try {
        $conn = getConnection();
        
        if ($action === 'create') {
            $stmt = $conn->prepare("INSERT INTO proveedores (codigo_proveedor, nombre_proveedor, ruc, digito_verificador, direccion, telefono, email) VALUES (:codigo, :nombre, :ruc, :dv, :direccion, :telefono, :email)");
            $stmt->execute([
                'codigo' => sanitizeInput($_POST['codigo_proveedor']),
                'nombre' => sanitizeInput($_POST['nombre_proveedor']),
                'ruc' => sanitizeInput($_POST['ruc']),
                'dv' => sanitizeInput($_POST['digito_verificador']),
                'direccion' => sanitizeInput($_POST['direccion'] ?? ''),
                'telefono' => sanitizeInput($_POST['telefono'] ?? ''),
                'email' => sanitizeInput($_POST['email'] ?? '')
            ]);
            $_SESSION['success'] = 'Proveedor creado exitosamente';
        } elseif ($action === 'update') {
            $stmt = $conn->prepare("UPDATE proveedores SET codigo_proveedor = :codigo, nombre_proveedor = :nombre, ruc = :ruc, digito_verificador = :dv, direccion = :direccion, telefono = :telefono, email = :email WHERE id = :id");
            $stmt->execute([
                'codigo' => sanitizeInput($_POST['codigo_proveedor']),
                'nombre' => sanitizeInput($_POST['nombre_proveedor']),
                'ruc' => sanitizeInput($_POST['ruc']),
                'dv' => sanitizeInput($_POST['digito_verificador']),
                'direccion' => sanitizeInput($_POST['direccion'] ?? ''),
                'telefono' => sanitizeInput($_POST['telefono'] ?? ''),
                'email' => sanitizeInput($_POST['email'] ?? ''),
                'id' => $_POST['id']
            ]);
            $_SESSION['success'] = 'Proveedor actualizado exitosamente';
        } elseif ($action === 'delete') {
            $stmt = $conn->prepare("UPDATE proveedores SET activo = 0 WHERE id = :id");
            $stmt->execute(['id' => $_POST['id']]);
            $_SESSION['success'] = 'Proveedor eliminado exitosamente';
        }
        
        header('Location: proveedores.php');
        exit;
    } catch (PDOException $e) {
        error_log("Error en proveedores: " . $e->getMessage());
        $_SESSION['error'] = 'Error al procesar la solicitud';
    }
}

// Obtener proveedores
try {
    $conn = getConnection();
    $stmt = $conn->query("SELECT * FROM proveedores WHERE activo = 1 ORDER BY nombre_proveedor");
    $proveedores = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error al obtener proveedores: " . $e->getMessage());
    $proveedores = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proveedores - Sistema DGI</title>
    <link rel="stylesheet" href="util/css/styles.css">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <a href="dashboard.php" class="logo">
                <div style="width: 40px; height: 40px; background: linear-gradient(135deg, var(--accent-primary), var(--accent-emphasis)); border-radius: 6px; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">SI</div>
                <span>Sistema DGI</span>
            </a>

            <ul class="nav-menu">
                <li><a href="dashboard.php" class="nav-link">Inicio</a></li>
                <li><a href="facturas.php" class="nav-link">Facturas</a></li>
                <li><a href="proveedores.php" class="nav-link active">Proveedores</a></li>
                <li><a href="categorias.php" class="nav-link">Categorías</a></li>
                <li><a href="reportes.php" class="nav-link">Reportes</a></li>
            </ul>

            <div class="nav-actions">
                <button id="theme-toggle" class="theme-toggle"></button>
                <div class="user-menu">
                    <button class="user-button" onclick="toggleUserMenu()">
                        <svg width="20" height="20" fill="currentColor"><path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/></svg>
                        <span><?php echo htmlspecialchars($user['nombre']); ?></span>
                    </button>
                    <div id="userDropdown" class="hidden" style="position: absolute; right: 0; top: 100%; margin-top: 8px; background: var(--bg-secondary); border: 1px solid var(--border-default); border-radius: var(--radius-md); box-shadow: var(--shadow-lg); min-width: 200px; z-index: 1000;">
                        <div style="padding: 12px; border-bottom: 1px solid var(--border-default);">
                            <div style="font-weight: 600; color: var(--text-primary);"><?php echo htmlspecialchars($user['nombre']); ?></div>
                            <div style="font-size: 12px; color: var(--text-secondary);"><?php echo htmlspecialchars($user['email']); ?></div>
                        </div>
                        <a href="util/fphp/auth.php?action=logout" style="display: block; padding: 12px; color: var(--danger); text-decoration: none;">Cerrar Sesión</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <div class="container">
        <div id="alert-container"></div>

        <div class="page-header">
            <div class="flex-between">
                <div>
                    <h1 class="page-title">Gestión de Proveedores</h1>
                    <p class="page-description">Administre los proveedores registrados en el sistema</p>
                </div>
                <button class="btn btn-primary" onclick="openModal('modalProveedor'); resetForm();">
                    <svg width="16" height="16" fill="currentColor"><path d="M10 2a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V3a1 1 0 011-1z"/></svg>
                    Nuevo Proveedor
                </button>
            </div>
        </div>

        <!-- Search -->
        <div class="card mb-3">
            <div class="form-group" style="margin-bottom: 0;">
                <input type="text" id="searchInput" class="form-input" placeholder="Buscar proveedor..." onkeyup="filterTable('searchInput', 'proveedoresTable')">
            </div>
        </div>

        <!-- Table -->
        <div class="card">
            <div class="table-container">
                <table class="table" id="proveedoresTable">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>RUC-DV</th>
                            <th>Dirección</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($proveedores) > 0): ?>
                            <?php foreach ($proveedores as $p): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($p['codigo_proveedor']); ?></strong></td>
                                <td><?php echo htmlspecialchars($p['nombre_proveedor']); ?></td>
                                <td><?php echo htmlspecialchars($p['ruc'] . '-' . $p['digito_verificador']); ?></td>
                                <td><?php echo htmlspecialchars($p['direccion'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($p['telefono'] ?? 'N/A'); ?></td>
                                <td><?php echo htmlspecialchars($p['email'] ?? 'N/A'); ?></td>
                                <td>
                                    <div class="btn-group">
                                        <button class="btn btn-sm btn-secondary" onclick="editProveedor(<?php echo htmlspecialchars(json_encode($p)); ?>)">Editar</button>
                                        <button class="btn btn-sm btn-danger" onclick="deleteProveedor(<?php echo $p['id']; ?>, '<?php echo htmlspecialchars($p['nombre_proveedor']); ?>')">Eliminar</button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center; padding: 24px;">No hay proveedores registrados</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="modalProveedor" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Nuevo Proveedor</h3>
                <button class="modal-close" onclick="closeModal('modalProveedor')">&times;</button>
            </div>
            <form method="POST" id="proveedorForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="create">
                    <input type="hidden" name="id" id="proveedorId">

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">Código Proveedor</label>
                            <input type="text" name="codigo_proveedor" id="codigo_proveedor" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Nombre Proveedor</label>
                            <input type="text" name="nombre_proveedor" id="nombre_proveedor" class="form-input" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label required">RUC</label>
                            <input type="text" name="ruc" id="ruc" class="form-input" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label required">Dígito Verificador</label>
                            <input type="text" name="digito_verificador" id="digito_verificador" class="form-input" maxlength="2" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Dirección</label>
                        <textarea name="direccion" id="direccion" class="form-textarea"></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Teléfono</label>
                            <input type="text" name="telefono" id="telefono" class="form-input">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" id="email" class="form-input">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('modalProveedor')">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <script src="util/js/main.js"></script>
    <script>
        function toggleUserMenu() {
            document.getElementById('userDropdown').classList.toggle('hidden');
        }

        function resetForm() {
            document.getElementById('proveedorForm').reset();
            document.getElementById('formAction').value = 'create';
            document.getElementById('modalTitle').textContent = 'Nuevo Proveedor';
            document.getElementById('proveedorId').value = '';
        }

        function editProveedor(data) {
            document.getElementById('formAction').value = 'update';
            document.getElementById('modalTitle').textContent = 'Editar Proveedor';
            document.getElementById('proveedorId').value = data.id;
            document.getElementById('codigo_proveedor').value = data.codigo_proveedor;
            document.getElementById('nombre_proveedor').value = data.nombre_proveedor;
            document.getElementById('ruc').value = data.ruc;
            document.getElementById('digito_verificador').value = data.digito_verificador;
            document.getElementById('direccion').value = data.direccion || '';
            document.getElementById('telefono').value = data.telefono || '';
            document.getElementById('email').value = data.email || '';
            openModal('modalProveedor');
        }

        function deleteProveedor(id, nombre) {
            if (confirm(`¿Está seguro de eliminar el proveedor "${nombre}"?`)) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="id" value="${id}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }

        <?php if (isset($_SESSION['success'])): ?>
            showAlert('<?php echo addslashes($_SESSION['success']); ?>', 'success');
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            showAlert('<?php echo addslashes($_SESSION['error']); ?>', 'danger');
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        document.addEventListener('click', function(event) {
            const userMenu = document.querySelector('.user-menu');
            if (!userMenu.contains(event.target)) {
                document.getElementById('userDropdown').classList.add('hidden');
            }
        });
    </script>
</body>
</html>
