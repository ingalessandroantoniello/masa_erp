<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masa ERP - Autorizaciones</title>
    <style>
        /* ESTILOS GLOBALES COMPARTIDOS */
        :root {
            --sidebar-bg: #111827;
            --sidebar-hover: #1f2937;
            --sidebar-text: #9ca3af;
            --sidebar-active-text: #ffffff;
            --bg-color: #f3f4f6;
            --card-bg: #ffffff;
            --border-color: #e5e7eb;
            --text-main: #111827;
            --text-muted: #6b7280;
            --primary: #3b82f6;
            --danger: #ef4444;
            --danger-hover: #dc2626;
            --success: #10b981;
            --success-hover: #059669;
            --warning: #f59e0b;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        /* SIDEBAR NAV */
        .sidebar {
            width: 260px;
            background-color: var(--sidebar-bg);
            color: var(--sidebar-text);
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            flex-shrink: 0;
        }

        .sidebar-brand {
            padding: 24px 20px;
            font-size: 1.5rem;
            font-weight: bold;
            color: white;
            border-bottom: 1px solid #374151;
            letter-spacing: 1px;
        }
        .sidebar-brand span { color: var(--primary); }

        .nav-section { padding: 16px 0; border-bottom: 1px solid #374151; }
        .nav-section-title {
            font-size: 0.75rem; text-transform: uppercase; padding: 0 20px;
            margin-bottom: 12px; font-weight: 600; letter-spacing: 0.05em;
        }

        .nav-item {
            display: flex; align-items: center; justify-content: space-between;
            padding: 10px 20px; color: var(--sidebar-text); text-decoration: none;
            font-size: 0.875rem; transition: background 0.2s, color 0.2s;
        }
        .nav-item:hover, .nav-item.active {
            background-color: var(--sidebar-hover); color: var(--sidebar-active-text);
        }

        .badge {
            background-color: var(--danger); color: white; padding: 2px 8px;
            border-radius: 12px; font-size: 0.75rem; font-weight: bold;
        }
        .logout-btn { margin-top: auto; background: #7f1d1d; color: white; }
        .logout-btn:hover { background: #991b1b; }

        /* MAIN CONTENT */
        .main-content {
            flex: 1; display: flex; flex-direction: column; overflow-y: auto;
        }

        /* TOP RATES BAR */
        .top-rates-bar {
            background-color: var(--card-bg); border-bottom: 1px solid var(--border-color);
            padding: 12px 24px; display: flex; align-items: center; gap: 24px; font-size: 0.875rem;
        }
        .rates-title { font-weight: bold; color: var(--text-main); }
        .rate-item {
            display: flex; gap: 8px; background: #f9fafb; padding: 6px 12px;
            border-radius: 6px; border: 1px solid var(--border-color);
        }
        .rate-item span:last-child { font-weight: bold; }

        /* PAGE CONTAINER */
        .page-container {
            padding: 24px; max-width: 1200px; margin: 0 auto; width: 100%;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 24px;
        }
        
        .header h1 { font-size: 1.75rem; margin-bottom: 4px; display: flex; align-items: center; gap: 8px;}
        .header p { color: var(--text-muted); font-size: 0.875rem; }

        /* FILTERS BAR */
        .filters-bar {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
        }

        .filter-btn {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 0.875rem;
            cursor: pointer;
            color: var(--text-muted);
            font-weight: 500;
            transition: all 0.2s;
        }

        .filter-btn.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        /* TABLE STYLES */
        .table-card {
            background: var(--card-bg);
            border-radius: 8px;
            border: 1px solid var(--border-color);
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            overflow: hidden; /* Para redondear bordes de la tabla */
        }

        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            min-width: 900px;
        }

        th, td {
            padding: 16px;
            border-bottom: 1px solid var(--border-color);
            font-size: 0.875rem;
        }

        th {
            background-color: #f9fafb;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
        }

        tr:last-child td { border-bottom: none; }
        
        tr:hover { background-color: #f8fafc; }

        /* BADGES & TEXTS */
        .type-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
            background: #f3f4f6;
            color: #4b5563;
        }
        
        .type-egreso { background: #fee2e2; color: #991b1b; }
        .type-nomina { background: #e0e7ff; color: #3730a3; }
        .type-anulacion { background: #fef3c7; color: #92400e; }

        .amount {
            font-weight: bold;
            font-size: 1rem;
        }
        
        .amount-bs {
            display: block;
            font-size: 0.75rem;
            color: var(--text-muted);
            font-weight: normal;
            margin-top: 2px;
        }

        .requester { font-weight: 500; color: var(--text-main); }
        .date-text { color: var(--text-muted); font-size: 0.75rem; }

        /* ACTION BUTTONS */
        .actions-group {
            display: flex;
            gap: 8px;
        }

        .btn-icon {
            border: none;
            padding: 6px 10px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.875rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 4px;
            color: white;
            transition: opacity 0.2s;
        }

        .btn-icon:hover { opacity: 0.9; }
        .btn-approve { background-color: var(--success); }
        .btn-reject { background-color: var(--danger); }
        .btn-view { background-color: #6b7280; }

    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <nav class="sidebar">
        <div class="sidebar-brand">
            MASA <span>ERP</span>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">📊 Visión General</div>
            <a href="dashboard.php" class="nav-item">Consola Ejecutiva</a>
            <a href="ingresos.php" class="nav-item">Carga de Ventas Diarias</a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">📦 Tesorería y Cuentas</div>
            <!-- Página activa -->
            <a href="aprobaciones.php" class="nav-item active">
                <div>🛡️ Autorizaciones</div>
                <span class="badge">11</span>
            </a>
            <a href="plan_pagos.php" class="nav-item">🏦 Cajas y Saldos</a>
            <a href="egresos.php" class="nav-item">💳 Egresos y Facturas</a>
            <a href="cxc.php" class="nav-item">Liquidaciones Lianas</a>
            <a href="proveedores.php" class="nav-item">Directorio Proveedores</a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">👥 Recursos Humanos</div>
            <a href="empleados.php" class="nav-item">Directorio de Personal</a>
            <a href="horario.php" class="nav-item">Horarios Semanales</a>
            <a href="nomina.php" class="nav-item">Calculadora Nómina</a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">🏛️ Legal y Fiscal</div>
            <a href="fiscal.php" class="nav-item">Contraloría Fiscal</a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">🍳 Operaciones Cocina</div>
            <a href="insumos.php" class="nav-item">📦 Catálogo de Insumos</a>
            <a href="recetas.php" class="nav-item">👨‍🍳 Fichas y Recetas</a>
        </div>

        <a href="?logout=true" class="nav-item logout-btn">
            🚪 Cerrar Sesión
        </a>
    </nav>

    <!-- MAIN CONTENT -->
    <main class="main-content">
        
        <!-- TOP RATES BAR -->
        <div class="top-rates-bar">
            <span class="rates-title">📊 Tasas del Día</span>
            <div class="rate-item">
                <span>💵 Dólar BCV</span>
                <span>Bs. 744,23</span>
            </div>
            <div class="rate-item">
                <span>💶 Euro BCV</span>
                <span>Bs. 846,07</span>
            </div>
            <div class="rate-item">
                <span>🟢 USDT</span>
                <span>Bs. 836,48</span>
            </div>
        </div>

        <!-- PAGE CONTAINER -->
        <div class="page-container">
            
            <header class="header">
                <div>
                    <h1><span>🛡️</span> Centro de Autorizaciones</h1>
                    <p>Revisión y aprobación de transacciones financieras y operativas pendientes.</p>
                </div>
            </header>

            <div class="filters-bar">
                <button class="filter-btn active">Todas (11)</button>
                <button class="filter-btn">Egresos / Compras (5)</button>
                <button class="filter-btn">Nómina (4)</button>
                <button class="filter-btn">Anulaciones (2)</button>
            </div>

            <!-- TABLA DE APROBACIONES -->
            <div class="table-card">
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Referencia</th>
                                <th>Tipo</th>
                                <th>Solicitante / Origen</th>
                                <th>Monto</th>
                                <th>Concepto / Detalles</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Fila 1: Egreso -->
                            <tr>
                                <td>
                                    <strong>#EG-1045</strong>
                                    <div class="date-text">16/08/2026 10:30 AM</div>
                                </td>
                                <td><span class="type-badge type-egreso">Egreso</span></td>
                                <td>
                                    <div class="requester">Rosalio Castillo</div>
                                    <div class="date-text">Caja Principal</div>
                                </td>
                                <td>
                                    <span class="amount">€ 145,50</span>
                                    <span class="amount-bs">Bs. 123.103,18</span>
                                </td>
                                <td>Pago a proveedor (Carnicería - Lote semanal de Arrachera)</td>
                                <td>
                                    <div class="actions-group">
                                        <button class="btn-icon btn-approve" title="Aprobar">✔️</button>
                                        <button class="btn-icon btn-reject" title="Rechazar">✖️</button>
                                        <button class="btn-icon btn-view" title="Ver Soportes">📄</button>
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Fila 2: Nómina -->
                            <tr>
                                <td>
                                    <strong>#NOM-042</strong>
                                    <div class="date-text">15/08/2026 09:00 PM</div>
                                </td>
                                <td><span class="type-badge type-nomina">Nómina</span></td>
                                <td>
                                    <div class="requester">Sistema Automatizado</div>
                                    <div class="date-text">Semana 10/08 al 16/08</div>
                                </td>
                                <td>
                                    <span class="amount">€ 341,19</span>
                                    <span class="amount-bs">Bs. 288.673,32</span>
                                </td>
                                <td>Aprobación de cuadro de nómina y bolsa de bonos (5 Empleados)</td>
                                <td>
                                    <div class="actions-group">
                                        <button class="btn-icon btn-approve" title="Aprobar">✔️</button>
                                        <button class="btn-icon btn-reject" title="Rechazar">✖️</button>
                                        <button class="btn-icon btn-view" title="Revisar Horario">👁️</button>
                                    </div>
                                </td>
                            </tr>

                            <!-- Fila 3: Anulación -->
                            <tr>
                                <td>
                                    <strong>#AN-890</strong>
                                    <div class="date-text">16/08/2026 12:15 PM</div>
                                </td>
                                <td><span class="type-badge type-anulacion">Anulación</span></td>
                                <td>
                                    <div class="requester">Javier Alvarado</div>
                                    <div class="date-text">Caja de Ventas</div>
                                </td>
                                <td>
                                    <span class="amount">$ 25,00</span>
                                    <span class="amount-bs">Bs. 18.605,75</span>
                                </td>
                                <td>Ticket #4029 - Cliente canceló el pedido por demora.</td>
                                <td>
                                    <div class="actions-group">
                                        <button class="btn-icon btn-approve" title="Aprobar Anulación">✔️</button>
                                        <button class="btn-icon btn-reject" title="Rechazar Anulación">✖️</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

</body>
</html>