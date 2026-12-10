/**
 * Brevo-style Spotlight Product Tour
 *
 * Features:
 * - True dimmed page spotlight cutout (target element glows bright white while the rest of the screen dims)
 * - Clean white speech-bubble popover with directional arrow caret pointing directly at the highlighted element
 * - Minimal pill buttons: outlined "End tour" + solid dark "Continue" + top-right "×" close
 * - Triggered anytime via [data-start-tour] button ("Take a tour") or ?tour=1
 */
(function initProductTour() {
    const path = window.location.pathname;

    function getStepsForPage() {
        if (path === '/') {
            return [
                {
                    selector: '[data-tour="events-grid"]',
                    title: 'Browse upcoming Cebu events',
                    body: 'Only Published events appear here with live remaining seats in Cebu local time (UTC+8). Past events are clearly marked "Ended" below.',
                    placement: 'top',
                },
                {
                    selector: '[data-tour="nav-lookup"]',
                    title: 'Find your QR ticket anytime',
                    body: 'Attendees can recover their pass using their ticket code + email or mobile number. Mismatches return "Ticket not found" without leaking details.',
                    placement: 'bottom',
                },
                {
                    selector: '[data-tour="nav-staff"]',
                    title: 'Protected Staff Console',
                    body: 'Sign in as Organizer (organizer / Organizer123!) or Door Staff (doorstaff / DoorStaff123!) to access check-in, camera QR scanning, and analytics.',
                    placement: 'bottom',
                },
            ];
        }

        if (path.startsWith('/events/')) {
            return [
                {
                    selector: '[data-tour="registration-card"]',
                    title: 'Server-enforced registration & waitlist',
                    body: 'Validates Philippine mobile (09XXXXXXXXX), prevents duplicate emails, and uses a locked database transaction so two people never grab the last seat.',
                    placement: 'left',
                },
            ];
        }

        if (path === '/tickets/lookup') {
            return [
                {
                    selector: '[data-tour="lookup-card"]',
                    title: 'Secure, rate-limited ticket lookup',
                    body: 'Requires both ticket code and registered email or mobile number, protected by a 20/min rate limiter.',
                    placement: 'right',
                },
            ];
        }

        if (path.startsWith('/tickets/')) {
            return [
                {
                    selector: '[data-tour="ticket-qr"], #ticket-code-value',
                    title: 'HMAC-signed QR Event Pass',
                    body: 'Each ticket code is cryptographically random and HMAC-signed so guessed codes like CDM-000001 never work. Scan with any phone QR reader to verify.',
                    placement: 'right',
                },
            ];
        }

        if (path === '/staff/login') {
            return [
                {
                    selector: '[data-tour="staff-login-card"]',
                    title: 'Role-based staff authentication',
                    body: 'Passwords are hashed with bcrypt. Organizers get full event & staff management; Door Staff is restricted server-side to check-in and attendee lookup.',
                    placement: 'right',
                },
            ];
        }

        // Staff Console (Sidebar-anchored Brevo-style tour!)
        if (path.startsWith('/staff/')) {
            const steps = [
                {
                    selector: '[data-tour="sidebar-dashboard"]',
                    title: 'Monitor live event metrics',
                    body: 'Dashboard displays capacity, confirmed, waitlisted, cancelled, checked-in, and post-start no-shows—plus one-click Excel CSV export.',
                    placement: 'right',
                },
                {
                    selector: '[data-tour="sidebar-checkin"]',
                    title: 'Fast door QR check-in',
                    body: 'Use the live camera QR scanner (with 2-second auto-reset) or manual/USB input. Results clearly show Green, Yellow, or Red with text and icons.',
                    placement: 'right',
                },
                {
                    selector: '[data-tour="sidebar-attendees"]',
                    title: 'Manage attendees & waitlists',
                    body: 'Search by name or ticket code, promote #1 on the waitlist when a seat opens, cancel unused tickets, or undo mistaken check-ins.',
                    placement: 'right',
                },
            ];

            if (document.querySelector('[data-tour="sidebar-events"]')) {
                steps.push({
                    selector: '[data-tour="sidebar-events"]',
                    title: 'Control event lifecycle',
                    body: 'Create Draft, Published, or Closed events. Server rules block end times before start times and prevent lowering capacity below registered counts.',
                    placement: 'right',
                });
            }

            if (document.querySelector('[data-tour="sidebar-staff"]')) {
                steps.push({
                    selector: '[data-tour="sidebar-staff"]',
                    title: 'Manage Organizer & Door Staff accounts',
                    body: 'Create new staff accounts with bcrypt-hashed passwords. Organizers get full management access while Door Staff accounts are restricted to door check-in.',
                    placement: 'right',
                });
            }

            if (document.querySelector('[data-tour="sidebar-audit"]')) {
                steps.push({
                    selector: '[data-tour="sidebar-audit"]',
                    title: 'Permanent Audit Log',
                    body: 'Every event change, cancellation, waitlist promotion, check-in, and undo is permanently logged with who did it and when.',
                    placement: 'right',
                });
            }

            return steps;
        }

        return [];
    }

    let overlay = null;
    let spotlight = null;
    let popover = null;
    let steps = [];
    let currentIndex = 0;

    function cleanup() {
        if (overlay) overlay.remove();
        if (spotlight) spotlight.remove();
        if (popover) popover.remove();
        overlay = null;
        spotlight = null;
        popover = null;
        window.removeEventListener('resize', positionCurrent);
        window.removeEventListener('scroll', positionCurrent, true);
        sessionStorage.removeItem('cebu_product_tour');
    }

    function findVisibleTarget(selector) {
        const nodes = document.querySelectorAll(selector);
        for (const el of nodes) {
            const rect = el.getBoundingClientRect();
            const style = window.getComputedStyle(el);
            if (rect.width > 0 && rect.height > 0 && style.visibility !== 'hidden' && style.display !== 'none') {
                return el;
            }
        }
        return null;
    }

    function positionCurrent() {
        if (!spotlight || !popover) return;
        const step = steps[currentIndex];
        const target = step ? findVisibleTarget(step.selector) : null;

        if (!target) {
            spotlight.style.display = 'none';
            popover.style.top = '50%';
            popover.style.left = '50%';
            popover.style.transform = 'translate(-50%, -50%)';
            return;
        }

        const rect = target.getBoundingClientRect();
        const pad = 6;
        spotlight.style.display = 'block';
        spotlight.style.top = `${rect.top - pad}px`;
        spotlight.style.left = `${rect.left - pad}px`;
        spotlight.style.width = `${rect.width + pad * 2}px`;
        spotlight.style.height = `${rect.height + pad * 2}px`;

        const popWidth = Math.min(340, window.innerWidth - 32);
        popover.style.width = `${popWidth}px`;
        popover.style.transform = 'none';

        const popRect = popover.getBoundingClientRect();
        const caret = popover.querySelector('#tour-caret');
        const gap = 16;

        let placement = step.placement || 'right';
        // Fallback cleanly on narrow mobile viewports
        if (window.innerWidth < 768 && (placement === 'right' || placement === 'left')) {
            placement = rect.bottom + popRect.height + gap < window.innerHeight ? 'bottom' : 'top';
        }

        let top = 20;
        let left = 16;
        caret.style.display = 'block';

        if (placement === 'right' && rect.right + popWidth + gap + 16 < window.innerWidth) {
            left = rect.right + gap;
            top = Math.max(16, Math.min(window.innerHeight - popRect.height - 16, rect.top + rect.height / 2 - popRect.height / 2));
            caret.style.cssText = `position:absolute;left:-7px;top:${Math.max(20, Math.min(popRect.height - 28, rect.top + rect.height / 2 - top - 7))}px;width:14px;height:14px;background:#fff;transform:rotate(45deg);border-left:1px solid #E4E2F2;border-bottom:1px solid #E4E2F2;`;
        } else if (placement === 'left' && rect.left - popWidth - gap > 16) {
            left = rect.left - popWidth - gap;
            top = Math.max(16, Math.min(window.innerHeight - popRect.height - 16, rect.top + rect.height / 2 - popRect.height / 2));
            caret.style.cssText = `position:absolute;right:-7px;top:${Math.max(20, Math.min(popRect.height - 28, rect.top + rect.height / 2 - top - 7))}px;width:14px;height:14px;background:#fff;transform:rotate(45deg);border-right:1px solid #E4E2F2;border-top:1px solid #E4E2F2;`;
        } else if (rect.bottom + popRect.height + gap + 16 < window.innerHeight) {
            top = rect.bottom + gap;
            left = Math.max(16, Math.min(window.innerWidth - popWidth - 16, rect.left + rect.width / 2 - popWidth / 2));
            caret.style.cssText = `position:absolute;top:-7px;left:${Math.max(24, Math.min(popWidth - 32, rect.left + rect.width / 2 - left - 7))}px;width:14px;height:14px;background:#fff;transform:rotate(45deg);border-left:1px solid #E4E2F2;border-top:1px solid #E4E2F2;`;
        } else {
            top = Math.max(16, rect.top - popRect.height - gap);
            left = Math.max(16, Math.min(window.innerWidth - popWidth - 16, rect.left + rect.width / 2 - popWidth / 2));
            caret.style.cssText = `position:absolute;bottom:-7px;left:${Math.max(24, Math.min(popWidth - 32, rect.left + rect.width / 2 - left - 7))}px;width:14px;height:14px;background:#fff;transform:rotate(45deg);border-right:1px solid #E4E2F2;border-bottom:1px solid #E4E2F2;`;
        }

        popover.style.top = `${top}px`;
        popover.style.left = `${left}px`;
    }

    function renderStep() {
        const step = steps[currentIndex];
        if (!step) {
            cleanup();
            return;
        }

        const target = findVisibleTarget(step.selector);
        if (target) {
            const r = target.getBoundingClientRect();
            const inView = r.top >= 16 && r.bottom <= window.innerHeight - 16;
            if (!inView) {
                target.scrollIntoView({ behavior: 'instant', block: 'center' });
            }
        }

        popover.querySelector('#tour-title').textContent = step.title;
        popover.querySelector('#tour-body').textContent = step.body;
        popover.querySelector('#tour-progress').textContent = `${currentIndex + 1} / ${steps.length}`;
        popover.querySelector('#tour-next-btn').textContent = currentIndex === steps.length - 1 ? 'Done' : 'Continue';

        // Measure & position synchronously BEFORE revealing so there is ZERO full-width flash!
        positionCurrent();
        requestAnimationFrame(() => {
            if (popover) {
                popover.style.visibility = 'visible';
                popover.style.opacity = '1';
            }
        });
    }

    function startTour() {
        cleanup();
        steps = getStepsForPage().filter((s) => findVisibleTarget(s.selector) !== null);
        if (!steps.length) return;

        currentIndex = 0;

        // Click-catcher invisible layer so background clicks don't accidentally navigate
        overlay = document.createElement('div');
        overlay.style.cssText = 'position:fixed;inset:0;z-index:99990;background:transparent;';
        overlay.addEventListener('click', cleanup);

        // True dimmed spotlight cutout (Brevo style)
        spotlight = document.createElement('div');
        spotlight.style.cssText = 'position:fixed;z-index:99991;border-radius:14px;box-shadow:0 0 0 9999px rgba(17,19,48,0.52), 0 0 0 2px rgba(255,255,255,0.95);pointer-events:none;transition:all 0.25s cubic-bezier(0.22,1,0.36,1);';

        // Crisp white speech-bubble popover (starts hidden with fixed width to prevent any flash)
        popover = document.createElement('div');
        popover.style.cssText = 'position:fixed;z-index:99995;width:340px;max-width:calc(100vw - 32px);opacity:0;visibility:hidden;background:#ffffff;color:#111330;border:1px solid #E4E2F2;border-radius:18px;padding:20px 22px;box-shadow:0 24px 48px rgba(8,12,84,0.22);font-family:system-ui,-apple-system,sans-serif;transition:opacity 0.18s ease,top 0.25s ease,left 0.25s ease;';
        popover.innerHTML = `
            <div id="tour-caret"></div>
            <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;">
                <h3 id="tour-title" style="margin:0;font-size:16px;font-weight:800;color:#111330;line-height:1.3;"></h3>
                <button id="tour-close-x" type="button" aria-label="Close tour"
                        style="background:transparent;border:none;color:#64678A;font-size:18px;line-height:1;padding:2px 4px;cursor:pointer;">×</button>
            </div>
            <p id="tour-body" style="margin:8px 0 0;font-size:13.5px;line-height:1.55;color:#4B4E6D;"></p>
            <div style="margin-top:18px;display:flex;align-items:center;justify-content:space-between;gap:10px;">
                <button id="tour-end-btn" type="button"
                        style="background:#ffffff;color:#111330;border:1.5px solid #111330;border-radius:9999px;padding:8px 18px;font-size:13px;font-weight:700;cursor:pointer;">
                    End tour
                </button>
                <div style="display:flex;align-items:center;gap:10px;">
                    <span id="tour-progress" style="font-size:11px;font-weight:700;color:#8C8FAE;"></span>
                    <button id="tour-next-btn" type="button"
                            style="background:#111330;color:#ffffff;border:none;border-radius:9999px;padding:9px 20px;font-size:13px;font-weight:700;cursor:pointer;">
                        Continue
                    </button>
                </div>
            </div>
        `;

        document.body.appendChild(overlay);
        document.body.appendChild(spotlight);
        document.body.appendChild(popover);

        popover.querySelector('#tour-close-x').addEventListener('click', cleanup);
        popover.querySelector('#tour-end-btn').addEventListener('click', cleanup);
        popover.querySelector('#tour-next-btn').addEventListener('click', () => {
            if (currentIndex >= steps.length - 1) {
                cleanup();
            } else {
                currentIndex++;
                renderStep();
            }
        });

        window.addEventListener('resize', positionCurrent);
        window.addEventListener('scroll', positionCurrent, true);

        renderStep();
    }

    document.querySelectorAll('[data-start-tour]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            startTour();
        });
    });

    const params = new URLSearchParams(window.location.search);
    if (params.get('tour') === '1') {
        setTimeout(startTour, 250);
    }
})();
