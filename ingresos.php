<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masa ERP - Carga de Ventas Diarias</title>
    <style>
        /* Mismos estilos globales del Dashboard */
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
            --primary-hover: #2563eb;
            --danger: #ef4444;
            --success: #10b981;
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

        /* SIDEBAR NAV (Idéntico al Dashboard) */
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
            padding: 24px; max-width: 1000px; margin: 0 auto; width: 100%;
        }

        .header { margin-bottom: 24px; }
        .header h1 { font-size: 1.75rem; margin-bottom: 4px; }
        .header p { color: var(--text-muted); font-size: 0.875rem; }

        /* FORM STYLES (Específico para Ingresos) */
        .form-card {
            background: var(--card-bg);
            border-radius: 8px;
            border: 1px solid var(--border-color);
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
            padding: 24px;
        }

        .form-section-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 16px;
            padding-bottom: 8px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group label {
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-main);
        }

        .form-group input, .form-group select {
            padding: 10px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            font-size: 0.875rem;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-group input:focus, .form-group select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
        }

        .input-icon-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .input-icon-wrapper span {
            position: absolute;
            left: 12px;
            color: var(--text-muted);
            font-weight: 500;
        }

        .input-icon-wrapper input {
            padding-left: 32px;
            width: 100%;
        }

        .btn-submit {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            width: 100%;
            transition: background 0.2s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
        }

        .btn-submit:hover {
            background-color: var(--primary-hover);
        }

        .total-preview {
            background: #f8fafc;
            padding: 16px;
            border-radius: 6px;
            border: 1px dashed #cbd5e1;
            text-align: right;
            margin-bottom: 24px;
        }

        .total-preview span {
            display: block;
            color: var(--text-muted);
            font-size: 0.875rem;
            margin-bottom: 4px;
        }

        .total-preview strong {
            font-size: 1.5rem;
            color: var(--success);
        }
    </style>
</head>
<body>

    <!-- SIDEBAR (Navegación compartida) -->
    <nav class="sidebar">
        <div class="sidebar-brand">
            MASA <span>ERP</span>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">📊 Visión General</div>
            <a href="dashboard.php" class="nav-item">Consola Ejecutiva</a>
            <!-- Aquí marcamos esta página como activa -->
            <a href="ingresos.php" class="nav-item active">Carga de Ventas Diarias</a>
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

        <!-- CONTENEDOR DE LA PÁGINA -->
        <div class="page-container">
            
            <header class="header">
                <h1>📝 Carga de Ventas Diarias</h1>
                <p>Registra los ingresos y cierre de caja del turno operativo.</p>
            </header>

            <form class="form-card" action="#" method="POST">
                
                <h3 class="form-section-title"><span>📅</span> Datos del Turno</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Fecha de Operación</label>
                        <input type="date" required>
                    </div>
                    <div class="form-group">
                        <label>Cajero / Responsable</label>
                        <select required>
                            <option value="">Seleccione...</option>
                            <option value="1">Javier Alvarado</option>
                            <option value="2">Rosalio Castillo</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Turno</label>
                        <select required>
                            <option value="diurno">Diurno</option>
                            <option value="nocturno">Nocturno</option>
                            <option value="doble">Jornada Completa</option>
                        </select>
                    </div>
                </div>

                <h3 class="form-section-title"><span>💵</span> Desglose de Ingresos (Divisas)</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Efectivo Dólares ($)</label>
                        <div class="input-icon-wrapper">
                            <span>$</span>
                            <input type="number" step="0.01" placeholder="0.00" min="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Efectivo Euros (€)</label>
                        <div class="input-icon-wrapper">
                            <span>€</span>
                            <input type="number" step="0.01" placeholder="0.00" min="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Zelle</label>
                        <div class="input-icon-wrapper">
                            <span>$</span>
                            <input type="number" step="0.01" placeholder="0.00" min="0">
                        </div>
                    </div>
                </div>

                <h3 class="form-section-title"><span>🇻🇪</span> Desglose de Ingresos (Bolívares)</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Punto de Venta (Bs)</label>
                        <div class="input-icon-wrapper">
                            <span>Bs</span>
                            <input type="number" step="0.01" placeholder="0.00" min="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Pago Móvil (Bs)</label>
                        <div class="input-icon-wrapper">
                            <span>Bs</span>
                            <input type="number" step="0.01" placeholder="0.00" min="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Delivery App (PedidosYa, etc.)</label>
                        <div class="input-icon-wrapper">
                            <span>$</span>
                            <input type="number" step="0.01" placeholder="0.00" min="0">
                        </div>
                    </div>
                </div>

                <!-- Resumen previo antes de guardar -->
                <div class="total-preview">
                    <span>Total Cuadre Estimado (Equivalente en Euros)</span>
                    <strong>€ 0.00</strong>
                </div>

                <button type="submit" class="btn-submit">
                    💾 Guardar Cierre de Ventas
                </button>
            </form>

        </div>
    </main>

</body>
</html>