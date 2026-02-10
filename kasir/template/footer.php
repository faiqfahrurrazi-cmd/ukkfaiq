<!-- Premium Footer -->
<footer class="premium-footer">
    <div class="footer-content">
        <div class="footer-section">
            <div class="footer-brand">
                <div class="footer-logo">
                    <i class="fas fa-cash-register"></i>
                </div>
                <div class="footer-text">
                    <h5>KASIR FAIQ</h5>
                    <p>Sistem Manajemen Penjualan Modern</p>
                </div>
            </div>
        </div>
        
        <div class="footer-section">
            <h6>Informasi</h6>
            <ul class="footer-links">
                <li><a href="#"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="#"><i class="fas fa-cog"></i> Pengaturan</a></li>
                <li><a href="#"><i class="fas fa-question-circle"></i> Bantuan</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h6>Fitur</h6>
            <ul class="footer-links">
                <li><a href="#"><i class="fas fa-shopping-cart"></i> Penjualan</a></li>
                <li><a href="#"><i class="fas fa-box"></i> Produk</a></li>
                <li><a href="#"><i class="fas fa-users"></i> Pelanggan</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h6>Koneksi</h6>
            <div class="social-links">
                <a href="#" class="social-icon" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" class="social-icon" title="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" class="social-icon" title="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" class="social-icon" title="WhatsApp"><i class="fab fa-whatsapp"></i></a>
            </div>
        </div>
    </div>
    
    <div class="footer-divider"></div>
    
    <div class="footer-bottom">
        <div class="footer-copyright">
            <p>&copy; 2024-2026 <strong>faiq</strong>. Semua Hak Dilindungi. Built with <i class="fas fa-heart" style="color: #ef4444;"></i></p>
        </div>
        <div class="footer-meta">
            <a href="#" class="footer-link">Kebijakan Privasi</a>
            <span class="divider">•</span>
            <a href="#" class="footer-link">Syarat Layanan</a>
            <span class="divider">•</span>
            <span class="footer-version">v2.0.0</span>
        </div>
    </div>
</footer>

<style>
    /* ========================================
       PREMIUM FOOTER STYLING
       ======================================== */

    .premium-footer {
        background: linear-gradient(135deg, var(--bg-darker) 0%, var(--bg-dark) 50%, var(--primary-dark) 100%);
        border-top: 1px solid rgba(0, 163, 214, 0.12);
        color: #cbd5e1;
        padding: 3rem 2rem 1.5rem;
        margin-top: 4rem;
        position: relative;
        overflow: hidden;
    }

    .premium-footer::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 1px;
        background: linear-gradient(90deg, 
            transparent, 
            rgba(0, 163, 214, 0.28), 
            transparent);
        pointer-events: none;
    }

    .footer-content {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 3rem;
        max-width: 1200px;
        margin: 0 auto 2rem;
    }

    .footer-section {
        animation: slideInUp 0.6s ease;
    }

    .footer-brand {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .footer-logo {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        box-shadow: 0 8px 24px rgba(0, 163, 214, 0.28);
        transition: all 0.3s ease;
    }

    .footer-logo:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 32px rgba(99, 102, 241, 0.4);
    }

    .footer-text h5 {
        font-weight: 800;
        font-size: 1.1rem;
        margin: 0;
        background: linear-gradient(135deg, var(--secondary), var(--primary));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .footer-text p {
        margin: 0.25rem 0 0;
        font-size: 0.85rem;
        color: #94a3b8;
    }

    .footer-section h6 {
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 0.85rem;
        color: #f1f5f9;
        margin-bottom: 1.25rem;
        position: relative;
        padding-bottom: 0.75rem;
    }

    .footer-section h6::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 30px;
        height: 2px;
        background: linear-gradient(90deg, var(--primary), var(--primary-dark));
        border-radius: 2px;
    }

    .footer-links {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .footer-links li {
        margin-bottom: 0.75rem;
    }

    .footer-links a {
        color: #cbd5e1;
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        padding: 0.5rem;
        border-radius: 6px;
    }

    .footer-links a i {
        color: var(--primary);
        transition: all 0.3s ease;
    }

    .footer-links a:hover {
        color: #f1f5f9;
        padding-left: 1rem;
        background: rgba(0, 163, 214, 0.06);
    }

    .footer-links a:hover i {
        color: var(--secondary);
    }

    .social-links {
        display: flex;
        gap: 0.75rem;
    }

    .social-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, rgba(0, 163, 214, 0.08), rgba(0, 163, 214, 0.03));
        border: 1px solid rgba(0, 163, 214, 0.12);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .social-icon:hover {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        border-color: var(--primary);
        color: white;
        transform: translateY(-4px);
        box-shadow: 0 8px 24px rgba(0, 163, 214, 0.2);
    }

    .footer-divider {
        height: 1px;
        background: linear-gradient(90deg, 
            transparent, 
            rgba(0, 163, 214, 0.12), 
            transparent);
        margin: 2rem 0;
    }

    .footer-bottom {
        max-width: 1200px;
        margin: 0 auto;
        display: flex;
        flex-direction: column;
        gap: 1rem;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .footer-copyright {
        font-size: 0.85rem;
        color: #94a3b8;
    }

    .footer-copyright p {
        margin: 0;
    }

    .footer-copyright strong {
        color: #f1f5f9;
    }

    .footer-meta {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8rem;
        color: #64748b;
        flex-wrap: wrap;
        justify-content: center;
    }

    .footer-link {
        color: var(--primary);
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .footer-link:hover {
        color: var(--secondary);
        text-decoration: underline;
    }

    .divider {
        color: #475569;
    }

    .footer-version {
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        font-weight: 600;
    }

    /* ========================================
       RESPONSIVE FOOTER
       ======================================== */

    @media (max-width: 768px) {
        .premium-footer {
            padding: 2rem 1.5rem 1rem;
            margin-top: 2rem;
        }

        .footer-content {
            grid-template-columns: 1fr;
            gap: 2rem;
        }

        .footer-bottom {
            gap: 0.75rem;
        }

        .footer-meta {
            font-size: 0.75rem;
            gap: 0.25rem;
        }

        .footer-section h6 {
            margin-bottom: 1rem;
        }
    }

    /* ========================================
       KEYFRAME ANIMATIONS
       ======================================== */

    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
