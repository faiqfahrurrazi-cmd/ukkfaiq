<?php
// Mengambil nama folder aktif untuk menentukan menu mana yang 'active'
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    * {
        font-family: 'Poppins', sans-serif;
    }

    /* ========================================
       DISABLE ANIMATION ON FIRST LOAD
       ======================================== */

    .no-transition {
        transition: none !important;
    }

    /* ========================================
       PREMIUM 3D SIDEBAR
       ======================================== */

    .sidebar-3d {
        background: linear-gradient(145deg, #1a2636, #0f172a);
        width: 280px;
        min-height: 100vh;
        position: fixed;
        box-shadow: 
            12px 0 40px rgba(0, 0, 0, 0.85),
            inset -8px 0 20px rgba(0, 0, 0, 0.4);
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1000;
        transform-style: preserve-3d;
        perspective: 1200px;
        backdrop-filter: blur(5px);
    }

    .sidebar-3d.collapsed {
        width: 90px;
    }

    /* ========================================
       SIDEBAR HEADER WITH GLASSMORPHISM
       ======================================== */

    .header-3d {
        padding: 28px 20px;
        background: linear-gradient(145deg, rgba(45, 61, 82, 0.8), rgba(26, 38, 54, 0.9));
        box-shadow: 
            0 8px 24px rgba(0, 0, 0, 0.4),
            inset 0 1px 0 rgba(255, 255, 255, 0.08);
        display: flex;
        align-items: center;
        justify-content: space-between;
        transform: translateZ(20px);
        border-bottom: 1px solid rgba(0, 163, 214, 0.08);
    }

    .logo-3d {
        display: flex;
        align-items: center;
        gap: 14px;
        color: white;
    }

    .logo-icon-3d {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 50%, var(--secondary) 100%);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        box-shadow: 
            6px 6px 20px rgba(0, 163, 214, 0.32),
            -2px -2px 10px rgba(255, 255, 255, 0.08),
            0 0 24px rgba(0, 163, 214, 0.26),
            inset 0 1px 3px rgba(255, 255, 255, 0.15);
        transform: translateZ(10px);
        position: relative;
        overflow: hidden;
    }

    .logo-icon-3d::before {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        background: linear-gradient(45deg, rgba(255, 255, 255, 0.15) 0%, transparent 50%, rgba(255, 255, 255, 0.08) 100%);
        pointer-events: none;
    }

    .logo-icon-3d::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.2), transparent);
        pointer-events: none;
    }

    .logo-icon-3d i {
        position: relative;
        z-index: 1;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    .logo-text-3d {
        font-weight: 900;
        font-size: 1.25rem;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 50%, var(--secondary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        text-shadow: none;
        letter-spacing: 1.2px;
        filter: drop-shadow(0 2px 6px rgba(99, 102, 241, 0.25));
    }

    .sidebar-3d.collapsed .logo-text-3d {
        display: none;
    }

    /* ========================================
       TOGGLE BUTTON - PREMIUM
       ======================================== */

    .toggle-3d {
        width: 40px;
        height: 40px;
        background: linear-gradient(145deg, rgba(99, 102, 241, 0.15), rgba(99, 102, 241, 0.05));
        border: 1px solid rgba(99, 102, 241, 0.2);
        border-radius: 10px;
        color: #818cf8;
        cursor: pointer;
        box-shadow: 
            4px 4px 12px rgba(0, 0, 0, 0.5),
            -2px -2px 8px rgba(255, 255, 255, 0.05);
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .toggle-3d:hover {
        box-shadow: 
            6px 6px 16px rgba(0, 163, 214, 0.28),
            -3px -3px 10px rgba(255, 255, 255, 0.08);
        transform: scale(1.08);
        background: linear-gradient(145deg, rgba(0, 163, 214, 0.18), rgba(0, 163, 214, 0.08));
        color: var(--primary);
    }

    .toggle-3d:active {
        box-shadow: 
            inset 3px 3px 8px rgba(0, 0, 0, 0.7),
            inset -2px -2px 6px rgba(255, 255, 255, 0.05);
        transform: scale(0.95);
    }

    /* ========================================
       NAVIGATION - PREMIUM 3D
       ======================================== */

    .nav-3d {
        padding: 24px 15px;
        list-style: none;
        margin: 0;
    }

    .nav-item-3d {
        margin-bottom: 12px;
    }

    .nav-link-3d {
        display: flex;
        align-items: center;
        padding: 14px 18px;
        color: rgba(255, 255, 255, 0.65);
        text-decoration: none;
        border-radius: 14px;
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        font-weight: 600;
        background: linear-gradient(145deg, rgba(26, 38, 54, 0.6), rgba(15, 23, 42, 0.8));
        box-shadow: 
            3px 3px 10px rgba(0, 0, 0, 0.4),
            -2px -2px 8px rgba(255, 255, 255, 0.03);
        transform: translateZ(5px);
        position: relative;
        overflow: hidden;
    }

    .nav-link-3d::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        height: 100%;
        width: 3px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border-radius: 3px;
        transform: scaleY(0);
        transform-origin: center;
        transition: transform 0.3s ease;
    }

    /* ========================================
       HOVER EFFECTS - RAISED 3D
       ======================================== */

    .nav-link-3d:hover:not(.active) {
        color: white;
        transform: translateZ(15px) translateX(6px);
        box-shadow: 
            6px 6px 18px rgba(0, 163, 214, 0.22),
            -3px -3px 12px rgba(255, 255, 255, 0.05),
            inset 1px 1px 3px rgba(0, 163, 214, 0.14);
        background: linear-gradient(145deg, rgba(0, 163, 214, 0.12), rgba(0, 163, 214, 0.06));
    }

    .nav-link-3d:hover::before {
        transform: scaleY(1);
    }

    /* ========================================
       ACTIVE MENU - PREMIUM EFFECT
       ======================================== */

    .nav-link-3d.active {
        background: linear-gradient(145deg, #6366f1 0%, #8b5cf6 100%);
        color: white !important;
        box-shadow: 
            inset 3px 3px 10px rgba(0, 0, 0, 0.3),
            inset -2px -2px 8px rgba(255, 255, 255, 0.2),
            0 0 24px rgba(99, 102, 241, 0.45),
            6px 6px 16px rgba(99, 102, 241, 0.2);
        transform: translateZ(3px);
        font-weight: 700;
    }

    .nav-link-3d.active::before {
        transform: scaleY(1);
    }

    /* ========================================
       ICONS
       ======================================== */

    .icon-3d {
        min-width: 24px;
        font-size: 1.15rem;
        margin-right: 14px;
        text-align: center;
        text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.4);
        transition: all 0.3s ease;
    }

    .sidebar-3d.collapsed .icon-3d {
        margin-right: 0;
    }

    .sidebar-3d.collapsed .nav-text-3d {
        display: none;
    }
    .sidebar-3d.collapsed .nav-link-3d {
        justify-content: center;
        padding: 14px 0;
    }

    /* User Card 3D */
    .user-card-3d {
        margin: 20px 15px;
        padding: 15px;
        background: linear-gradient(145deg, #334155, #1e293b);
        border-radius: 12px;
        box-shadow: 
            5px 5px 15px rgba(0, 0, 0, 0.6),
            -3px -3px 10px rgba(255, 255, 255, 0.03);
        display: flex;
        align-items: center;
        gap: 12px;
        transform: translateZ(10px);
    }

    .user-avatar-3d {
        width: 42px;
        height: 42px;
        background: linear-gradient(145deg, #818cf8, #6366f1);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1.2rem;
        color: white;
        box-shadow: 
            3px 3px 8px rgba(0, 0, 0, 0.6),
            -2px -2px 6px rgba(255, 255, 255, 0.05);
    }

    .user-info-3d {
        flex: 1;
    }

    .user-name-3d {
        color: white;
        font-weight: 700;
        font-size: 0.9rem;
        text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.5);
    }

    .user-role-3d {
        color: rgba(255, 255, 255, 0.5);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .sidebar-3d.collapsed .user-card-3d {
        padding: 12px;
        justify-content: center;
    }

    .sidebar-3d.collapsed .user-info-3d {
        display: none;
    }

    /* Logout Button 3D */
    .logout-3d {
        position: absolute;
        bottom: 20px;
        left: 15px;
        right: 15px;
    }

    .btn-logout-3d {
        width: 100%;
        padding: 14px;
        background: linear-gradient(145deg, #ffd54f, #f2b90f);
        border: none;
        border-radius: 12px;
        color: #1a1a1a;
        font-weight: 700;
        text-decoration: none;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        box-shadow: 
            4px 4px 12px rgba(0, 0, 0, 0.35),
            -2px -2px 8px rgba(255, 255, 255, 0.25);
        transition: all 0.3s ease;
        transform: translateZ(5px);
    }

    .btn-logout-3d:hover {
        box-shadow: 
            6px 6px 18px rgba(0, 0, 0, 0.45),
            -3px -3px 10px rgba(255, 255, 255, 0.2);
        transform: translateZ(15px) scale(1.02);
        color: #1a1a1a;
        filter: brightness(1.03);
    }

    .btn-logout-3d:active {
        box-shadow: 
            inset 3px 3px 8px rgba(0, 0, 0, 0.5),
            inset -2px -2px 6px rgba(255, 255, 255, 0.1);
        transform: translateZ(2px);
    }

    .sidebar-3d.collapsed .logout-text-3d {
        display: none;
    }

    /* Spacer */
    .sidebar-spacer-3d {
        width: 270px;
        flex-shrink: 0;
        transition: all 0.4s ease;
    }

    .sidebar-spacer-3d.collapsed {
        width: 85px;
    }

    /* Divider 3D */
    .divider-3d {
        height: 2px;
        background: linear-gradient(90deg, transparent, rgba(102, 126, 234, 0.3), transparent);
        margin: 15px 20px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
    }

    /* Tooltip for collapsed state */
    .sidebar-3d.collapsed .nav-link-3d {
        position: relative;
    }

    .sidebar-3d.collapsed .nav-link-3d:hover::after {
        content: attr(data-title);
        position: absolute;
        left: 100%;
        top: 50%;
        transform: translateY(-50%);
        background: linear-gradient(145deg, #667eea, #764ba2);
        color: white;
        padding: 8px 15px;
        border-radius: 8px;
        white-space: nowrap;
        margin-left: 15px;
        font-size: 0.85rem;
        font-weight: 600;
        box-shadow: 5px 5px 15px rgba(0, 0, 0, 0.4);
        z-index: 1000;
        animation: tooltipFade 0.3s ease;
    }

    @keyframes tooltipFade {
        from {
            opacity: 0;
            margin-left: 10px;
        }
        to {
            opacity: 1;
            margin-left: 15px;
        }
    }

    /* Scrollbar 3D */
    .sidebar-3d::-webkit-scrollbar {
        width: 8px;
    }

    .sidebar-3d::-webkit-scrollbar-track {
        background: #1a202c;
        box-shadow: inset 2px 0 5px rgba(0, 0, 0, 0.5);
    }

    .sidebar-3d::-webkit-scrollbar-thumb {
        background: linear-gradient(145deg, #667eea, #764ba2);
        border-radius: 10px;
        box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
    }

    /* Badge 3D */
    .badge-3d {
        background: linear-gradient(145deg, #f093fb, #f5576c);
        color: white;
        padding: 3px 10px;
        border-radius: 8px;
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        margin-left: auto;
        box-shadow: 2px 2px 6px rgba(0, 0, 0, 0.3);
    }

    .sidebar-3d.collapsed .badge-3d {
        display: none;
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .sidebar-3d {
            width: 85px;
        }
        
        .sidebar-spacer-3d {
            width: 85px;
        }
        
        .sidebar-3d .logo-text-3d,
        .sidebar-3d .nav-text-3d,
        .sidebar-3d .logout-text-3d,
        .sidebar-3d .user-info-3d,
        .sidebar-3d .badge-3d {
            display: none;
        }
        
        .sidebar-3d .nav-link-3d {
            justify-content: center;
        }

        .sidebar-3d .icon-3d {
            margin-right: 0;
        }
    }
</style>

<div class="sidebar-3d no-transition" id="mainSidebar">
    <!-- Header -->
    <div class="header-3d">
        <div class="logo-3d">
            <div class="logo-icon-3d">
                <i class="fas fa-cash-register"></i>
            </div>
            <div class="logo-text-3d">KASIR FAIQ</div>
        </div>
        <button class="toggle-3d" id="toggleSidebar">
            <i class="fas fa-bars"></i>
        </button>
    </div>

    <div class="divider-3d"></div>

    

    <!-- Navigation -->
    <ul class="nav-3d">
        <li class="nav-item-3d">
            <a href="../dashboard/index.php" 
               class="nav-link-3d <?= ($current_dir == 'dashboard') ? 'active' : ''; ?>"
               data-title="Dashboard">
                <i class="icon-3d fas fa-chart-pie"></i>
                <span class="nav-text-3d">Dashboard</span>
            </a>
        </li>
        <li class="nav-item-3d">
            <a href="../penjualan/index.php" 
               class="nav-link-3d <?= ($current_dir == 'penjualan') ? 'active' : ''; ?>"
               data-title="Penjualan">
                <i class="icon-3d fas fa-shopping-cart"></i>
                <span class="nav-text-3d">Penjualan</span>
            </a>
        </li>
        <li class="nav-item-3d">
            <a href="../produk/index.php" 
               class="nav-link-3d <?= ($current_dir == 'produk') ? 'active' : ''; ?>"
               data-title="Data Produk">
                <i class="icon-3d fas fa-boxes"></i>
                <span class="nav-text-3d">Data Produk</span>
            </a>
        </li>
        <li class="nav-item-3d">
            <a href="../pelanggan/index.php" 
               class="nav-link-3d <?= ($current_dir == 'pelanggan') ? 'active' : ''; ?>"
               data-title="Data Pelanggan">
                <i class="icon-3d fas fa-user-tag"></i>
                <span class="nav-text-3d">Data Pelanggan</span>
            </a>
        </li>
        <?php if($_SESSION['role'] == 'admin'): ?>
        <li class="nav-item-3d">
            <a href="../petugas/index.php" 
               class="nav-link-3d <?= ($current_dir == 'petugas') ? 'active' : ''; ?>"
               data-title="Registrasi">
                <i class="icon-3d fas fa-users-cog"></i>
                <span class="nav-text-3d">Registrasi</span>
                <span class="badge-3d">Admin</span>
            </a>
        </li>
        <?php endif; ?>
        <li class="nav-item-3d">
            <a href="../laporan/index.php" 
               class="nav-link-3d <?= ($current_dir == 'laporan') ? 'active' : ''; ?>"
               data-title="Laporan">
                <i class="icon-3d fas fa-file-invoice-dollar"></i>
                <span class="nav-text-3d">Laporan</span>
            </a>
        </li>
    </ul>

    <!-- Logout -->
    <div class="logout-3d">
        <a href="../../auth/logout.php" class="btn-logout-3d" 
           onclick="return confirm('Yakin ingin keluar?')">
            <i class="fas fa-power-off"></i>
            <span class="logout-text-3d">Keluar</span>
        </a>
    </div>
</div>

<!-- Spacer -->
<div class="sidebar-spacer-3d d-none d-md-block no-transition" id="mainSpacer"></div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    const sidebar = $("#mainSidebar");
    const spacer = $("#mainSpacer");
    const btn = $("#toggleSidebar");

    // Load saved state
    if (localStorage.getItem("sidebar_collapsed") === "true") {
        sidebar.addClass("collapsed");
        spacer.addClass("collapsed");
    }

    // Enable transitions after load
    setTimeout(function() {
        sidebar.removeClass("no-transition");
        spacer.removeClass("no-transition");
    }, 100);

    // Toggle sidebar
    btn.click(function() {
        sidebar.toggleClass("collapsed");
        spacer.toggleClass("collapsed");
        
        const isCollapsed = sidebar.hasClass("collapsed");
        localStorage.setItem("sidebar_collapsed", isCollapsed);
    });
});
</script>