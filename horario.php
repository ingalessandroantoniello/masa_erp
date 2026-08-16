<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Horario Masa Cantina - Auditoría Financiera</title>
    <style>
        :root {
            --primary-color: #1f2937;
            --bg-color: #f3f4f6;
            --card-bg: #ffffff;
            --border-color: #e5e7eb;
            --text-main: #111827;
            --text-muted: #6b7280;
        }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: var(--card-bg);
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            padding: 24px;
        }

        /* Header / Nav */
        .header-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 16px;
            margin-bottom: 24px;
        }

        .btn-back {
            text-decoration: none;
            color: #3b82f6;
            font-weight: 500;
        }

        .status-badge {
            background-color: #d1fae5;
            color: #065f46;
            padding: 6px 12px;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: bold;
        }

        /* Title Area */
        .title-section {
            text-align: center;
            margin-bottom: 24px;
        }

        .title-section h1 {
            margin: 0;
            font-size: 2rem;
            letter-spacing: 1px;
        }

        .title-section .subtitle {
            color: var(--text-muted);
            margin-top: 4px;
        }

        .meta-info {
            display: flex;
            justify-content: space-between;
            background: #f9fafb;
            padding: 16px;
            border-radius: 6px;
            border: 1px solid var(--border-color);
            margin-bottom: 24px;
        }

        /* Summary Cards */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 16px;
            margin-bottom: 32px;
        }

        .summary-card {
            background: #f8fafc;
            border: 1px solid var(--border-color);
            padding: 16px;
            border-radius: 6px;
            text-align: center;
        }

        .summary-card span {
            display: block;
        }

        .summary-title {
            font-size: 0.875rem;
            color: var(--text-muted);
            margin-bottom: 8px;
            font-weight: 500;
        }

        .summary-val-eur {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--text-main);
        }

        .summary-val-bs {
            font-size: 0.875rem;
            color: var(--text-muted);
            margin-top: 4px;
        }

        .deduction {
            font-size: 0.75rem;
            color: #ef4444;
            margin-bottom: 4px;
            font-weight: bold;
        }

        /* Tables */
        .table-container {
            overflow-x: auto;
            margin-bottom: 32px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            min-width: 800px;
        }

        th, td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            background-color: #f9fafb;
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        td {
            font-size: 0.875rem;
            vertical-align: middle;
        }

        .worker-name {
            font-weight: 600;
        }

        .shift-badge {
            display: inline-block;
            font-size: 0.75rem;
            padding: 4px 8px;
            border-radius: 4px;
            background: #e5e7eb;
            margin-top: 4px;
            font-weight: 500;
            text-align: center;
        }

        /* Status colors for matrix */
        .shift-doble { background: #fee2e2; color: #991b1b; }
        .shift-noct { background: #e0e7ff; color: #3730a3; }
        .shift-diurno { background: #fef3c7; color: #92400e; }
        .shift-libre { background: #f3f4f6; color: #4b5563; }
        
        .footer-status {
            background: #f9fafb;
            padding: 16px;
            border-radius: 6px;
            border: 1px solid var(--border-color);
        }

        .footer-status h3 {
            margin: 0;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>
<body>
    <div class="container">
        
        <!-- Navegación y Estatus -->
        <div class="header-nav">
            <a href="horario.php" class="btn-back">← Volver</a>
            <div class="status-badge">
                Estatus: APROBADO
            </div>
        </div>

        <!-- Encabezado Principal -->
        <div class="title-section">
            <h1>MASA CANTINA</h1>
            <p class="subtitle">Auditoría Financiera - Proyección Exacta (7 Días)</p>
        </div>

        <div class="meta-info">
            <div>Semana del 06/07/2026</div>
            <div>Firma: <strong>Javier Alvarado</strong></div>
        </div>

        <!-- Resumen Financiero -->
        <div class="summary-grid">
            <div class="summary-card">
                <span class="summary-title">Transf. 1: Nómina Legal Base</span>
                <span class="summary-val-eur">€ 55,13</span>
                <span class="summary-val-bs">Bs. 46.639,82</span>
            </div>
            <div class="summary-card">
                <div class="deduction">-10€ Alim.</div>
                <span class="summary-title">Transf. 2 y 3: Bolsa de Bonos</span>
                <span class="summary-val-eur">€ 286,07</span>
                <span class="summary-val-bs">Bs. 242.033,51</span>
            </div>
            <div class="summary-card">
                <span class="summary-title">Total Salida de Caja (Semanal)</span>
                <span class="summary-val-eur">€ 341,19</span>
                <span class="summary-val-bs">Bs. 288.673,32</span>
            </div>
        </div>

        <!-- Tabla de Cálculos por Trabajador -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Trabajador</th>
                        <th>Tasa Operativa</th>
                        <th>Hrs Efectivas</th>
                        <th>Generado Bruto</th>
                        <th>Restar: Recibo Ley</th>
                        <th>Bolsa Variable (-Alim)</th>
                        <th>Total Efectivo de Caja</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="worker-name">DEIBYS ACOSTA</div>
                            <div class="shift-badge shift-noct">🌙 Noct.</div>
                        </td>
                        <td>€ 1.70</td>
                        <td>48h Totales</td>
                        <td>€ 81,60</td>
                        <td>- € 10,03</td>
                        <td>
                            <div>€ 60,98</div>
                            <div class="summary-val-bs">Bs. 51.596,40</div>
                        </td>
                        <td>
                            <div><strong>€ 71,02</strong></div>
                            <div class="summary-val-bs">Bs. 60.084,85</div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="worker-name">ELIAS SANCHEZ</div>
                            <div class="shift-badge shift-noct">🌙 Noct.</div>
                        </td>
                        <td>€ 1.70</td>
                        <td>40h Totales</td>
                        <td>€ 68,00</td>
                        <td>- € 11,69</td>
                        <td>
                            <div>€ 45,63</div>
                            <div class="summary-val-bs">Bs. 38.609,17</div>
                        </td>
                        <td>
                            <div><strong>€ 57,32</strong></div>
                            <div class="summary-val-bs">Bs. 48.496,81</div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="worker-name">GERARDO HERRERA</div>
                            <div class="shift-badge shift-noct">🌙 Noct.</div>
                        </td>
                        <td>€ 1.70</td>
                        <td>48h Totales</td>
                        <td>€ 81,60</td>
                        <td>- € 11,69</td>
                        <td>
                            <div>€ 59,23</div>
                            <div class="summary-val-bs">Bs. 50.115,77</div>
                        </td>
                        <td>
                            <div><strong>€ 70,92</strong></div>
                            <div class="summary-val-bs">Bs. 60.003,41</div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="worker-name">JOIBER AGUERO</div>
                            <div class="shift-badge shift-noct">🌙 Noct.</div>
                        </td>
                        <td>€ 1.70</td>
                        <td>40h Totales</td>
                        <td>€ 68,00</td>
                        <td>- € 10,03</td>
                        <td>
                            <div>€ 47,38</div>
                            <div class="summary-val-bs">Bs. 40.089,80</div>
                        </td>
                        <td>
                            <div><strong>€ 57,42</strong></div>
                            <div class="summary-val-bs">Bs. 48.578,24</div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <div class="worker-name">YORDANIS ZAMBRANO</div>
                            <div class="shift-badge shift-noct">🌙 Noct.</div>
                        </td>
                        <td>€ 1.70</td>
                        <td>56h Totales</td>
                        <td>€ 95,20</td>
                        <td>- € 11,69</td>
                        <td>
                            <div>€ 72,83</div>
                            <div class="summary-val-bs">Bs. 61.622,37</div>
                        </td>
                        <td>
                            <div><strong>€ 84,52</strong></div>
                            <div class="summary-val-bs">Bs. 71.510,02</div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Matriz Operativa Diaria -->
        <h3>Matriz Operativa Diaria</h3>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Trabajador</th>
                        <th>Lunes</th>
                        <th>Martes</th>
                        <th>Miercoles</th>
                        <th>Jueves</th>
                        <th>Viernes</th>
                        <th>Sabado</th>
                        <th>Domingo</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="worker-name">DEIBYS ACOSTA</td>
                        <td><span class="shift-badge shift-doble">Doble</span></td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                        <td><span class="shift-badge shift-libre">Libre</span></td>
                        <td><span class="shift-badge shift-diurno">Diurno</span></td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                        <td><span class="shift-badge shift-libre">Libre</span></td>
                    </tr>
                    <tr>
                        <td class="worker-name">ELIAS SANCHEZ</td>
                        <td><span class="shift-badge shift-libre">Libre</span></td>
                        <td><span class="shift-badge shift-diurno">Diurno</span></td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                        <td><span class="shift-badge shift-diurno">Diurno</span></td>
                        <td><span class="shift-badge shift-libre">Libre</span></td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                    </tr>
                    <tr>
                        <td class="worker-name">GERARDO HERRERA</td>
                        <td><span class="shift-badge shift-diurno">Diurno</span></td>
                        <td><span class="shift-badge shift-libre">Libre</span></td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                        <td><span class="shift-badge shift-libre">Libre</span></td>
                        <td><span class="shift-badge shift-diurno">Diurno</span></td>
                        <td><span class="shift-badge shift-doble">Doble</span></td>
                    </tr>
                    <tr>
                        <td class="worker-name">JOIBER AGUERO</td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                        <td><span class="shift-badge shift-libre">Libre</span></td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                        <td><span class="shift-badge shift-libre">Libre</span></td>
                    </tr>
                    <tr>
                        <td class="worker-name">YORDANIS ZAMBRANO</td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                        <td><span class="shift-badge shift-doble">Doble</span></td>
                        <td><span class="shift-badge shift-libre">Libre</span></td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                        <td><span class="shift-badge shift-noct">Nocturno</span></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="footer-status">
            <h3><span>🔐</span> Auditoría Estatus</h3>
        </div>
        
    </div>
</body>
</html>