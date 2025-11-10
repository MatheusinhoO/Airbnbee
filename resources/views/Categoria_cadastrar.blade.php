<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Airbnb</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --primary: #FF5A5F;
            --primary-dark: #E14B50;
            --secondary: #00A699;
            --dark: #2B2D42;
            --light: #F7F7F7;
            --gray: #767676;
            --border: #EBEBEB;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f5f5f5;
            color: var(--dark);
        }

        .dashboard {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 250px;
            background-color: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 100;
        }

        .logo {
            display: flex;
            align-items: center;
            padding: 0 20px 20px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 20px;
        }

        .logo i {
            color: var(--primary);
            font-size: 28px;
            margin-right: 10px;
        }

        .logo h1 {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary);
        }

        .menu {
            list-style: none;
        }

        .menu-item {
            padding: 15px 20px;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s;
            border-left: 3px solid transparent;
        }

        .menu-item:hover {
            background-color: rgba(255, 90, 95, 0.1);
        }

        .menu-item.active {
            background-color: rgba(255, 90, 95, 0.1);
            border-left: 3px solid var(--primary);
            color: var(--primary);
        }

        .menu-item i {
            margin-right: 10px;
            font-size: 18px;
            width: 24px;
            text-align: center;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .header h2 {
            font-size: 24px;
            font-weight: 600;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        /* Stats Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
        }

        .stat-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }

        .stat-card-title {
            font-size: 14px;
            color: var(--gray);
            font-weight: 500;
        }

        .stat-card-icon {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }

        .icon-reservas {
            background-color: var(--primary);
        }

        .icon-receita {
            background-color: var(--secondary);
        }

        .icon-ocupacao {
            background-color: #FFB400;
        }

        .icon-avaliacoes {
            background-color: #6A67CE;
        }

        .stat-card-value {
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stat-card-change {
            font-size: 12px;
            display: flex;
            align-items: center;
        }

        .positive {
            color: var(--secondary);
        }

        .negative {
            color: var(--primary);
        }

        /* Charts Section */
        .charts-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-container {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .chart-title {
            font-size: 18px;
            font-weight: 600;
        }

        .chart-actions {
            display: flex;
            gap: 10px;
        }

        .chart-actions select {
            padding: 5px 10px;
            border-radius: 5px;
            border: 1px solid var(--border);
            background-color: white;
            font-size: 14px;
        }

        /* Reservations Table */
        .reservations-table {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        th {
            font-weight: 600;
            color: var(--gray);
            font-size: 14px;
        }

        .status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status.confirmada {
            background-color: rgba(0, 166, 153, 0.1);
            color: var(--secondary);
        }

        .status.pendente {
            background-color: rgba(255, 180, 0, 0.1);
            color: #FFB400;
        }

        .status.cancelada {
            background-color: rgba(255, 90, 95, 0.1);
            color: var(--primary);
        }

        .btn {
            padding: 8px 15px;
            border-radius: 5px;
            border: none;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--border);
            color: var(--dark);
        }

        .btn-outline:hover {
            background-color: #f5f5f5;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .charts-section {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }

            .logo h1,
            .menu-item span {
                display: none;
            }

            .logo {
                justify-content: center;
                padding: 0 0 20px;
            }

            .logo i {
                margin-right: 0;
            }

            .main-content {
                margin-left: 70px;
            }

            .menu-item {
                justify-content: center;
                padding: 15px 0;
            }

            .menu-item i {
                margin-right: 0;
            }
        }
    </style>
</head>

<body>
    <div class="dashboard">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="logo">
                <img src="#" class="fa-airbnb" alt="">
                <h1>Airbnbee Dashboard</h1>
            </div>
            <div class="menu">
                <li class="menu-item active">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </li>
                <li class="menu-item">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Reservas</span>
                </li>
                <li class="menu-item">
                    <i class="fas fa-list"></i>
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">
                        Cadastrar
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('canuncio') }}">Propriedade</a></li>
                        <li><a class="dropdown-item" href="#">Categoria</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item" href="#">Deletar Propriedade</a></li>
                    </ul>
                </li>
                <li class="menu-item">
                    <i class="fas fa-chart-line"></i>
                    <span>Relatórios</span>
                </li>
                <li class="menu-item">
                    <i class="fas fa-comment-alt"></i>
                    <span>Mensagens</span>
                </li>
                <li class="menu-item">
                    <i class="fas fa-star"></i>
                    <span>Avaliações</span>
                </li>
                <li class="menu-item">
                    <i class="fas fa-cog"></i>
                    <span>Configurações</span>
                </li>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h2>Dashboard</h2>
                <div class="user-info">
                    <div class="user-avatar">JS</div>
                    <span>João Silva</span>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="stats-cards">
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-card-title">Reservas Ativas</div>
                        <div class="stat-card-icon icon-reservas">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                    </div>
                    <div class="stat-card-value">24</div>
                    <div class="stat-card-change positive">
                        <i class="fas fa-arrow-up"></i>
                        <span>12% em relação ao mês anterior</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-card-title">Receita Total</div>
                        <div class="stat-card-icon icon-receita">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                    </div>
                    <div class="stat-card-value">R$ 8.240</div>
                    <div class="stat-card-change positive">
                        <i class="fas fa-arrow-up"></i>
                        <span>8% em relação ao mês anterior</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-card-title">Taxa de Ocupação</div>
                        <div class="stat-card-icon icon-ocupacao">
                            <i class="fas fa-bed"></i>
                        </div>
                    </div>
                    <div class="stat-card-value">78%</div>
                    <div class="stat-card-change positive">
                        <i class="fas fa-arrow-up"></i>
                        <span>5% em relação ao mês anterior</span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-card-title">Avaliação Média</div>
                        <div class="stat-card-icon icon-avaliacoes">
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                    <div class="stat-card-value">4.8</div>
                    <div class="stat-card-change negative">
                        <i class="fas fa-arrow-down"></i>
                        <span>0.2 em relação ao mês anterior</span>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="charts-section">
                <div class="chart-container">
                    <div class="chart-header">
                        <div class="chart-title">Receita Mensal</div>
                        <div class="chart-actions">
                            <select>
                                <option>Últimos 6 meses</option>
                                <option>Últimos 12 meses</option>
                                <option>Este ano</option>
                            </select>
                        </div>
                    </div>
                    <canvas id="revenueChart"></canvas>
                </div>

                <div class="chart-container">
                    <div class="chart-header">
                        <div class="chart-title">Reservas por Tipo</div>
                    </div>
                    <canvas id="bookingsChart"></canvas>
                </div>
            </div>

            <!-- Reservations Table -->
            <div class="reservations-table">
                <div class="table-header">
                    <div class="chart-title">Próximas Reservas</div>
                    <button class="btn btn-outline">Ver Todas</button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Hóspede</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Propriedade</th>
                            <th>Valor</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Maria Santos</td>
                            <td>15/06/2023</td>
                            <td>20/06/2023</td>
                            <td>Apartamento Centro</td>
                            <td>R$ 850</td>
                            <td><span class="status confirmada">Confirmada</span></td>
                        </tr>
                        <tr>
                            <td>Carlos Oliveira</td>
                            <td>18/06/2023</td>
                            <td>22/06/2023</td>
                            <td>Casa Praia</td>
                            <td>R$ 1.200</td>
                            <td><span class="status confirmada">Confirmada</span></td>
                        </tr>
                        <tr>
                            <td>Ana Pereira</td>
                            <td>22/06/2023</td>
                            <td>25/06/2023</td>
                            <td>Studio Jardins</td>
                            <td>R$ 520</td>
                            <td><span class="status pendente">Pendente</span></td>
                        </tr>
                        <tr>
                            <td>Roberto Alves</td>
                            <td>25/06/2023</td>
                            <td>30/06/2023</td>
                            <td>Apartamento Centro</td>
                            <td>R$ 1.100</td>
                            <td><span class="status confirmada">Confirmada</span></td>
                        </tr>
                        <tr>
                            <td>Fernanda Lima</td>
                            <td>28/06/2023</td>
                            <td>02/07/2023</td>
                            <td>Casa Praia</td>
                            <td>R$ 1.500</td>
                            <td><span class="status cancelada">Cancelada</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>