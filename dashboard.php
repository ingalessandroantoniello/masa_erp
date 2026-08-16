<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masa ERP - Dashboard Gerencial</title>
    <style>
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
            --success: #10b981;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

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

        .nav-section {
            padding: 16px 0;
            border-bottom: 1px solid #374151;
        }

        .nav-section-title {
            font-size: 0.75rem;
            text-transform: uppercase;
            padding: 0 20px;
            margin-bottom: 12px;
            font-weight: 600;
            letter-spacing: 0.05em;
        }

        .nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: 0.875rem;
            transition: background 0.2s, color 0.2s;
        }

        .nav-item:hover, .nav-item.active {
            background-color: var(--sidebar-hover);
            color: var(--sidebar-active-text);
        }

        .badge {
            background-color: var(--danger);
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .logout-btn {
            margin-top: auto;
            background: #7f1d1d;
            color: white;
        }
        .logout-btn:hover { background: #991b1b; }

        /* MAIN CONTENT */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }

        /* TOP RATES BAR */
        .top-rates-bar {
            background-color: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
            padding: 12px 24px;
            display: flex;
            align-items: center;
            gap: 24px;
            font-size: 0.875rem;
        }

        .rates-title { font-weight: bold; color: var(--text-main); }
        
        .rate-item {
            display: flex;
            gap: 8px;
            background: #f9fafb;
            padding: 6px 12px;
            border-radius: 6px;
            border: 1px solid var(--border-color);
        }

        .rate-item span:last-child { font-weight: bold; }

        /* DASHBOARD CONTENT */
        .dashboard-container {
            padding: 24px;
            max-width: 1400px;
            margin: 0 auto;
            width: 100%;
        }

        .header {
            margin-bottom: 24px;
        }
        
        .header h1 {
            font-size: 1.75rem;
            margin-bottom: 4px;
        }

        .header p { color: var(--text-muted); font-size: 0.875rem; }

        /* KPI GRID */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .kpi-card {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
        }

        .kpi-title { font-size: 0.875rem; color: var(--text-muted); margin-bottom: 8px; font-weight: 500;}
        .kpi-value { font-size: 1.5rem; font-weight: bold; margin-bottom: 4px; }
        .kpi-sub { font-size: 0.75rem; color: var(--text-muted); }
        
        /* Value Colors based on context */
        .val-negative { color: var(--danger); }
        .val-positive { color: var(--success); }
        .val-neutral { color: var(--text-main); }

        /* CHARTS GRID */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 24px;
            margin-bottom: 24px;
        }

        .chart-card {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        .chart-card h3 {
            font-size: 1rem;
            margin-bottom: 16px;
            color: var(--text-main);
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 12px;
        }

        .chart-placeholder {
            height: 250px;
            background: #f9fafb;
            border: 1px dashed #d1d5db;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
        }

        /* WIDGETS GRID */
        .widgets-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
        }

        .widget-card {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        .widget-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .widget-header h3 { font-size: 1rem; }
        .widget-header a { font-size: 0.75rem; color: var(--primary); text-decoration: none; }
        .widget-subtitle { font-size: 0.75rem; color: var(--text-muted); background: #f3f4f6; padding: 2px 6px; border-radius: 4px;}

        .empty-state {
            text-align: center;
            padding: 24px 0;
            color: var(--text-muted);
        }

        .empty-state span { font-size: 2rem; display: block; margin-bottom: 8px; }
        .empty-state p:first-of-type { font-weight: bold; color: var(--text-main); margin-bottom: 4px;}
        .empty-state p:last-of-type { font-size: 0.875rem; }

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
            <a href="dashboard.php" class="nav-item active">Consola Ejecutiva</a>
            <a href="ingresos.php" class="nav-item">Carga de Ventas Diarias</a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">📦 Tesorería y Cuentas</div>
            <a href="aprobaciones.php" class="nav-item">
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

        <!-- DASHBOARD CONTAINER -->
        <div class="dashboard-container">
            
            <header class="header">
                <h1>📊 Dashboard Gerencial</h1>
                <p>Sincronizado con Reportes de Venta Diaria | 15/08/2026</p>
            </header>

            <!-- KPIs -->
            <div class="kpi-grid">
                <div class="kpi-card">
                    <span class="kpi-title">🏦 Liquidez Total</span>
                    <span class="kpi-value val-negative">€ -537,81</span>
                    <span class="kpi-sub">Cajas y Bancos Activos</span>
                </div>
                <div class="kpi-card">
                    <span class="kpi-title">📈 Cx Cobrar (Lianas)</span>
                    <span class="kpi-value val-neutral">€ 4.837,58</span>
                    <span class="kpi-sub">Deuda de Lianas Activa</span>
                </div>
                <div class="kpi-card">
                    <span class="kpi-title">📉 Cx Pagar (Prov.)</span>
                    <span class="kpi-value val-neutral">€ 456,23</span>
                    <span class="kpi-sub">Lotes Pendientes</span>
                </div>
                <div class="kpi-card">
                    <span class="kpi-title">⚡ Venta Diaria Prom.</span>
                    <span class="kpi-value val-neutral">€ 0,00</span>
                    <span class="kpi-sub">En período de 7 Días</span>
                </div>
                <div class="kpi-card">
                    <span class="kpi-title">🛡️ Quick Ratio</span>
                    <span class="kpi-value val-positive">9.42</span>
                    <span class="kpi-sub">Excelente Salud</span>
                </div>
            </div>

            <!-- CHARTS -->
            <div class="charts-grid">
                <div class="chart-card">
                    <h3><span>🗓️</span> Ventas Acumuladas (€)</h3>
                    <div class="chart-placeholder">
                        <canvas id="chart1"></canvas>
                        [Área del Gráfico 1]
                    </div>
                </div>
                <div class="chart-card">
                    <h3><span>📈</span> Ventas del Período (€)</h3>
                    <div class="chart-placeholder">
                        <canvas id="chart2"></canvas>
                        [Área del Gráfico 2]
                    </div>
                </div>
            </div>

            <!-- WIDGETS -->
            <div class="widgets-grid">
                
                <div class="widget-card">
                    <div class="widget-header">
                        <h3><span>🔥</span> Top 5 Productos</h3>
                    </div>
                    <div class="empty-state">
                        <span>🍽️</span>
                        <p>Sin Platos Registrados</p>
                        <p>No hay ítems en este rango de fechas.</p>
                    </div>
                </div>

                <div class="widget-card">
                    <div class="widget-header">
                        <h3><span>👷</span> Equipo del Día (Hoy)</h3>
                        <span class="widget-subtitle">Sabado</span>
                    </div>
                    <div class="empty-state">
                        <span>😴</span>
                        <p>Sin Personal Asignado</p>
                        <p>No hay horario aprobado para hoy.</p>
                    </div>
                </div>

                <div class="widget-card">
                    <div class="widget-header">
                        <h3><span>🚦</span> Alertas Legales</h3>
                        <a href="fiscal.php">Ver Todo</a>
                    </div>
                    <div class="empty-state">
                        <span>✅</span>
                        <p>Todo al día</p>
                        <p>Sin impuestos por vencer.</p>
                    </div>
                </div>

            </div>

        </div>
    </main>

</body>
</html>