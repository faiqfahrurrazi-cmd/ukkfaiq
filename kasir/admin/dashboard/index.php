<?php 
session_start();
if($_SESSION['status'] != "login"){
    header("location:../../auth/login.php?pesan=belum_login");
}
include '../../main/connect.php';

$tgl_hari_ini = date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - KASIR FAIQ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../assets/css/style.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            /* Brightened Blue Theme for clearer dashboards */
            --primary: #3b82f6;
            --primary-light: #93c5fd;
            --primary-dark: #1e3a8a;
            --secondary: #2563eb;
            --accent: #0284c7;
            
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;

            /* Background & Surface - brighter */
            --bg-main: #ffffff;
            --bg-alt: #fbfdff;
            --surface: #ffffff;
            --surface-elevated: #ffffff;

            /* Text Colors - darker for contrast */
            --text-primary: #031028;
            --text-secondary: #0f1724;
            --text-tertiary: #64748b;

            /* Border & Divider */
            --border-color: #e6eef8;
            --divider: #e2e8f0;

            /* Shadows */
            --shadow-xs: 0 1px 2px 0 rgb(2 6 23 / 0.04);
            --shadow-sm: 0 2px 6px 0 rgb(2 6 23 / 0.06);
            --shadow-md: 0 6px 12px -4px rgb(2 6 23 / 0.08);
            --shadow-lg: 0 12px 24px -6px rgb(2 6 23 / 0.10);

            /* Gradients */
            --gradient-primary: linear-gradient(135deg, #60a5fa 0%, #3b82f6 60%);
            --gradient-blue: linear-gradient(135deg, #60a5fa 0%, #0284c7 100%);
            --gradient-success: linear-gradient(135deg, #34d399 0%, #10b981 100%);

            /* Radius */
            --radius-sm: 0.5rem;
            --radius-md: 0.75rem;
            --radius-lg: 1rem;
            --radius-xl: 1.25rem;
        }

        body {
            background: var(--bg-main);
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, system-ui, sans-serif;
            color: var(--text-primary);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }

        /* Enhanced Cash Register Icon */
        .cashier-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%);
            border-radius: 12px;
            color: white;
            font-size: 1.5rem;
            box-shadow: 
                0 8px 20px rgba(59, 130, 246, 0.3),
                inset 0 1px 2px rgba(255, 255, 255, 0.2),
                0 0 15px rgba(59, 130, 246, 0.3);
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .cashier-icon::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(255, 255, 255, 0.15) 0%, transparent 50%, rgba(255, 255, 255, 0.08) 100%);
            pointer-events: none;
        }

        .cashier-icon i {
            position: relative;
            z-index: 1;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
        }

        .cashier-icon:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 
                0 12px 28px rgba(59, 130, 246, 0.4),
                inset 0 1px 2px rgba(255, 255, 255, 0.2),
                0 0 20px rgba(59, 130, 246, 0.5);
        }

        .main-wrapper {
            max-width: 1440px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Premium Header */
        .premium-header {
            background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
            border-radius: var(--radius-2xl);
            padding: 2rem;
            margin-bottom: 1.5rem;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--border-color);
            position: relative;
            overflow: hidden;
        }

        .premium-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #3b82f6 0%, #0284c7 100%);
        }

        .header-grid {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .header-main h1 {
            font-size: 2.25rem;
            font-weight: 900;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            letter-spacing: -0.03em;
            background: linear-gradient(135deg, #3b82f6 0%, #1e40af 50%, #0284c7 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            filter: drop-shadow(0 2px 4px rgba(59, 130, 246, 0.2));
        }

        .header-subtitle {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            color: var(--text-secondary);
            font-size: 1rem;
            font-weight: 600;
        }

        .header-subtitle i {
            color: #3b82f6;
            font-size: 1.125rem;
        }

        /* Premium User Card */
        .user-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: linear-gradient(90deg, #f8fbff 0%, #ffffff 100%);
            padding: 0.75rem 1.25rem;
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--divider);
        }

        .user-avatar {
            width: 52px;
            height: 52px;
            border-radius: var(--radius-md);
            background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.125rem;
            color: white;
            box-shadow: 0 6px 12px rgba(59,130,246,0.12);
        }
            --badge-bg: #f0fdf4; 
            --badge-color: #059669; 
            --badge-border: #bbf7d0;
        }
        .box-primary .stat-badge { 
            --badge-bg: #eff6ff; 
            --badge-color: #1e40af; 
            --badge-border: #bfdbfe;
        }
        .box-warning .stat-badge { 
            --badge-bg: #fffbeb; 
            --badge-color: #d97706; 
            --badge-border: #fde68a;
        }
        .box-cyan .stat-badge { 
            --badge-bg: #eff6ff; 
            --badge-color: #1e40af; 
            --badge-border: #bfdbfe;
        }
        .box-purple .stat-badge { 
            --badge-bg: #f3e8ff; 
            --badge-color: #7c3aed; 
            --badge-border: #e9d5ff;
        }

        .stat-label {
            font-size: 0.9375rem;
            font-weight: 700;
            color: var(--text-secondary);
            margin-bottom: 0.625rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--text-primary);
            line-height: 1.1;
            letter-spacing: -0.03em;
        }

        .stat-number small {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-secondary);
            margin-left: 0.25rem;
        }

        /* Main Content Grid */
        .content-layout {
            display: grid;
            grid-template-columns: 1.75fr 1fr;
            gap: 1.5rem;
            align-items: start;
        }

        /* Premium Table Card */
        .premium-table-card {
            background: var(--surface);
            border-radius: var(--radius-2xl);
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .table-card-header {
            padding: 2rem;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-bottom: 1px solid var(--border-color);
        }

        .table-header-content {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .table-title-section h2 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 0.375rem;
            display: flex;
            align-items: center;
            gap: 0.625rem;
        }

        .table-title-section h2 i {
            font-size: 1.75rem;
        }

        .table-description {
            font-size: 0.9375rem;
            color: var(--text-secondary);
            font-weight: 600;
            margin: 0;
        }

        .btn-view-detail {
            padding: 0.75rem 1.5rem;
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: var(--radius-md);
            font-size: 0.9375rem;
            font-weight: 700;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: 0 4px 6px -1px rgb(59 130 246 / 0.3);
            transition: all 0.2s ease;
        }

        .btn-view-detail:hover {
            background: #1e40af;
            transform: translateY(-2px);
            box-shadow: 0 6px 8px -1px rgb(59 130 246 / 0.4);
            color: white;
        }

        /* Modern Table */
        .premium-table {
            width: 100%;
            border-collapse: collapse;
        }

        .premium-table thead th {
            padding: 1.25rem 2rem;
            background: var(--bg-alt);
            border-bottom: 2px solid var(--border-color);
            font-size: 0.8125rem;
            font-weight: 800;
            color: var(--text-secondary);
            text-transform: uppercase;
            letter-spacing: 0.075em;
            text-align: left;
        }

        .premium-table tbody tr {
            border-bottom: 1px solid var(--border-color);
            transition: background-color 0.15s ease;
        }

        .premium-table tbody tr:hover {
            background: var(--bg-main);
        }

        .premium-table tbody tr:last-child {
            border-bottom: none;
        }

        .premium-table tbody td {
            padding: 1.5rem 2rem;
            vertical-align: middle;
        }

        /* Rank Badges */
        .rank-number {
            width: 42px;
            height: 42px;
            border-radius: var(--radius-md);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1rem;
            margin-right: 1rem;
        }

        .rank-number.gold {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: white;
            box-shadow: 0 4px 6px -1px rgb(251 191 36 / 0.4);
        }

        .rank-number.silver {
            background: linear-gradient(135deg, #e5e7eb 0%, #9ca3af 100%);
            color: white;
            box-shadow: 0 4px 6px -1px rgb(156 163 175 / 0.4);
        }

        .rank-number.bronze {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            color: white;
            box-shadow: 0 4px 6px -1px rgb(217 119 6 / 0.4);
        }

        .rank-number.regular {
            background: var(--bg-alt);
            color: var(--text-secondary);
            border: 2px solid var(--border-color);
        }

        .product-title {
            font-weight: 700;
            color: var(--text-primary);
            font-size: 1rem;
        }

        .qty-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            color: #1e40af;
            border-radius: var(--radius-md);
            font-size: 0.9375rem;
            font-weight: 700;
            border: 1px solid #bfdbfe;
        }

        .revenue-value {
            font-weight: 800;
            color: var(--success);
            font-size: 1.0625rem;
        }

        /* Quick Actions Section */
        .actions-section {
            position: sticky;
            top: 2rem;
        }

        .section-header {
            margin-bottom: 1.25rem;
        }

        .section-header h3 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--text-primary);
        }

        .actions-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .action-item {
            background: var(--surface);
            border: 2px solid var(--border-color);
            border-radius: var(--radius-xl);
            padding: 2rem 1.25rem;
            text-align: center;
            text-decoration: none;
            transition: all 0.2s ease;
            box-shadow: var(--shadow-xs);
        }

        .action-item:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: var(--action-accent);
        }

        .action-item.action-blue { --action-accent: #3b82f6; }
        .action-item.action-green { --action-accent: var(--success); }
        .action-item.action-orange { --action-accent: var(--warning); }
        .action-item.action-purple { --action-accent: var(--secondary); }

        .action-icon-box {
            width: 64px;
            height: 64px;
            border-radius: var(--radius-lg);
            background: var(--action-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }

        .action-item.action-blue .action-icon-box { 
            --action-bg: linear-gradient(135deg, #3b82f6 0%, #1e40af 100%); 
        }
        .action-item.action-green .action-icon-box { 
            --action-bg: linear-gradient(135deg, #10b981 0%, #059669 100%); 
        }
        .action-item.action-orange .action-icon-box { 
            --action-bg: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); 
        }
        .action-item.action-purple .action-icon-box { 
            --action-bg: linear-gradient(135deg, var(--secondary) 0%, var(--primary) 100%); 
        }

        .action-icon-box i {
            color: white;
            font-size: 1.75rem;
        }

        .action-title {
            font-weight: 700;
            color: var(--text-primary);
            font-size: 0.9375rem;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .content-layout {
                grid-template-columns: 1fr;
            }

            .actions-section {
                position: relative;
                top: 0;
            }

            .actions-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .main-wrapper {
                padding: 1rem;
            }

            .premium-header {
                padding: 1.5rem;
            }

            .header-main h1 {
                font-size: 1.75rem;
            }

            .stats-container {
                grid-template-columns: 1fr;
            }

            .stat-number {
                font-size: 2rem;
            }

            .actions-grid {
                grid-template-columns: 1fr;
            }

            .premium-table thead th,
            .premium-table tbody td {
                padding: 1rem;
            }

            .table-card-header {
                padding: 1.5rem;
            }
        }

        /* Clean Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
            height: 10px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-alt);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: var(--radius-sm);
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--text-tertiary);
        }

        /* White stats table for high contrast */
        .white-stats-card {
            background: #ffffff;
            border-radius: var(--radius-lg);
            border: 1px solid var(--divider);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            margin-bottom: 1.75rem;
        }

        .white-stats-table {
            width: 100%;
            border-collapse: collapse;
        }

        .white-stats-table th,
        .white-stats-table td {
            padding: 1rem 1.25rem;
            text-align: left;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
            color: var(--text-secondary);
            font-weight: 700;
        }

        .white-stats-table td.value {
            text-align: right;
            color: var(--text-primary);
            font-size: 1.25rem;
            font-weight: 800;
        }

        .white-stats-table td.value small {
            font-size: 0.8125rem;
            color: var(--text-tertiary);
            font-weight: 700;
            margin-left: 0.375rem;
        }

        /* Quick Actions header styling */
        .actions-section .section-header h3 {
            color: white;
            background: linear-gradient(90deg, #2563eb 0%, #3b82f6 100%);
            display: inline-block;
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
            margin: 0 0 0.75rem 0;
        }

        /* Ensure actions-section spacing from products */
        .actions-section {
            margin-top: 0.75rem;
        }
        /* Disable animations and transitions on desktop to keep dashboard static */
        @media (min-width: 768px) {
            * { transition: none !important; animation: none !important; }
            .stat-number, .action-item, .cashier-icon, .card, .btn { transition: none !important; }
        }
    </style>
</head>
<body>

<div class="d-flex">
    <?php include '../../template/sidebar.php'; ?>

    <div class="main-wrapper w-100">
        
        <!-- Premium Header -->
        <div class="premium-header">
            <div class="header-grid">
                <div class="header-main">
                    <h1>Dashboard Overview</h1>
                    <div class="header-subtitle">
                        <i class="fas fa-calendar-day"></i>
                        <span><?= strftime('%A, %d %B %Y', strtotime($tgl_hari_ini)); ?></span>
                    </div>
                </div>
                <div class="user-card">
                    <div class="user-avatar">
                        <?= strtoupper(substr($_SESSION['username'], 0, 2)); ?>
                    </div>
                    <div class="user-details">
                        <h4><?= $_SESSION['username']; ?></h4>
                        <p><?= $_SESSION['role']; ?></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Container replaced by white table for clarity -->
        <div class="stats-container">
            <div class="white-stats-card">
                <table class="white-stats-table">
                    <tbody>
                        <tr>
                            <td>LIVE<br><div class="stat-label">Omzet Hari Ini</div></td>
                            <?php 
                                $q_omset = mysqli_query($conn, "SELECT SUM(TotalHarga) as total FROM penjualan WHERE TanggalPenjualan LIKE '$tgl_hari_ini%'");
                                $d_omset = mysqli_fetch_assoc($q_omset);
                                $omset = $d_omset['total'] ?? 0;
                            ?>
                            <td class="value">Rp <?= number_format($omset); ?></td>
                        </tr>

                        <tr>
                            <td>TODAY<br><div class="stat-label">Produk Terjual</div></td>
                            <?php 
                                $q_pdk = mysqli_query($conn, "SELECT SUM(JumlahProduk) as terjual FROM detailpenjualan 
                                                              JOIN penjualan ON detailpenjualan.PenjualanID = penjualan.PenjualanID 
                                                              WHERE TanggalPenjualan LIKE '$tgl_hari_ini%'");
                                $d_pdk = mysqli_fetch_assoc($q_pdk);
                                $terjual = $d_pdk['terjual'] ?? 0;
                            ?>
                            <td class="value"><?= number_format($terjual); ?><small>Unit</small></td>
                        </tr>

                        <tr>
                            <td>ACTIVE<br><div class="stat-label">Total Member</div></td>
                            <?php 
                                $q_plg = mysqli_query($conn, "SELECT COUNT(*) as total FROM pelanggan");
                                $d_plg = mysqli_fetch_assoc($q_plg);
                                $members = $d_plg['total'] ?? 0;
                            ?>
                            <td class="value"><?= number_format($members); ?><small>Member</small></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Main Content Layout -->
        <div class="content-layout">
            <!-- Best Sellers Table -->
            <div class="premium-table-card">
                <div class="table-card-header">
                    <div class="table-header-content">
                        <div class="table-title-section">
                            <h2>
                                <i class="fas fa-fire text-warning"></i>
                                Produk Terlaris
                            </h2>
                            <p class="table-description">Top 5 produk dengan penjualan tertinggi</p>
                        </div>
                        <a href="../laporan/index.php" class="btn-view-detail">
                            Lihat Detail
                            <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="premium-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Terjual</th>
                                <th class="text-end">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $best = mysqli_query($conn, "SELECT NamaProduk, SUM(JumlahProduk) as total, SUM(Subtotal) as uang 
                                                        FROM detailpenjualan JOIN produk ON detailpenjualan.ProdukID = produk.ProdukID 
                                                        GROUP BY detailpenjualan.ProdukID ORDER BY total DESC LIMIT 5");
                            $rank = 1;
                            while($b = mysqli_fetch_assoc($best)): 
                                $badge = 'regular';
                                if($rank == 1) $badge = 'gold';
                                elseif($rank == 2) $badge = 'silver';
                                elseif($rank == 3) $badge = 'bronze';
                            ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <span class="rank-number <?= $badge; ?>"><?= $rank; ?></span>
                                        <span class="product-title"><?= $b['NamaProduk']; ?></span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="qty-badge">
                                        <i class="fas fa-cube"></i>
                                        <?= number_format($b['total']); ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <span class="revenue-value">Rp <?= number_format($b['uang']); ?></span>
                                </td>
                            </tr>
                            <?php 
                                $rank++;
                            endwhile; 
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="actions-section">
                <div class="section-header">
                    <h3>Aksi Cepat</h3>
                </div>
                <div class="actions-grid">
                    <a href="../penjualan/index.php" class="action-item action-blue">
                        <div class="action-icon-box">
                            <i class="fas fa-cash-register"></i>
                        </div>
                        <div class="action-title">Kasir</div>
                    </a>
                    <a href="../produk/index.php" class="action-item action-green">
                        <div class="action-icon-box">
                            <i class="fas fa-boxes-stacked"></i>
                        </div>
                        <div class="action-title">Kelola Stok</div>
                    </a>
                    <a href="../laporan/index.php" class="action-item action-orange">
                        <div class="action-icon-box">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <div class="action-title">Laporan</div>
                    </a>
                    <a href="../petugas/index.php" class="action-item action-purple">
                        <div class="action-icon-box">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div class="action-title">Kelola User</div>
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Disable dashboard animations (set true to keep static)
    window.DISABLE_DASH_ANIMS = true;

    document.addEventListener('DOMContentLoaded', function() {
        const counters = document.querySelectorAll('.stat-number');

        counters.forEach(counter => {
            const text = counter.textContent;
            const numberMatch = text.match(/[\d,]+/);

            if (!numberMatch) return;

            const target = parseInt(numberMatch[0].replace(/,/g, ''));

            if (window.DISABLE_DASH_ANIMS) {
                // Immediately set final values without animation
                const formatted = target.toLocaleString('id-ID');
                if (text.includes('Rp')) {
                    counter.textContent = 'Rp ' + formatted;
                } else if (text.includes('Unit')) {
                    counter.innerHTML = formatted + '<small>Unit</small>';
                } else if (text.includes('Member')) {
                    counter.innerHTML = formatted + '<small>Member</small>';
                } else {
                    counter.textContent = formatted;
                }
                return;
            }

            // Fallback: gentle animation (if enabled)
            const duration = 1000;
            let current = 0;
            const increment = target / (duration / 16);

            const updateCounter = () => {
                current += increment;
                if (current < target) {
                    const formatted = Math.floor(current).toLocaleString('id-ID');
                    if (text.includes('Rp')) {
                        counter.textContent = 'Rp ' + formatted;
                    } else if (text.includes('Unit')) {
                        counter.innerHTML = formatted + '<small>Unit</small>';
                    } else if (text.includes('Member')) {
                        counter.innerHTML = formatted + '<small>Member</small>';
                    } else {
                        counter.textContent = formatted;
                    }
                    requestAnimationFrame(updateCounter);
                } else {
                    const formatted = target.toLocaleString('id-ID');
                    if (text.includes('Rp')) {
                        counter.textContent = 'Rp ' + formatted;
                    } else if (text.includes('Unit')) {
                        counter.innerHTML = formatted + '<small>Unit</small>';
                    } else if (text.includes('Member')) {
                        counter.innerHTML = formatted + '<small>Member</small>';
                    } else {
                        counter.textContent = formatted;
                    }
                }
            };

            updateCounter();
        });
    });
</script>
</body>
</html>