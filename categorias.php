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
            $stmt = $conn->prepare("INSERT INTO categorias (categoria, descripcion) VALUES (:categoria, :descripcion)");
            $stmt->execute([
                'categoria' => sanitizeInput($_POST['categoria']),
                'descripcion' => sanitizeInput($_POST['descripcion'] ?? '')
            ]);
            $_SESSION['success'] = 'Categoría creada exitosamente';
        } elseif ($action === 'update') {
            $stmt = $conn->prepare("UPDATE categorias SET categoria = :categoria, descripcion = :descripcion WHERE id = :id");
            $stmt->execute([
                'categoria' => sanitizeInput($_POST['categoria']),
                'descripcion' => sanitizeInput($_POST['descripcion'] ?? ''),
                'id' => $_POST['id']
            ]);
            $_SESSION['success'] = 'Categoría actualizada exitosamente';
        } elseif ($action === 'delete') {
            $stmt = $conn->prepare("UPDATE categorias SET activo = 0 WHERE id = :id");
            $stmt->execute(['id' => $_POST['id']]);
            $_SESSION['success'] = 'Categoría eliminada exitosamente';
        }
        
        header('Location: categorias.php');
        exit;
    } catch (PDOException $e) {
        error_log("Error en categorías: " . $e->getMessage());
        $_SESSION['error'] = 'Error al procesar la solicitud';
    }
}

// Obtener categorías
try {
    $conn = getConnection();
    $stmt = $conn->query("SELECT * FROM categorias WHERE activo = 1 ORDER BY categoria");
    $categorias = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log("Error al obtener categorías: " . $e->getMessage());
    $categorias = [];
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorías - Sistema DGI</title>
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
                <li><a href="proveedores.php" class="nav-link">Proveedores</a></li>
                <li><a href="categorias.php" class="nav-link active">Categorías</a></li>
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
                    <h1 class="page-title">Gestión de Categorías</h1>
                    <p class="page-description">Administre las categorías de facturas en el sistema</p>
                </div>
                <button class="btn btn-primary" onclick="openModal('modalCategoria'); resetForm();">
                    <svg width="16" height="16" fill="currentColor"><path d="M10 2a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V3a1 1 0 011-1z"/></svg>
                    Nueva Categoría
                </button>
            </div>
        </div>

        <!-- Categories Grid -->
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
            <?php foreach ($categorias as $cat): ?>
            <div class="card">
                <div class="card-header">
                    <span><?php echo htmlspecialchars($cat['categoria']); ?></span>
                    <div class="btn-group">
                        <button class="btn btn-sm btn-secondary" onclick="editCategoria(<?php echo htmlspecialchars(json_encode($cat)); ?>)">
                            <svg width="14" height="14" fill="currentColor"><path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z"/></svg>
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="deleteCategoria(<?php echo $cat['id']; ?>, '<?php echo htmlspecialchars($cat['categoria']); ?>')">
                            <svg width="14" height="14" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <p style="color: var(--text-secondary); margin: 0;"><?php echo htmlspecialchars($cat['descripcion'] ?: 'Sin descripción'); ?></p>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if (count($categorias) === 0): ?>
            <div class="card" style="grid-column: 1/-1;">
                <p style="text-align: center; color: var(--text-secondary); padding: 24px; margin: 0;">
                    No hay categorías registradas. Haga clic en "Nueva Categoría" para agregar una.
                </p>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal -->
    <div id="modalCategoria" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Nueva Categoría</h3>
                <button class="modal-close" onclick="closeModal('modalCategoria')">&times;</button>
            </div>
            <form method="POST" id="categoriaForm">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="create">
                    <input type="hidden" name="id" id="categoriaId">

                    <div class="form-group">
                        <label class="form-label required">Categoría</label>
                        <input type="text" name="categoria" id="categoria" class="form-input" required placeholder="Ej: Medicamentos">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Descripción</label>
                        <textarea name="descripcion" id="descripcion" class="form-textarea" placeholder="Descripción de la categoría"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('modalCategoria')">Cancelar</button>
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
            document.getElementById('categoriaForm').reset();
            document.getElementById('formAction').value = 'create';
            document.getElementById('modalTitle').textContent = 'Nueva Categoría';
            document.getElementById('categoriaId').value = '';
        }

        function editCategoria(data) {
            document.getElementById('formAction').value = 'update';
            document.getElementById('modalTitle').textContent = 'Editar Categoría';
            document.getElementById('categoriaId').value = data.id;
            document.getElementById('categoria').value = data.categoria;
            document.getElementById('descripcion').value = data.descripcion || '';
            openModal('modalCategoria');
        }

        function deleteCategoria(id, nombre) {
            if (confirm(`¿Está seguro de eliminar la categoría "${nombre}"?`)) {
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
