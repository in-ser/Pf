<?php
require_once 'util/db/config.php';
requireAuth();
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema DGI</title>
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
                <li><a href="dashboard.php" class="nav-link active">
                    <svg width="16" height="16" fill="currentColor"><path d="M10 2a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V3a1 1 0 011-1z"/></svg>
                    Inicio
                </a></li>
                <li><a href="facturas.php" class="nav-link">
                    <svg width="16" height="16" fill="currentColor"><path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/></svg>
                    Facturas
                </a></li>
                <li><a href="proveedores.php" class="nav-link">
                    <svg width="16" height="16" fill="currentColor"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/></svg>
                    Proveedores
                </a></li>
                <li><a href="categorias.php" class="nav-link">
                    <svg width="16" height="16" fill="currentColor"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"/></svg>
                    Categorías
                </a></li>
                <li><a href="reportes.php" class="nav-link">
                    <svg width="16" height="16" fill="currentColor"><path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/></svg>
                    Reportes
                </a></li>
            </ul>

            <div class="nav-actions">
                <button id="theme-toggle" class="theme-toggle"></button>
                <div class="user-menu">
                    <button class="user-button" onclick="toggleUserMenu()">
                        <svg width="20" height="20" fill="currentColor"><path d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"/></svg>
                        <span><?php echo htmlspecialchars($user['nombre']); ?></span>
                        <svg width="12" height="12" fill="currentColor"><path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
                    </button>
                    <div id="userDropdown" class="hidden" style="position: absolute; right: 0; top: 100%; margin-top: 8px; background: var(--bg-secondary); border: 1px solid var(--border-default); border-radius: var(--radius-md); box-shadow: var(--shadow-lg); min-width: 200px; z-index: 1000;">
                        <div style="padding: 12px; border-bottom: 1px solid var(--border-default);">
                            <div style="font-weight: 600; color: var(--text-primary);"><?php echo htmlspecialchars($user['nombre']); ?></div>
                            <div style="font-size: 12px; color: var(--text-secondary);"><?php echo htmlspecialchars($user['email']); ?></div>
                        </div>
                        <a href="util/fphp/auth.php?action=logout" style="display: block; padding: 12px; color: var(--danger); text-decoration: none; transition: background 0.2s;">
                            <svg width="16" height="16" fill="currentColor" style="vertical-align: middle; margin-right: 8px;"><path d="M3 3a2 2 0 012-2h6a2 2 0 012 2v2a1 1 0 11-2 0V3H5v10h6v-2a1 1 0 112 0v2a2 2 0 01-2 2H5a2 2 0 01-2-2V3zm9.707 4.293a1 1 0 00-1.414 1.414L12.586 10H7a1 1 0 100 2h5.586l-1.293 1.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3z"/></svg>
                            Cerrar Sesión
                        </a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <div class="container">
        <div id="alert-container"></div>

        <div class="page-header">
            <h1 class="page-title">Bienvenido al Sistema DGI</h1>
            <p class="page-description">Servicios Integrales S.A. - Gestión de Facturas y Documentos</p>
        </div>

        <!-- Hero Section -->
        <div class="card" style="background: linear-gradient(135deg, var(--accent-primary), var(--accent-emphasis)); color: white; border: none;">
            <div style="display: flex; align-items: center; gap: 24px; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 250px;">
                    <h2 style="font-size: 28px; margin-bottom: 12px;">Sistema de Control de Facturas</h2>
                    <p style="font-size: 16px; opacity: 0.9; line-height: 1.6;">
                        Gestione de manera eficiente todas las facturas de compras emitidas por sus proveedores. 
                        Mantenga un control digital completo de sus documentos DGI.
                    </p>
                </div>
                <div style="font-size: 80px;">📊</div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 24px; margin-bottom: 32px;">
            <?php
            try {
                $conn = getConnection();
                
                // Total Facturas
                $totalFacturas = $conn->query("SELECT COUNT(*) as total FROM facturas")->fetch()['total'];
                
                // Total Proveedores
                $totalProveedores = $conn->query("SELECT COUNT(*) as total FROM proveedores WHERE activo = 1")->fetch()['total'];
                
                // Total este mes
                $totalMes = $conn->query("SELECT COALESCE(SUM(total), 0) as total FROM facturas WHERE MONTH(fecha_factura) = MONTH(CURRENT_DATE()) AND YEAR(fecha_factura) = YEAR(CURRENT_DATE())")->fetch()['total'];
                
                // Categorías activas
                $totalCategorias = $conn->query("SELECT COUNT(*) as total FROM categorias WHERE activo = 1")->fetch()['total'];
            } catch (PDOException $e) {
                error_log("Error al obtener estadísticas: " . $e->getMessage());
                $totalFacturas = $totalProveedores = $totalMes = $totalCategorias = 0;
            }
            ?>

            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px; margin-bottom: 4px;">Total Facturas</div>
                        <div style="font-size: 32px; font-weight: 600; color: var(--text-primary);"><?php echo number_format($totalFacturas); ?></div>
                    </div>
                    <div style="width: 48px; height: 48px; background: var(--accent-subtle); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; color: var(--accent-primary);">
                        <svg width="24" height="24" fill="currentColor"><path d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z"/></svg>
                    </div>
                </div>
                <a href="facturas.php" style="color: var(--accent-primary); text-decoration: none; font-size: 14px; font-weight: 500;">Ver facturas →</a>
            </div>

            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px; margin-bottom: 4px;">Total Proveedores</div>
                        <div style="font-size: 32px; font-weight: 600; color: var(--text-primary);"><?php echo number_format($totalProveedores); ?></div>
                    </div>
                    <div style="width: 48px; height: 48px; background: var(--success-bg); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; color: var(--success);">
                        <svg width="24" height="24" fill="currentColor"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/></svg>
                    </div>
                </div>
                <a href="proveedores.php" style="color: var(--accent-primary); text-decoration: none; font-size: 14px; font-weight: 500;">Ver proveedores →</a>
            </div>

            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px; margin-bottom: 4px;">Total Este Mes</div>
                        <div style="font-size: 32px; font-weight: 600; color: var(--text-primary);">$<?php echo number_format($totalMes, 2); ?></div>
                    </div>
                    <div style="width: 48px; height: 48px; background: var(--warning-bg); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; color: var(--warning);">
                        <svg width="24" height="24" fill="currentColor"><path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"/><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z"/></svg>
                    </div>
                </div>
                <a href="reportes.php" style="color: var(--accent-primary); text-decoration: none; font-size: 14px; font-weight: 500;">Ver reportes →</a>
            </div>

            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 12px;">
                    <div>
                        <div style="color: var(--text-secondary); font-size: 14px; margin-bottom: 4px;">Categorías</div>
                        <div style="font-size: 32px; font-weight: 600; color: var(--text-primary);"><?php echo number_format($totalCategorias); ?></div>
                    </div>
                    <div style="width: 48px; height: 48px; background: var(--bg-tertiary); border-radius: var(--radius-sm); display: flex; align-items: center; justify-content: center; color: var(--text-primary);">
                        <svg width="24" height="24" fill="currentColor"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z"/><path d="M3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6z"/></svg>
                    </div>
                </div>
                <a href="categorias.php" style="color: var(--accent-primary); text-decoration: none; font-size: 14px; font-weight: 500;">Ver categorías →</a>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card">
            <div class="card-header">Acciones Rápidas</div>
            <div class="card-body">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
                    <a href="facturas.php" class="btn btn-primary">
                        <svg width="16" height="16" fill="currentColor"><path d="M10 2a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V3a1 1 0 011-1z"/></svg>
                        Nueva Factura
                    </a>
                    <a href="proveedores.php" class="btn btn-secondary">
                        <svg width="16" height="16" fill="currentColor"><path d="M8 9a3 3 0 100-6 3 3 0 000 6zM8 11a6 6 0 016 6H2a6 6 0 016-6z"/></svg>
                        Gestionar Proveedores
                    </a>
                    <a href="categorias.php" class="btn btn-secondary">
                        <svg width="16" height="16" fill="currentColor"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4z"/></svg>
                        Gestionar Categorías
                    </a>
                    <a href="reportes.php" class="btn btn-secondary">
                        <svg width="16" height="16" fill="currentColor"><path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5z"/></svg>
                        Ver Reportes
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="card">
            <div class="card-header">Últimas Facturas Registradas</div>
            <div class="card-body">
                <?php
                try {
                    $stmt = $conn->prepare("
                        SELECT f.*, p.nombre_proveedor, c.categoria 
                        FROM facturas f
                        JOIN proveedores p ON f.id_proveedor = p.id
                        JOIN categorias c ON f.id_categoria = c.id
                        ORDER BY f.fecha_creacion DESC
                        LIMIT 5
                    ");
                    $stmt->execute();
                    $facturas = $stmt->fetchAll();

                    if (count($facturas) > 0): ?>
                        <div class="table-container">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Nº Factura</th>
                                        <th>Fecha</th>
                                        <th>Proveedor</th>
                                        <th>Categoría</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($facturas as $factura): ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($factura['numero_factura']); ?></strong></td>
                                        <td><?php echo date('d/m/Y', strtotime($factura['fecha_factura'])); ?></td>
                                        <td><?php echo htmlspecialchars($factura['nombre_proveedor']); ?></td>
                                        <td><span class="badge badge-success"><?php echo htmlspecialchars($factura['categoria']); ?></span></td>
                                        <td><strong>$<?php echo number_format($factura['total'], 2); ?></strong></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p style="text-align: center; color: var(--text-secondary); padding: 24px;">
                            No hay facturas registradas aún. <a href="facturas.php" style="color: var(--accent-primary);">Registrar primera factura</a>
                        </p>
                    <?php endif;
                } catch (PDOException $e) {
                    error_log("Error al obtener facturas recientes: " . $e->getMessage());
                    echo '<p style="color: var(--danger);">Error al cargar las facturas recientes.</p>';
                }
                ?>
            </div>
        </div>
    </div>

    <script src="util/js/main.js"></script>
    <script>
        function toggleUserMenu() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('hidden');
        }

        // Cerrar dropdown al hacer clic fuera
        document.addEventListener('click', function(event) {
            const userMenu = document.querySelector('.user-menu');
            if (!userMenu.contains(event.target)) {
                document.getElementById('userDropdown').classList.add('hidden');
            }
        });
    </script>
</body>
</html>
