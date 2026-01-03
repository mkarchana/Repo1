
<div class="legal-top-bar">
    <div class="legal-top-bar-container">
        <div class="legal-top-bar-left">
            CALL US : +91 9481584529
        </div>
        <div class="legal-top-bar-center">
            <a href="#" class="legal-social-icon" aria-label="Facebook">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                </svg>
            </a>
            <a href="#" class="legal-social-icon" aria-label="Twitter">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path
                        d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z">
                    </path>
                </svg>
            </a>
            <a href="#" class="legal-social-icon" aria-label="Instagram">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                </svg>
            </a>
            <a href="#" class="legal-social-icon" aria-label="Google Plus">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"></circle>
                    <path d="M8 14s1.5 2 4 2 4-2 4-2M9 9h.01M15 9h.01"></path>
                </svg>
            </a>
        </div>
        <div class="legal-top-bar-right">
            MAIL US : info@example.com
        </div>
    </div>
</div>


<nav class="legal-navbar">
    <div class="legal-navbar-container">
        <a href="<?php echo e(route('home')); ?>" class="legal-navbar-logo">
            <img src="<?php echo e(asset('images/logo1.png')); ?>" alt="Logo" class="legal-navbar-logo-img"
                onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
            <span class="legal-navbar-logo-text">Mr. Ramanagowda</span>
        </a>

        <button class="legal-navbar-toggle" aria-label="Toggle menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <ul class="legal-navbar-menu">
            <li class="legal-navbar-item">
                <a href="<?php echo e(route('home')); ?>"
                    class="legal-navbar-link <?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">
                    HOME
                </a>
            </li>
            <li class="legal-navbar-item">
                <a href="<?php echo e(route('about')); ?>"
                    class="legal-navbar-link <?php echo e(request()->routeIs('about') ? 'active' : ''); ?>">
                    ABOUT
                </a>
            </li>
            <li class="legal-navbar-item">
                <a href="<?php echo e(route('tax-calculator')); ?>"
                    class="legal-navbar-link <?php echo e(request()->routeIs('tax-calculator') ? 'active' : ''); ?>">
                    TAX CALCULATOR
                </a>
            </li>
            <li class="legal-navbar-item">
                <a href="<?php echo e(route('services')); ?>"
                    class="legal-navbar-link <?php echo e(request()->routeIs('services') ? 'active' : ''); ?>">
                    SERVICES
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </a>
                <div class="legal-navbar-dropdown">
                    <a href="<?php echo e(route('services')); ?>#audit-assurance" class="legal-navbar-dropdown-item">
                        Audit and Assurance
                    </a>
                    <a href="<?php echo e(route('services')); ?>#taxation" class="legal-navbar-dropdown-item">
                        Taxation (Direct and Indirect)
                    </a>
                    <a href="<?php echo e(route('services')); ?>#forensic-audit" class="legal-navbar-dropdown-item">
                        Forensic Audit
                    </a>
                </div>
            </li>
            <li class="legal-navbar-item">
                <a href="<?php echo e(route('contact')); ?>"
                    class="legal-navbar-link <?php echo e(request()->routeIs('contact') ? 'active' : ''); ?>">
                    CONTACT
                </a>
            </li>
        </ul>
    </div>
</nav>


<div class="legal-notification-ticker">
    <div class="legal-ticker-wrapper">
        <div class="legal-ticker-content">
            <span>📢 Tax filing deadline extended to March 31st, 2026</span>
            <span>•</span>
            <span>🎯 Free consultation available for new clients this month</span>
            <span>•</span>
            <span>📅 GST compliance workshop scheduled for January 15th</span>
            <span>•</span>
            <span>⏰ New office hours: Mon-Sat 9:00 AM - 6:00 PM</span>
            <span>•</span>
            <span>⚠️ Important changes in Income Tax regulations - Contact us for details</span>
            <span>•</span>
            
            <span>📢 Tax filing deadline extended to March 31st, 2026</span>
            <span>•</span>
            <span>🎯 Free consultation available for new clients this month</span>
            <span>•</span>
            <span>📅 GST compliance workshop scheduled for January 15th</span>
            <span>•</span>
            <span>⏰ New office hours: Mon-Sat 9:00 AM - 6:00 PM</span>
            <span>•</span>
            <span>⚠️ Important changes in Income Tax regulations - Contact us for details</span>
            <span>•</span>
        </div>
    </div>
</div><?php /**PATH C:\Users\admin\Desktop\lawyer\resources\views/partials/navbar.blade.php ENDPATH**/ ?>