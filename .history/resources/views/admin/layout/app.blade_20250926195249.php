<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <!-- ✅ Make the page responsive on mobile -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet">

    <style>
        ::-webkit-scrollbar {
            width: 6px
        }

        ::-webkit-scrollbar-track {
            background: black;
            color: #727272
        }

        ::-webkit-scrollbar-thumb {
            background: #3a3a3a;
            border-radius: 10px
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #555
        }

        body {
            color: #111;
            background: #f4f5f7;
            margin: 0
        }

        /* Desktop sidebar (md and up) */
        .sidebar-desktop {
            height: 100vh;
            overflow-y: auto;
            padding: 0;
            background: #000;
            color: #fff;
        }

        .sidebar-desktop .nav-link {
            color: #fff
        }

        .nav-link i {
            margin-right: 8px
        }

        .nav-link.active {
            background: #0d6efd;
            color: #fff !important;
            font-weight: 600
        }

        /* Rotate caret on open */
        .rotate {
            transform: rotate(180deg);
            transition: transform .3s ease
        }

        /* Action buttons */
        #edit,
        #delete,
        #view {
            font-size: 14px;
            padding: 3px 15px;
            outline: none;
            border: none
        }

        #delete {
            background: #ff5602 !important
        }

        #edit {
            background: #2196f3 !important
        }

        /* On small screens, main body uses full width (sidebar becomes offcanvas) */
        @media (max-width: 767.98px) {
            main {
                padding: 16px
            }
        }
    </style>
</head>

