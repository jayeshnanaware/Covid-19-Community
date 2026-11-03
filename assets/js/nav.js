/**
 * Shared Header & Footer Navigation Component
 * COVID-19 Information Portal - Frontend JS
 * Injects responsive top bar, navbar, and footer into every HTML page.
 */

async function initNav() {
    let user = null;
    try {
        user = await apiGetSession();
    } catch (e) {
        user = null;
    }
    renderHeader(user);
    renderFooter();
    return user;
}

function renderHeader(user) {
    const placeholder = document.getElementById('header-placeholder') || document.getElementById('nav-placeholder');
    if (!placeholder) return;

    // Detect current page filename
    const path = window.location.pathname.split('/').pop();
    const page = path.replace('.html', '').replace('.php', '') || 'index';

    const links = [
        { href: 'index.html',       label: 'Home',         id: 'index'       },
        { href: 'information.html', label: 'COVID-19 Info', id: 'information' },
        { href: 'about.html',       label: 'About Us',     id: 'about'       },
        { href: 'contact.html',     label: 'Contact Us',   id: 'contact'     },
        { href: 'comments.html',    label: 'Community',    id: 'comments'    }
    ];

    const authSection = user
        ? `
            <a href="dashboard.html" class="nav-link${page === 'dashboard' ? ' active' : ''}">Dashboard</a>
            <div class="nav-user" style="display: flex; align-items: center; gap: 0.45rem; padding: 0.35rem 0.65rem; background: var(--primary-light); border-radius: var(--radius-full); font-size: 0.85rem; font-weight: 600; color: var(--primary-hover);">
                <span class="nav-user-avatar" style="width: 26px; height: 26px; border-radius: 50%; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.75rem;">
                    ${(user.name || 'U').charAt(0).toUpperCase()}
                </span>
                <span>${(user.name || 'User').split(' ')[0]}</span>
            </div>
            <button id="navLogoutBtn" class="nav-btn nav-btn-outline" style="padding: 0.4rem 0.85rem; font-size: 0.85rem; background: transparent; cursor: pointer;">Logout</button>
        `
        : `
            <a href="login.html" class="nav-btn nav-btn-outline" style="padding: 0.45rem 1rem;">Sign In</a>
            <a href="register.html" class="nav-btn nav-btn-primary" style="padding: 0.45rem 1.15rem;">Register</a>
        `;

    placeholder.innerHTML = `
        <!-- Top Emergency Hotline Banner -->
        <aside style="background: #0f172a; color: #cbd5e1; font-size: 0.82rem; padding: 0.5rem 0; border-bottom: 1px solid #1e293b;" aria-label="Emergency Contact Bar">
            <div class="container" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 0.5rem;">
                <div>
                    <span>🚨 <strong>National Emergency COVID Helpline:</strong> <a href="tel:1075" style="color: #38bdf8; text-decoration: underline;">1075</a> (Toll-Free) | <strong>MoHFW:</strong> +91-11-23978046</span>
                </div>
                <div>
                    <span>24x7 Citizen Health Support &bull; <strong>Official Public Health Portal</strong></span>
                </div>
            </div>
        </aside>

        <!-- Main Navigation Bar -->
        <header class="navbar" role="banner" style="position: sticky; top: 0; z-index: 999; background: #ffffff; box-shadow: var(--shadow-sm); border-bottom: 1px solid var(--border-color);">
            <div class="container nav-container" style="display: flex; justify-content: space-between; align-items: center; padding: 0.85rem 1.5rem;">
                <a href="index.html" class="brand" aria-label="COVID-19 Information Portal Home" style="display: flex; align-items: center; gap: 0.75rem; text-decoration: none; color: inherit;">
                    <div class="brand-icon" style="background: linear-gradient(135deg, var(--primary), var(--teal)); color: white; width: 40px; height: 40px; border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; font-size: 1.3rem;">🛡️</div>
                    <div>
                        <span style="font-weight: 800; font-size: 1.15rem; color: #0f172a; display: block; line-height: 1.2;">COVID-19 Portal</span>
                        <span class="brand-badge" style="font-size: 0.7rem; font-weight: 700; color: var(--primary); text-transform: uppercase; letter-spacing: 0.05em;">Public Health Portal</span>
                    </div>
                </a>

                <!-- Mobile Hamburger Toggle -->
                <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="navMenu">
                    &#9776;
                </button>

                <!-- Navigation Links -->
                <nav class="nav-menu" id="navMenu" role="navigation" style="display: flex; align-items: center; gap: 0.85rem;">
                    ${links.map(l => `
                        <a href="${l.href}" class="nav-link${page === l.id ? ' active' : ''}">${l.label}</a>
                    `).join('')}
                    ${authSection}
                </nav>
            </div>
        </header>

        <!-- Flash Alert Container -->
        <div class="container alert-container" id="alert-container" style="margin-top: 1rem;"></div>
    `;

    // Mobile Hamburger toggle
    const toggle = document.getElementById('navToggle');
    const menu   = document.getElementById('navMenu');
    if (toggle && menu) {
        toggle.addEventListener('click', () => {
            const open = menu.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    // Logout handler
    const logoutBtn = document.getElementById('navLogoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', async () => {
            logoutBtn.disabled = true;
            logoutBtn.textContent = 'Logging out…';
            await apiLogout();
            sessionStorage.setItem('flash_info', 'You have been safely signed out. Have a healthy day!');
            window.location.href = 'login.html';
        });
    }

    // Display any pending flash messages from sessionStorage
    const flashSuccess = sessionStorage.getItem('flash_success');
    if (flashSuccess) {
        showAlert(flashSuccess, 'success');
        sessionStorage.removeItem('flash_success');
    }
    const flashInfo = sessionStorage.getItem('flash_info');
    if (flashInfo) {
        showAlert(flashInfo, 'info');
        sessionStorage.removeItem('flash_info');
    }
    const flashDanger = sessionStorage.getItem('flash_danger');
    if (flashDanger) {
        showAlert(flashDanger, 'danger');
        sessionStorage.removeItem('flash_danger');
    }
}

function renderFooter() {
    const placeholder = document.getElementById('footer-placeholder');
    if (!placeholder) return;

    placeholder.innerHTML = `
        <footer class="site-footer" role="contentinfo" style="background: #0f172a; color: #94a3b8; padding: 3.5rem 0 1.5rem; border-top: 1px solid #1e293b; margin-top: 3rem;">
            <div class="container">
                <div class="footer-grid">
                    <!-- Column 1: About Portal -->
                    <div>
                        <div style="display: flex; align-items: center; gap: 0.6rem; margin-bottom: 1rem;">
                            <div class="brand-icon" style="width: 36px; height: 36px; font-size: 1.15rem; background: linear-gradient(135deg, var(--primary), var(--teal)); border-radius: var(--radius-md); display: flex; align-items: center; justify-content: center; color: white;">🛡️</div>
                            <h3 style="color: #fff; font-size: 1.15rem; margin-bottom: 0;">COVID-19 Information Portal</h3>
                        </div>
                        <p style="font-size: 0.88rem; color: #94a3b8; line-height: 1.6; margin-bottom: 1.25rem;">
                            An authoritative public health information platform delivering verified clinical guidelines, preventive protocols, and citizen health services in coordination with national health advisories.
                        </p>
                        <div class="footer-hotline" style="background: #1e293b; border-radius: var(--radius-md); padding: 0.85rem 1rem; border-left: 4px solid var(--primary);">
                            <span style="display: block; font-size: 0.75rem; text-transform: uppercase; color: #38bdf8; font-weight: 700; margin-bottom: 0.25rem;">24x7 Emergency COVID Helpline</span>
                            <strong style="color: #fff; font-size: 1.15rem;">📞 1075 (Toll-Free)</strong>
                        </div>
                    </div>

                    <!-- Column 2: Quick Links -->
                    <div>
                        <h4 class="footer-title" style="color: #fff; font-size: 1rem; margin-bottom: 1rem;">Quick Links</h4>
                        <ul class="footer-links" style="list-style: none; padding: 0; line-height: 2;">
                            <li><a href="index.html" style="color: #94a3b8;">Home Overview</a></li>
                            <li><a href="information.html" style="color: #94a3b8;">COVID-19 Health Guide</a></li>
                            <li><a href="about.html" style="color: #94a3b8;">About Us</a></li>
                            <li><a href="contact.html" style="color: #94a3b8;">Contact Support & Helplines</a></li>
                            <li><a href="comments.html" style="color: #94a3b8;">Community Forum</a></li>
                        </ul>
                    </div>

                    <!-- Column 3: Official Health Resources -->
                    <div>
                        <h4 class="footer-title" style="color: #fff; font-size: 1rem; margin-bottom: 1rem;">Official Resources</h4>
                        <ul class="footer-links" style="list-style: none; padding: 0; line-height: 2;">
                            <li><a href="https://www.mohfw.gov.in" target="_blank" rel="noopener noreferrer" style="color: #94a3b8;">MoHFW Government of India &nearr;</a></li>
                            <li><a href="https://www.who.int/emergencies/diseases/novel-coronavirus-2019" target="_blank" rel="noopener noreferrer" style="color: #94a3b8;">WHO Global Coronavirus Portal &nearr;</a></li>
                            <li><a href="https://www.icmr.gov.in" target="_blank" rel="noopener noreferrer" style="color: #94a3b8;">ICMR Testing Methodologies &nearr;</a></li>
                            <li><a href="https://www.cowin.gov.in" target="_blank" rel="noopener noreferrer" style="color: #94a3b8;">Co-WIN Vaccine Portal &nearr;</a></li>
                        </ul>
                    </div>

                    <!-- Column 4: Emergency Contacts & Helplines -->
                    <div>
                        <h4 class="footer-title" style="color: #fff; font-size: 1rem; margin-bottom: 1rem;">Emergency Contacts</h4>
                        <ul class="footer-links" style="list-style: none; padding: 0; line-height: 2;">
                            <li>📞 National COVID Line: <strong style="color: #38bdf8;">1075</strong></li>
                            <li>📞 ICMR Support: <strong style="color: #cbd5e1;">+91-11-23978046</strong></li>
                            <li>📞 Childline Helpline: <strong style="color: #cbd5e1;">1098</strong></li>
                            <li>📞 Mental Health (KIRAN): <strong style="color: #cbd5e1;">1800-599-0019</strong></li>
                            <li>🚑 Ambulance Emergency: <strong style="color: #38bdf8;">108 / 112</strong></li>
                        </ul>
                    </div>
                </div>

                <!-- Footer Bottom -->
                <div class="footer-bottom" style="margin-top: 2.5rem; padding-top: 1.5rem; border-top: 1px solid #1e293b; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; font-size: 0.82rem; color: #64748b;">
                    <div>
                        &copy; 2026 COVID-19 Information Portal. All rights reserved.
                    </div>
                    <div style="display: flex; gap: 1rem; align-items: center;">
                        <span>Official Public Health Information &bull; Ministry of Health & Family Welfare Guidelines</span>
                    </div>
                </div>
            </div>
        </footer>
    `;
}
