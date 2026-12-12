<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#d3d7dc">
    <title>@yield('title', 'Dashboard') — TicketBoard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{ Vite::fonts() }}
</head>
<body class="min-h-full bg-ground font-sans text-ink antialiased">
<div class="orbs orbs-outer" aria-hidden="true">
    <span class="orb-dark orb-dark-a"></span>
    <span class="orb-dark orb-dark-b"></span>
    <span class="orb-dark orb-dark-c"></span>
    <span class="lens lens-a"></span>
    <span class="lens lens-b"></span>
    <span class="lens lens-c"></span>
</div>
<div class="relative z-10 mx-auto w-full max-w-[1560px] p-2.5 sm:p-4">
    <div class="orbs orbs-inner" aria-hidden="true">
        <span class="orb-dark orb-dark-in"></span>
        <span class="lens lens-in"></span>
    </div>
    <div class="flex items-stretch gap-2.5 sm:gap-3">

        <aside id="sidebar"
               class="glass-pane fixed inset-y-2.5 left-2.5 z-40 hidden w-[222px] shrink-0 flex-col overflow-y-auto p-2.5 lg:sticky lg:top-4 lg:flex lg:h-[calc(100vh-2rem)]">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 px-1 py-1">
                <span class="relative grid size-9 shrink-0 place-items-center overflow-hidden rounded-[10px] bg-gradient-to-br from-[#4a5058] via-signal to-[#0e1013] shadow-[0_10px_20px_-12px_rgba(14,16,19,0.9)]" aria-hidden="true">
                    <span class="grid size-4 grid-cols-2 gap-[2px]">
                        <span class="rounded-[1px] bg-[#f3f4f6]"></span>
                        <span class="rounded-[1px] bg-[#f3f4f6]/70"></span>
                        <span class="rounded-[1px] bg-[#f3f4f6]/40"></span>
                        <span class="rounded-[1px] bg-[#f3f4f6]"></span>
                    </span>
                </span>
                <span class="min-w-0 leading-tight">
                    <span class="block truncate text-[13.5px] font-semibold tracking-[-0.01em] text-ink">TicketBoard</span>
                    <span class="block truncate text-[11.5px] text-ink-faint">Neo Dexter QA</span>
                </span>
            </a>

            <nav class="mt-4 flex-1 space-y-1" aria-label="Menu utama">
                <p class="plate-label px-1 pb-1.5">Menu</p>
                <a href="{{ route('dashboard') }}" @class([
                    'rail-link',
                    'rail-link-active' => request()->routeIs('dashboard'),
                ])>
                    <span class="rail-icon">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/>
                        </svg>
                    </span>
                    <span class="flex-1 truncate">Dashboard</span>
                </a>

                <a href="{{ route('tickets.index') }}" @class([
                    'rail-link',
                    'rail-link-active' => request()->routeIs('tickets.index', 'tickets.show', 'tickets.create', 'tickets.edit'),
                ])>
                    <span class="rail-icon">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h7.5M8.25 12h7.5m-7.5 5.25h4.5M5.625 3.75h12.75A1.875 1.875 0 0 1 20.25 5.625v12.75a1.875 1.875 0 0 1-1.875 1.875H5.625a1.875 1.875 0 0 1-1.875-1.875V5.625A1.875 1.875 0 0 1 5.625 3.75Z"/>
                        </svg>
                    </span>
                    <span class="flex-1 truncate">Ticket List</span>
                </a>

                <a href="{{ route('tickets.today') }}" @class([
                    'rail-link',
                    'rail-link-active' => request()->routeIs('tickets.today'),
                ])>
                    <span class="rail-icon">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                        </svg>
                    </span>
                    <span class="flex-1 truncate">Today Ticket</span>
                    @if ($todayTicketCount > 0)
                        <span @class([
                            'num rounded-full px-1.5 py-0.5 text-[11px] font-semibold',
                            'bg-signal/20 text-ember' => request()->routeIs('tickets.today'),
                            'bg-white/60 text-ink-faint' => ! request()->routeIs('tickets.today'),
                        ])>{{ $todayTicketCount }}</span>
                    @endif
                </a>

                <a href="{{ route('verifications.index') }}" @class([
                    'rail-link',
                    'rail-link-active' => request()->routeIs('verifications.*'),
                ])>
                    <span class="rail-icon">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/>
                        </svg>
                    </span>
                    <span class="flex-1 truncate">Bukti Pengecekan</span>
                    @if ($buktiKurangCount > 0)
                        <span @class([
                            'num rounded-full px-1.5 py-0.5 text-[11px] font-semibold',
                            'bg-signal/20 text-ember' => request()->routeIs('verifications.*'),
                            'bg-white/60 text-ink-faint' => ! request()->routeIs('verifications.*'),
                        ]) title="{{ $buktiKurangCount }} ticket belum lengkap bukti">{{ $buktiKurangCount }}</span>
                    @endif
                </a>

                <a href="{{ route('exports.index') }}" @class([
                    'rail-link',
                    'rail-link-active' => request()->routeIs('exports.*'),
                ])>
                    <span class="rail-icon">
                        <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                        </svg>
                    </span>
                    <span class="flex-1 truncate">Export</span>
                </a>
            </nav>

            <div class="mt-3 overflow-hidden rounded-[16px] border border-signal/25 bg-gradient-to-br from-signal/18 via-signal/[0.06] to-transparent p-2.5">
                <p class="text-[12px] font-semibold text-ink">Rekap tiket selesai</p>
                <p class="mt-0.5 text-[11.5px] leading-snug text-ink-faint">Pilih tanggal, unduh Excel atau checklist PDF.</p>
                <a href="{{ route('exports.index') }}" class="mt-2 inline-flex h-7 items-center gap-1.5 rounded-full bg-white/55 px-2.5 text-[11.5px] font-semibold text-ink transition-colors hover:bg-white/80">
                    Buka Export
                    <svg class="size-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                    </svg>
                </a>
            </div>
        </aside>

        <main class="flex min-w-0 flex-1 flex-col pb-2">
            <header class="panel animate-drop mb-3 flex flex-wrap items-center gap-3 px-3 py-2.5">
                <button type="button" data-sidebar-toggle class="btn w-9 shrink-0 px-0 lg:hidden" aria-label="Buka menu">
                    <svg class="size-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                    </svg>
                </button>

                <div class="min-w-0 flex-1">
                    <h1 class="text-[19px] font-semibold leading-tight tracking-[-0.02em] text-ink">@yield('title', 'Dashboard')</h1>
                    <p class="mt-0.5 truncate text-[12px] text-ink-faint">@yield('subtitle', 'Ticket perbaikan modul Neo Dexter')</p>
                </div>

                <div class="ml-auto flex items-center gap-2">
                    <form action="{{ route('tickets.index') }}" method="GET" class="relative hidden sm:block">
                        <svg class="pointer-events-none absolute left-3 top-1/2 size-3.5 -translate-y-1/2 text-ink-faint" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                        </svg>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul, modul, PIC"
                               aria-label="Cari ticket"
                               class="field w-52 pl-8 xl:w-60">
                    </form>
                    <a href="{{ route('tickets.create') }}" class="btn btn-primary" data-ripple>
                        <svg class="size-3.5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                        </svg>
                        Add Ticket
                    </a>
                </div>
            </header>

            @if (session('status'))
                <div data-flash class="animate-drop mb-3 flex items-start gap-2 rounded-[14px] border border-bottle/30 bg-bottle/[0.10] px-3 py-2 text-[12.5px] text-bottle">
                    <svg class="mt-0.5 size-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                    </svg>
                    <span class="flex-1">{{ session('status') }}</span>
                    <button type="button" data-flash-close class="press text-bottle/70 hover:text-bottle" aria-label="Tutup">&times;</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="animate-drop mb-3 rounded-[14px] border border-vermilion/30 bg-vermilion/[0.10] px-3 py-2 text-[12.5px] text-vermilion">
                    <p class="font-semibold">Ada data yang perlu diperbaiki:</p>
                    <ul class="mt-1 list-inside list-disc space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /*
     | Popovers: open with a short scale/fade from the trigger, close instantly
     | (a menu that lingers on its way out reads as lag, not polish).
     */
    document.querySelectorAll('[data-dropdown]').forEach(function (container) {
        const trigger = container.querySelector('[data-dropdown-trigger]');
        const menu = container.querySelector('[data-dropdown-menu]');

        if (!trigger || !menu) {
            return;
        }

        trigger.addEventListener('click', function (event) {
            event.stopPropagation();
            document.querySelectorAll('[data-dropdown-menu]').forEach(function (other) {
                if (other !== menu) {
                    other.classList.add('hidden');
                    other.classList.remove('animate-pop');
                }
            });

            const willOpen = menu.classList.contains('hidden');

            if (willOpen) {
                menu.classList.remove('hidden');
                menu.classList.remove('animate-pop');
                void menu.offsetWidth;
                menu.classList.add('animate-pop');
            } else {
                menu.classList.add('hidden');
                menu.classList.remove('animate-pop');
            }
        });
    });

    document.addEventListener('click', function () {
        document.querySelectorAll('[data-dropdown-menu]').forEach(function (menu) {
            menu.classList.add('hidden');
            menu.classList.remove('animate-pop');
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            document.querySelectorAll('[data-dropdown-menu]').forEach(function (menu) {
                menu.classList.add('hidden');
                menu.classList.remove('animate-pop');
            });
        }
    });

    /*
     | Mobile rail: slides in from the edge rather than blinking into place.
     */
    const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function () {
            const sidebar = document.getElementById('sidebar');
            const willOpen = sidebar.classList.contains('hidden');

            sidebar.classList.toggle('hidden');
            sidebar.classList.toggle('flex');
            sidebar.classList.remove('animate-slide-rail');

            if (willOpen && !reduceMotion) {
                void sidebar.offsetWidth;
                sidebar.classList.add('animate-slide-rail');
            }
        });
    }

    /*
     | Flash: leaves with the same gesture it arrived with, then removes itself.
     */
    document.querySelectorAll('[data-flash-close]').forEach(function (button) {
        button.addEventListener('click', function () {
            const flash = button.closest('[data-flash]');

            if (!flash) {
                return;
            }

            if (reduceMotion) {
                flash.remove();
                return;
            }

            flash.classList.add('is-leaving');
            flash.addEventListener('animationend', function () {
                flash.remove();
            }, { once: true });
        });
    });

    /*
     | Ripple on primary actions: a single ink ring from the pointer, so a click
     | has a physical origin instead of only a colour change.
     */
    document.querySelectorAll('[data-ripple]').forEach(function (control) {
        control.addEventListener('pointerdown', function (event) {
            if (reduceMotion) {
                return;
            }

            const bounds = control.getBoundingClientRect();
            const size = Math.max(bounds.width, bounds.height);
            const ripple = document.createElement('span');

            ripple.setAttribute('aria-hidden', 'true');
            ripple.style.cssText = [
                'position:absolute',
                'left:' + (event.clientX - bounds.left - size / 2) + 'px',
                'top:' + (event.clientY - bounds.top - size / 2) + 'px',
                'width:' + size + 'px',
                'height:' + size + 'px',
                'border-radius:999px',
                'background:currentColor',
                'pointer-events:none',
                'animation:ripple 520ms cubic-bezier(0.22,1,0.36,1) forwards',
            ].join(';');

            if (getComputedStyle(control).position === 'static') {
                control.style.position = 'relative';
            }
            control.style.overflow = 'hidden';

            control.appendChild(ripple);
            ripple.addEventListener('animationend', function () {
                ripple.remove();
            }, { once: true });
        });
    });

    /*
     | 3D tilt: the pointer's position inside a ticket card becomes a small
     | rotation, so the card reads as a physical slip being pushed. Capped at
     | ~4deg and driven by CSS variables, so it never fights the hover lift.
     */
    if (!reduceMotion && window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
        const MAX_TILT = 3.2;

        document.querySelectorAll('[data-tilt]').forEach(function (card) {
            card.addEventListener('pointermove', function (event) {
                const bounds = card.getBoundingClientRect();
                const offsetX = (event.clientX - bounds.left) / bounds.width - 0.5;
                const offsetY = (event.clientY - bounds.top) / bounds.height - 0.5;

                card.style.setProperty('--tilt-y', (offsetX * MAX_TILT * 2).toFixed(2) + 'deg');
                card.style.setProperty('--tilt-x', (-offsetY * MAX_TILT * 2).toFixed(2) + 'deg');
            });

            card.addEventListener('pointerleave', function () {
                card.style.setProperty('--tilt-x', '0deg');
                card.style.setProperty('--tilt-y', '0deg');
            });

            card.addEventListener('blur', function (event) {
                if (!card.contains(event.relatedTarget)) {
                    card.style.setProperty('--tilt-x', '0deg');
                    card.style.setProperty('--tilt-y', '0deg');
                }
            }, true);
        });
    }

    /*
     | Detail scrollers: the soft fade at the bottom of a pane is only honest
     | when there is more text below. Mark the ones that actually overflow, and
     | drop the fade once the reader reaches the end.
     */
    document.querySelectorAll('[data-detail-scroll]').forEach(function (scroller) {
        function syncOverflow() {
            const overflows = scroller.scrollHeight - scroller.clientHeight > 2;
            const atEnd = scroller.scrollTop + scroller.clientHeight >= scroller.scrollHeight - 2;

            if (overflows && !atEnd) {
                scroller.setAttribute('data-overflowing', '');
            } else {
                scroller.removeAttribute('data-overflowing');
            }
        }

        syncOverflow();
        scroller.addEventListener('scroll', syncOverflow, { passive: true });
        window.addEventListener('resize', syncOverflow, { passive: true });
    });

    /*
     | Modal: open from a [data-modal-open] trigger, close on backdrop, the
     | close buttons, or Escape. Focus is moved into the panel and returned to
     | the trigger afterwards, so keyboard users are not dropped at the top of
     | the page. The body is locked while open.
     */
    (function () {
        let lastTrigger = null;

        function focusable(panel) {
            return Array.prototype.filter.call(
                panel.querySelectorAll('a[href], button:not([disabled]), input, select, textarea, [tabindex]:not([tabindex="-1"])'),
                function (node) { return node.offsetParent !== null; }
            );
        }

        function closeModal(modal) {
            if (!modal || modal.hasAttribute('hidden') || modal.classList.contains('is-closing')) {
                return;
            }

            function finish() {
                modal.setAttribute('hidden', '');
                modal.classList.remove('is-closing');
                document.body.classList.remove('is-modal-open');

                if (lastTrigger) {
                    lastTrigger.focus({ preventScroll: true });
                    lastTrigger = null;
                }
            }

            if (reduceMotion) {
                finish();
                return;
            }

            modal.classList.add('is-closing');
            const panel = modal.querySelector('[data-modal-panel]');

            if (panel) {
                panel.addEventListener('animationend', finish, { once: true });
                // Safety net in case the animation never fires.
                setTimeout(finish, 320);
            } else {
                finish();
            }
        }

        function openModal(modal, trigger) {
            if (!modal) {
                return;
            }

            lastTrigger = trigger || null;
            modal.removeAttribute('hidden');
            modal.classList.remove('is-closing');
            document.body.classList.add('is-modal-open');

            const panel = modal.querySelector('[data-modal-panel]');
            const first = panel ? focusable(panel)[0] : null;

            if (first) {
                first.focus({ preventScroll: true });
            } else if (panel) {
                panel.setAttribute('tabindex', '-1');
                panel.focus({ preventScroll: true });
            }
        }

        document.querySelectorAll('[data-modal-open]').forEach(function (trigger) {
            trigger.addEventListener('click', function () {
                openModal(document.getElementById(trigger.getAttribute('data-modal-open')), trigger);
            });
        });

        document.querySelectorAll('[data-modal]').forEach(function (modal) {
            modal.querySelectorAll('[data-modal-close]').forEach(function (button) {
                button.addEventListener('click', function () { closeModal(modal); });
            });

            const backdrop = modal.querySelector('[data-modal-backdrop]');
            if (backdrop) {
                backdrop.addEventListener('click', function () { closeModal(modal); });
            }
        });

        document.addEventListener('keydown', function (event) {
            const openModalEl = document.querySelector('[data-modal]:not([hidden])');

            if (event.key === 'Escape' && openModalEl) {
                closeModal(openModalEl);
                return;
            }

            // Keep Tab inside the open modal.
            if (event.key === 'Tab' && openModalEl) {
                const panel = openModalEl.querySelector('[data-modal-panel]');
                const items = panel ? focusable(panel) : [];

                if (items.length === 0) {
                    return;
                }

                const first = items[0];
                const last = items[items.length - 1];

                if (event.shiftKey && document.activeElement === first) {
                    event.preventDefault();
                    last.focus();
                } else if (!event.shiftKey && document.activeElement === last) {
                    event.preventDefault();
                    first.focus();
                }
            }
        });
    })();

    /*
     | Page leave: the board dims and settles a hair while the next page loads,
     | so navigation reads as a transition rather than a flash of white.
     */
    if (!reduceMotion) {
        document.querySelectorAll('a[href]').forEach(function (link) {
            const href = link.getAttribute('href');

            if (!href || href.startsWith('#') || link.target === '_blank' || link.hasAttribute('download') || href.startsWith('mailto:')) {
                return;
            }

            link.addEventListener('click', function (event) {
                if (event.metaKey || event.ctrlKey || event.shiftKey || event.button !== 0) {
                    return;
                }

                document.documentElement.classList.add('is-leaving-page');
            });
        });

        window.addEventListener('pageshow', function () {
            document.documentElement.classList.remove('is-leaving-page');
        });
    }
</script>
</body>
</html>
