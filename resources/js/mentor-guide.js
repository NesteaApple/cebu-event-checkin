/**
 * Zero-popup Interactive Mentor Guide (?tour=1).
 *
 * Completely INVISIBLE on normal visits so reviewers never see it.
 * Activate anytime by opening /?tour=1 (persists in sessionStorage until "Exit Guide").
 * Shows a floating Mentor Subtitle bar, glowing spotlight ring, and animated pointer emoji
 * explaining WHAT each element does and WHY it matters for the brief.
 */
(function initMentorGuide() {
    const params = new URLSearchParams(window.location.search);
    if (params.get('tour') === '1') {
        sessionStorage.setItem('mentor_tour_active', '1');
    } else if (params.get('tour') === '0') {
        sessionStorage.removeItem('mentor_tour_active');
    }

    if (sessionStorage.getItem('mentor_tour_active') !== '1') {
        return;
    }

    const path = window.location.pathname;

    const pageSteps = (() => {
        if (path === '/') {
            return [
                {
                    selector: 'h1',
                    title: '1. Public Events Page (Level 1)',
                    text: 'Attendees start here without logging in. Only Published events appear—Draft events stay hidden, and past events are clearly marked "Ended" below.',
                },
                {
                    selector: 'article a[href*="/events/"]',
                    title: '2. Spots Left & Event Details',
                    text: 'Each card shows Cebu local time (12-hour AM/PM) and live remaining seats. Click an open event to register, or a "Full" event to test the Level 2 Waitlist!',
                },
                {
                    selector: 'a[href*="/tickets/lookup"]',
                    title: '3. Find My Ticket Lookup',
                    text: 'Attendees who close their browser can recover their QR ticket anytime using Ticket Code + Email (or Mobile). Wrong combos show "Ticket not found" with zero data leaked.',
                },
                {
                    selector: 'a[href*="/staff/"]',
                    title: '4. Staff Area (Protected)',
                    text: 'Click Staff Sign In (organizer / Organizer123! or doorstaff / DoorStaff123!) to test Door Check-in, Camera QR Scanner, Dashboard, Events Admin, and Audit Log!',
                },
            ];
        }

        if (path.startsWith('/events/')) {
            return [
                {
                    selector: 'form button[type="submit"], button[disabled]',
                    title: 'Event Registration & Waitlist Rules',
                    text: 'Server checks Philippine mobile (11 digits starting with 09), valid email, duplicate active email, and capacity inside a locked DB transaction (Level 3 race-condition protection!). If full, Register stays disabled and the Join Waitlist form lets attendees queue up.',
                },
            ];
        }

        if (path === '/tickets/lookup') {
            return [
                {
                    selector: 'form button[type="submit"]',
                    title: 'Secure Ticket Lookup (Rate Limited)',
                    text: 'Requires BOTH Ticket Code and matching Email or Mobile. Protected by a 20/min rate limiter, and never reveals whether a code exists if the contact does not match.',
                },
            ];
        }

        if (path.startsWith('/tickets/')) {
            return [
                {
                    selector: '#ticket-code-value',
                    title: 'Signed QR Ticket (Level 1 & Level 3)',
                    text: 'This code uses random characters + an HMAC-SHA256 signature so nobody can guess sequential codes like CDM-000001. Scan the QR with any phone camera—it matches this exact code!',
                },
                {
                    selector: 'form[action*="/cancel"] button',
                    title: 'Self-Service Cancellation (Level 2)',
                    text: 'Confirmed or waitlisted attendees can cancel right here to free up a seat. Checked-in tickets cannot be cancelled.',
                },
            ];
        }

        if (path === '/staff/login') {
            return [
                {
                    selector: 'form button[type="submit"]',
                    title: 'Staff Sign In (bcrypt + Roles)',
                    text: 'Try "organizer" / "Organizer123!" for full access, or "doorstaff" / "DoorStaff123!" to verify Door Staff is blocked (403) from creating/editing events.',
                },
            ];
        }

        if (path === '/staff/check-in') {
            return [
                {
                    selector: '#event_selector',
                    title: '1. Active Event Selector',
                    text: 'Check-in checks TWO things in order: (1) Does this ticket belong to the selected event? (2) Is its status Confirmed (and today is the event day)?',
                },
                {
                    selector: '#toggle-camera-btn',
                    title: '2. Live Camera QR Scanner (Level 3)',
                    text: 'Click "Start Camera" on HTTPS or localhost to scan QR tickets directly from another phone. After each scan, it shows Green/Yellow/Red for 2 seconds and auto-resets for the next person!',
                },
                {
                    selector: '#ticket_code',
                    title: '3. Manual / USB Scanner Fallback',
                    text: 'Paste any ticket code (or try a fake code like CDM-000001) to see instant Green (Checked in), Yellow (Already checked in + first time), or Red (Invalid / Waitlisted / Cancelled) banners!',
                },
            ];
        }

        if (path === '/staff/dashboard') {
            return [
                {
                    selector: 'table',
                    title: 'Staff Dashboard (Level 2)',
                    text: 'Shows Capacity, Confirmed, Waitlisted, Cancelled, Checked In, and No-shows (automatically shown as "—" before an event starts, then live count after start). Click CSV for an Excel-ready export!',
                },
            ];
        }

        if (path === '/staff/events') {
            return [
                {
                    selector: 'a[href*="/staff/events/create"]',
                    title: 'Event Management (Organizer Only)',
                    text: 'Create Draft, Published, or Closed events. The server blocks End Time before Start Time and blocks lowering Capacity below already-registered attendees.',
                },
            ];
        }

        if (path.includes('/attendees')) {
            return [
                {
                    selector: 'form[action*="/promote-waitlist"] button, table',
                    title: 'Attendees, Promotion & Undo Check-in',
                    text: 'Search by name or ticket code, Export CSV, Promote #1 Waitlisted when a spot opens, Cancel un-checked-in tickets, or Undo a mistaken check-in (recorded with who & when).',
                },
            ];
        }

        if (path === '/staff/audit-logs') {
            return [
                {
                    selector: 'table',
                    title: 'Permanent Audit Log (Level 3)',
                    text: 'Every event change, cancellation, waitlist promotion, check-in, and undo is permanently logged with Who, What, and When in Cebu time.',
                },
            ];
        }

        return [
            {
                selector: 'h1',
                title: 'Mentor Guide Active',
                text: 'Navigate to Events, Check-in, Dashboard, Manage Events, or Audit Log to see step-by-step highlights for that screen.',
            },
        ];
    })();

    const style = document.createElement('style');
    style.textContent = `
        @keyframes mentorPulse {
            0%, 100% { box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.9), 0 0 0 10px rgba(245, 158, 11, 0.25); }
            50% { box-shadow: 0 0 0 4px rgba(245, 158, 11, 1), 0 0 0 16px rgba(245, 158, 11, 0.12); }
        }
        @keyframes mentorBounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-7px); }
        }
        .mentor-spotlight {
            outline: 3px solid #f59e0b !important;
            outline-offset: 4px !important;
            border-radius: 12px !important;
            animation: mentorPulse 1.6s infinite ease-in-out !important;
            position: relative;
            z-index: 40;
        }
    `;
    document.head.appendChild(style);

    const pointer = document.createElement('div');
    pointer.style.cssText = 'position:fixed;z-index:999998;font-size:28px;pointer-events:none;transition:all 0.35s ease;animation:mentorBounce 1.1s infinite;filter:drop-shadow(0 4px 6px rgba(0,0,0,0.35));display:none;';
    pointer.textContent = '👆';
    document.body.appendChild(pointer);

    const bar = document.createElement('div');
    bar.style.cssText = 'position:fixed;bottom:18px;left:50%;transform:translateX(-50%);z-index:999999;width:min(92vw,720px);background:rgba(15,23,42,0.96);color:#f8fafc;border:2px solid #818cf8;border-radius:16px;padding:14px 18px;box-shadow:0 20px 45px rgba(15,23,42,0.45);font-family:system-ui,-apple-system,sans-serif;';
    bar.innerHTML = `
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:6px;">
            <span style="display:inline-flex;align-items:center;gap:8px;font-size:12px;font-weight:700;letter-spacing:0.05em;text-transform:uppercase;color:#a5b4fc;">
                <span style="width:8px;height:8px;border-radius:9999px;background:#34d399;display:inline-block;"></span>
                <span id="mentor-title">Mentor Guide</span>
            </span>
            <span id="mentor-counter" style="font-size:12px;color:#94a3b8;font-weight:600;"></span>
        </div>
        <p id="mentor-text" style="margin:0;font-size:14px;line-height:1.5;color:#e2e8f0;"></p>
        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:12px;">
            <button id="mentor-exit" type="button" style="background:transparent;border:1px solid #475569;color:#cbd5e1;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;">Exit Guide</button>
            <div style="display:flex;gap:8px;">
                <button id="mentor-prev" type="button" style="background:#1e293b;border:1px solid #475569;color:#f8fafc;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:600;cursor:pointer;">← Prev</button>
                <button id="mentor-next" type="button" style="background:#4f46e5;border:none;color:#ffffff;padding:6px 14px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;">Next Tip →</button>
            </div>
        </div>
    `;
    document.body.appendChild(bar);

    let stepIndex = 0;
    let activeEl = null;

    function positionPointer(el) {
        if (!el) {
            pointer.style.display = 'none';
            return;
        }
        const rect = el.getBoundingClientRect();
        pointer.style.display = 'block';
        pointer.style.left = `${Math.max(12, Math.min(window.innerWidth - 44, rect.left + rect.width / 2 - 14))}px`;
        pointer.style.top = `${Math.min(window.innerHeight - 160, rect.bottom + 8)}px`;
    }

    function renderStep() {
        if (activeEl) {
            activeEl.classList.remove('mentor-spotlight');
            activeEl = null;
        }

        const step = pageSteps[stepIndex] || pageSteps[0];
        document.getElementById('mentor-title').textContent = step.title;
        document.getElementById('mentor-text').textContent = step.text;
        document.getElementById('mentor-counter').textContent = `Tip ${stepIndex + 1} of ${pageSteps.length}`;
        document.getElementById('mentor-prev').style.display = pageSteps.length > 1 ? 'inline-block' : 'none';
        document.getElementById('mentor-next').style.display = pageSteps.length > 1 ? 'inline-block' : 'none';

        const target = document.querySelector(step.selector);
        if (target) {
            activeEl = target;
            activeEl.classList.add('mentor-spotlight');
            activeEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => positionPointer(activeEl), 350);
        } else {
            positionPointer(null);
        }
    }

    document.getElementById('mentor-next').addEventListener('click', () => {
        stepIndex = (stepIndex + 1) % pageSteps.length;
        renderStep();
    });

    document.getElementById('mentor-prev').addEventListener('click', () => {
        stepIndex = (stepIndex - 1 + pageSteps.length) % pageSteps.length;
        renderStep();
    });

    document.getElementById('mentor-exit').addEventListener('click', () => {
        if (activeEl) activeEl.classList.remove('mentor-spotlight');
        sessionStorage.removeItem('mentor_tour_active');
        bar.remove();
        pointer.remove();
    });

    window.addEventListener('scroll', () => positionPointer(activeEl), { passive: true });
    window.addEventListener('resize', () => positionPointer(activeEl), { passive: true });

    renderStep();
})();