<body>

    <!-- Topbar (visible on mobile, optional on desktop) -->
    <header class="navbar navbar-dark bg-dark sticky-top d-md-none">
        <div class="container-fluid">
            <button class="btn btn-outline-light" type="button" data-bs-toggle="offcanvas"
                data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                <i class="bi bi-list" aria-hidden="true"></i> Menu
            </button>
            <span class="navbar-brand mb-0 h6">Admin Panel</span>
        </div>
    </header>

    <div class="container-fluid">
        <div class="row">
            <!-- Desktop Sidebar (md+) -->
            <nav class="d-none d-md-block col-md-3 col-lg-2 sidebar-desktop position-fixed">
                <div class="pt-3">
                    <ul class="nav flex-column">
                        <div class="title p-2 text-center mt-3 mb-4">
                            <h5 class="m-0">Admin Panel</h5>
                        </div>

                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link d-flex justify-content-between align-items-center" href="#"
                                id="CustomerToggleBtn">
                                <span><i class="bi bi-cash me-2"></i>Customers</span>
                                <i class="bi bi-chevron-down" id="CustomerChevron"></i>
                            </a>
                            <ul class="nav flex-column collapse" id="CustomerSubmenu" style="display:none">
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::currentRouteName() == 'customers.list' ? 'active' : '' }}"
                                        href="{{ route('customers.list') }}">
                                        <i class="bi bi-list me-2"></i>List Customers
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::currentRouteName() == 'customers.showCreate' ? 'active' : '' }}"
                                        href="{{ route('customers.showCreate') }}">
                                        <i class="bi bi-plus-square me-2"></i>Create Customers
                                    </a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link d-flex justify-content-between align-items-center" href="#"
                                id="StudentToggleBtn">
                                <span><i class="bi bi-people-fill me-2"></i>Subscriptions</span>
                                <i class="bi bi-chevron-down" id="StudentChevron"></i>
                            </a>
                            <ul class="nav flex-column collapse" id="StudentSubmenu" style="display:none"></ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link d-flex justify-content-between align-items-center" href="#"
                                id="templateToggleBtn">
                                <span><i class="bi bi-journal-bookmark me-2"></i>Design Templates</span>
                                <i class="bi bi-chevron-down" id="templateChevron"></i>
                            </a>
                            <ul class="nav flex-column collapse" id="templateSubmenu" style="display:none">
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::currentRouteName() == 'template.list' ? 'active' : '' }}"
                                        href="{{ route('template.list') }}">
                                        <i class="bi bi-list me-2"></i>Template List
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#"><i class="bi bi-plus-square me-2"></i>Create
                                        Template</a>
                                </li>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link d-flex justify-content-between align-items-center" href="#"
                                id="settingsToggleBtn">
                                <span><i class="bi bi-gear me-2"></i>Setting</span>
                                <i class="bi bi-chevron-down" id="settingsChevron"></i>
                            </a>
                            <ul class="nav flex-column collapse" id="settingsSubmenu" style="display:none">
                                <li class="nav-item"><a class="nav-link" href="#"><i
                                            class="bi bi-person me-2"></i>អ្នកប្រើប្រាស់</a></li>
                                <li class="nav-item"><a class="nav-link" href="#"><i
                                            class="bi bi-shield-lock me-2"></i>របាយការណ៍</a></li>
                                <li class="nav-item"><a class="nav-link" href="#"><i
                                            class="bi bi-shield-lock me-2"></i>សុវត្ថិភាព</a></li>
                                <li class="nav-item"><a class="nav-link" href="#"><i
                                            class="bi bi-box-arrow-right me-2"></i>ចេញពីប្រព័ន្ធ</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>

            <style>
                /* ---- Mobile polish ---- */
                @media (max-width: 767.98px) {

                    /* Bigger tap targets + cleaner hierarchy */
                    .offcanvas .nav-link {
                        padding: 12px 16px !important;
                        /* >=44px touch height with line-height */
                        line-height: 1.25;
                        font-size: 15.5px;
                    }

                    .offcanvas .nav-link i {
                        margin-right: 10px
                    }

                    /* Indent submenu + subtle divider */
                    .offcanvas ul ul .nav-link {
                        padding-left: 28px !important;
                        font-size: 15px;
                        opacity: .95;
                    }

                    .offcanvas .nav-item+.nav-item {
                        border-top: 1px solid rgba(0, 0, 0, .06)
                    }

                    /* Active state with left accent */
                    .offcanvas .nav-link.active {
                        position: relative;
                        background: rgba(13, 110, 253, .1);
                        color: #0d6efd !important;
                        font-weight: 600;
                    }

                    .offcanvas .nav-link.active::before {
                        content: "";
                        position: absolute;
                        left: 0;
                        top: 0;
                        bottom: 0;
                        width: 3px;
                        background: #0d6efd;
                    }

                    /* Offcanvas visuals */
                    .offcanvas-start {
                        width: 88vw;
                        /* comfy width on phones */
                        max-width: 420px;
                        /* doesn’t get too wide on big phones */
                    }

                    .offcanvas-header {
                        padding: 14px 16px
                    }

                    .offcanvas-body {
                        padding: 0
                    }

                    /* menu hits edges nicely */

                    /* Header button size */
                    .navbar .btn {
                        padding: 8px 12px;
                        border-radius: 10px;
                    }

                    /* Main content breathing room on mobile */
                    main {
                        padding: 18px 16px !important;
                    }
                }

                /* Smooth submenu open/close everywhere */
                .nav.collapse,
                .offcanvas .collapse {
                    display: block !important;
                    /* we’ll animate height instead of display */
                    overflow: hidden;
                    height: 0;
                    transition: height .25s ease;
                }

                .nav.collapse.show,
                .offcanvas .collapse.show {
                    height: auto
                }

                /* JS will set exact height temporarily */

                /* Chevron animation */
                .rotate {
                    transform: rotate(180deg);
                    transition: transform .25s ease
                }
            </style>
            <!-- Mobile Sidebar (offcanvas) -->
            <div class="offcanvas offcanvas-start d-md-none" tabindex="-1" id="mobileSidebar"
                aria-labelledby="mobileSidebarLabel">
                <div class="offcanvas-header bg-dark text-white">
                    <h5 class="offcanvas-title" id="mobileSidebarLabel">Admin Panel</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body p-0">
                    <!-- Reuse the same menu for mobile -->
                    <nav class="sidebar-mobile">
                        <ul class="nav flex-column">
                            <li class="nav-item"><a class="nav-link px-3 py-2" href="#"><i
                                        class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>

                            <li class="nav-item">
                                <a class="nav-link px-3 py-2 d-flex justify-content-between align-items-center" href="#"
                                    id="mCustomerToggleBtn">
                                    <span><i class="bi bi-cash me-2"></i>Customers</span><i class="bi bi-chevron-down"
                                        id="mCustomerChevron"></i>
                                </a>
                                <ul class="nav flex-column collapse" id="mCustomerSubmenu" style="display:none">
                                    <li class="nav-item"><a
                                            class="nav-link px-4 py-2 {{ Route::currentRouteName() == 'customers.list' ? 'active' : '' }}"
                                            href="{{ route('customers.list') }}"><i class="bi bi-list me-2"></i>List
                                            Customers</a></li>
                                    <li class="nav-item"><a
                                            class="nav-link px-4 py-2 {{ Route::currentRouteName() == 'customers.showCreate' ? 'active' : '' }}"
                                            href="{{ route('customers.showCreate') }}"><i
                                                class="bi bi-plus-square me-2"></i>Create Customers</a></li>
                                </ul>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link px-3 py-2 d-flex justify-content-between align-items-center" href="#"
                                    id="mTemplateToggleBtn">
                                    <span><i class="bi bi-journal-bookmark me-2"></i>Design Templates</span><i
                                        class="bi bi-chevron-down" id="mTemplateChevron"></i>
                                </a>
                                <ul class="nav flex-column collapse" id="mTemplateSubmenu" style="display:none">
                                    <li class="nav-item"><a
                                            class="nav-link px-4 py-2 {{ Route::currentRouteName() == 'template.list' ? 'active' : '' }}"
                                            href="{{ route('template.list') }}"><i class="bi bi-list me-2"></i>Template
                                            List</a></li>
                                    <li class="nav-item"><a class="nav-link px-4 py-2" href="#"><i
                                                class="bi bi-plus-square me-2"></i>Create Template</a></li>
                                </ul>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link px-3 py-2 d-flex justify-content-between align-items-center" href="#"
                                    id="mSettingsToggleBtn">
                                    <span><i class="bi bi-gear me-2"></i>Setting</span><i class="bi bi-chevron-down"
                                        id="mSettingsChevron"></i>
                                </a>
                                <ul class="nav flex-column collapse" id="mSettingsSubmenu" style="display:none">
                                    <li class="nav-item"><a class="nav-link px-4 py-2" href="#"><i
                                                class="bi bi-person me-2"></i>អ្នកប្រើប្រាស់</a></li>
                                    <li class="nav-item"><a class="nav-link px-4 py-2" href="#"><i
                                                class="bi bi-shield-lock me-2"></i>របាយការណ៍</a></li>
                                    <li class="nav-item"><a class="nav-link px-4 py-2" href="#"><i
                                                class="bi bi-shield-lock me-2"></i>សុវត្ថិភាព</a></li>
                                    <li class="nav-item"><a class="nav-link px-4 py-2" href="#"><i
                                                class="bi bi-box-arrow-right me-2"></i>ចេញពីប្រព័ន្ធ</a></li>
                                </ul>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <main class="col-12 col-md-9 col-lg-10 offset-md-3 offset-lg-2 px-md-4 py-4 text-black">
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    {{--
    <script>
        // CSRF
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        // Desktop submenu toggles
        $(function () {
            $('#CustomerToggleBtn').on('click', function (e) {
                e.preventDefault();
                $('#CustomerSubmenu').stop(true, true).slideToggle(300);
                $('#CustomerChevron').toggleClass('rotate');
            });
            $('#templateToggleBtn').on('click', function (e) {
                e.preventDefault();
                $('#templateSubmenu').stop(true, true).slideToggle(300);
                $('#templateChevron').toggleClass('rotate');
            });
            $('#settingsToggleBtn').on('click', function (e) {
                e.preventDefault();
                $('#settingsSubmenu').stop(true, true).slideToggle(300);
                $('#settingsChevron').toggleClass('rotate');
            });
        });

        // Mobile submenu toggles (offcanvas)
        $(function () {
            $('#mCustomerToggleBtn').on('click', function (e) {
                e.preventDefault();
                $('#mCustomerSubmenu').stop(true, true).slideToggle(300);
                $('#mCustomerChevron').toggleClass('rotate');
            });
            $('#mTemplateToggleBtn').on('click', function (e) {
                e.preventDefault();
                $('#mTemplateSubmenu').stop(true, true).slideToggle(300);
                $('#mTemplateChevron').toggleClass('rotate');
            });
            $('#mSettingsToggleBtn').on('click', function (e) {
                e.preventDefault();
                $('#mSettingsSubmenu').stop(true, true).slideToggle(300);
                $('#mSettingsChevron').toggleClass('rotate');
            });
        });

        // Optional: keyboard navigation within a form (#myForm)
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.querySelector('#myForm');
            if (!form) return;
            const formElements = Array.from(form.querySelectorAll('input, select, textarea, button'));
            formElements.forEach((el, idx) => {
                el.addEventListener('keydown', (e) => {
                    if (['ArrowRight', 'ArrowDown', 'ArrowLeft', 'ArrowUp'].includes(e.key)) {
                        e.preventDefault();
                        const next = (idx + (e.key === 'ArrowRight' || e.key === 'ArrowDown' ? 1 : -1) + formElements.length) % formElements.length;
                        formElements[next].focus();
                    }
                });
            });
        });
    </script> --}}
    <script>
        // Generic height animator for collapses (mobile + desktop sidebars)
        function toggleHeight($section, $chevron) {
            const el = $section.get(0);
            if (!el) return;

            if ($section.hasClass('show')) {
                // closing
                el.style.height = el.scrollHeight + 'px';
                requestAnimationFrame(() => {
                    el.style.height = '0px';
                    $section.removeClass('show');
                });
            } else {
                // opening
                el.style.height = 'auto';
                const h = el.scrollHeight + 'px';
                el.style.height = '0px';
                $section.addClass('show');
                requestAnimationFrame(() => { el.style.height = h; });
                // clean inline height after transition
                el.addEventListener('transitionend', () => { el.style.height = 'auto'; }, { once: true });
            }
            $chevron.toggleClass('rotate');
        }

        // Desktop
        $('#CustomerToggleBtn').off('click').on('click', e => {
            e.preventDefault(); toggleHeight($('#CustomerSubmenu'), $('#CustomerChevron'));
        });
        $('#templateToggleBtn').off('click').on('click', e => {
            e.preventDefault(); toggleHeight($('#templateSubmenu'), $('#templateChevron'));
        });
        $('#settingsToggleBtn').off('click').on('click', e => {
            e.preventDefault(); toggleHeight($('#settingsSubmenu'), $('#settingsChevron'));
        });

        // Mobile (offcanvas)
        $('#mCustomerToggleBtn').off('click').on('click', e => {
            e.preventDefault(); toggleHeight($('#mCustomerSubmenu'), $('#mCustomerChevron'));
        });
        $('#mTemplateToggleBtn').off('click').on('click', e => {
            e.preventDefault(); toggleHeight($('#mTemplateSubmenu'), $('#mTemplateChevron'));
        });
        $('#mSettingsToggleBtn').off('click').on('click', e => {
            e.preventDefault(); toggleHeight($('#mSettingsSubmenu'), $('#mSettingsChevron'));
        });

        // Close offcanvas after navigating to a link (mobile)
        document.querySelectorAll('#mobileSidebar a[href]').forEach(a => {
            a.addEventListener('click', () => {
                const oc = bootstrap.Offcanvas.getInstance('#mobileSidebar');
                if (oc) oc.hide();
            });
        });
    </script>

    @yield('scripts')
</body>

</html>