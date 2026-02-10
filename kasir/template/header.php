<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

    /* ========================================
       PREMIUM HEADER STYLING
       ======================================== */

    /* Brand Logo Style - Premium */
    .brand-logo {
        background: linear-gradient(135deg, #0ea5a4 0%, #06b6d4 50%, #06b6d4 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 900;
        letter-spacing: 2px;
        font-size: 1.5rem;
        filter: drop-shadow(0 2px 8px rgba(99, 102, 241, 0.3));
        animation: fadeIn 0.6s ease;
    }

    /* Stylish Cash Register Logo - Modern */
    .logo-cashier {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        background: linear-gradient(135deg, #0ea5a4 0%, #0b7280 100%);
        border-radius: 14px;
        color: white;
        font-size: 1.4rem;
        box-shadow: 
            0 8px 24px rgba(14, 165, 164, 0.35),
            inset 0 1px 2px rgba(255, 255, 255, 0.15),
            0 0 16px rgba(14, 165, 164, 0.3);
        position: relative;
        overflow: hidden;
        transition: all 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
        cursor: pointer;
    }

    .logo-cashier::before {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        background: linear-gradient(45deg, rgba(255, 255, 255, 0.15) 0%, transparent 50%, rgba(255, 255, 255, 0.08) 100%);
        pointer-events: none;
    }

    .logo-cashier::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.2), transparent);
        pointer-events: none;
    }

    .logo-cashier i {
        position: relative;
        z-index: 1;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.3));
    }

    .logo-cashier:hover {
        transform: translateY(-4px) scale(1.1);
        box-shadow: 
            0 12px 32px rgba(14, 165, 164, 0.45),
            inset 0 1px 2px rgba(255, 255, 255, 0.25),
            0 0 20px rgba(14, 165, 164, 0.4);
    }

    .logo-cashier:active {
        transform: translateY(0) scale(1.05);
    }

    /* ========================================
       BUTTON & INTERACTIVE ELEMENTS
       ======================================== */

    .btn {
        transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 12px;
        position: relative;
        overflow: hidden;
        font-weight: 600;
        letter-spacing: 0.5px;
    }

    .btn:hover {
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(14, 165, 164, 0.25);
        filter: brightness(1.1);
    }

    .btn:active {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.15);
    }

    /* ========================================
       NAVIGATION & MENU
       ======================================== */

    .nav-link {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 12px;
        margin: 6px 0;
        padding: 12px 18px;
        position: relative;
        color: #cbd5e1 !important;
    }

    .nav-link::before {
        content: '';
        position: absolute;
        left: 0;
        top: 50%;
        width: 3px;
        height: 0;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        transform: translateY(-50%);
        transition: height 0.3s ease;
        border-radius: 2px;
    }

    .nav-link:hover {
        background: linear-gradient(90deg, rgba(14, 165, 164, 0.18), transparent);
        transform: translateX(8px);
        color: #f1f5f9 !important;
    }

    .nav-link:hover::before {
        height: 24px;
    }

    .nav-link.active {
        background: linear-gradient(135deg, rgba(14, 165, 164, 0.28), rgba(6, 182, 212, 0.12));
        color: #0ea5a4 !important;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(14, 165, 164, 0.18);
    }

    .nav-link.active::before {
        height: 30px;
    }

    /* ========================================
       UTILITY CLASSES
       ======================================== */

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    /* ========================================
       RESPONSIVE ADJUSTMENTS
       ======================================== */

    @media (max-width: 768px) {
        .brand-logo {
            font-size: 1.2rem;
            letter-spacing: 1px;
        }

        .logo-cashier {
            width: 48px;
            height: 48px;
            font-size: 1.1rem;
        }

        .nav-link {
            padding: 10px 14px;
            margin: 4px 0;
        }

        .nav-link:hover {
            transform: translateX(6px);
        }
    }
</style>