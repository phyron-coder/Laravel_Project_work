<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    {{-- link icon fontawesome --}}
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet">

    {{-- link icon --}}

    <style>
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background-color: black;
            color: rgb(114, 114, 114);
        }

        ::-webkit-scrollbar-thumb {
            background-color: rgb(58, 58, 58);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background-color: #555;
        }

        body {
            color: #fff;
            background-color: #f4f5f7;
            margin: 0;
        }

        .sidebar {
            height: 100vh;
            overflow-y: auto;
            padding: 0 !important;
        }

        .sidebar ul li {
            width: 100%;
        }

        .sidebar ul li a {
            color: #fff;

        }

        .nav-link {
            color: #333;
        }

        .nav-link:hover,
        .nav-link.active {
            background-color: #e9ecef;
            color: #000;
        }

        .nav-link i {
            margin-right: 8px;
        }

        .nav.flex-column.collapse {
            flex-direction: column !important;
        }

        #settingsSubmenu li {
            width: 100%;
            margin-right: 10px !important;
        }


        /* Default (not rotated) */
        .nav-link i.bi-chevron-down {
            transition: transform 0.3s ease;
        }


        /* affect li  */
        .nav-link.active {
            background-color: #0d6efd;
            /* Bootstrap primary */
            color: white !important;
            font-weight: 600;
        }

        button {}

        #edit,
        #delete,
        #view {
            font-size: 14px;
            padding: 3px 15px;
            outline: none;
            border: none;
        }

        backgro #edit {
            background-color: #2196f3 !important;
        }

        #delete {
            background-color: #ff5602 !important;
        }
    </style>
</head>

<body>

    <div class="container-fluid ">
        {{-- <header class="bg-black p-0 ">
            <h5 class="h5 p-0">Dashboard</h5>
        </header> --}}
        <div class="row">
            <!-- Sidebar -->
            <nav class="bg-black position-fixed col-md-3 col-lg-2 d-md-block bg-light sidebar collapse">
                <div class="pt-3">
                    <ul class="nav flex-column">

                        {{-- title of School Management --}}
                        <div class="title p-2 text-center mt-3 mb-5">
                            <h4>Admin Panel</h4>
                        </div>

                        <li class="nav-item">
                            <a class="nav-link " href=""><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link d-flex justify-content-between align-items-center" href="#"
                                id="CustomerToggleBtn">
                                <span><i class="bi bi-cash me-2"></i> Customers</span>
                                <i class="bi bi-chevron-down" id="CustomerChevron"></i>
                            </a>
                            <ul class="nav flex-column collapse" id="CustomerSubmenu" style="display: none;">
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::currentRouteName() == 'customers.list' ? 'active' : '' }}"
                                        href="{{ route('customers.list') }}"><i class="bi bi-list me-2"></i>List
                                        Customers</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link {{ Route::currentRouteName() == 'customers.showCreate' ? 'active' : '' }}"
                                        href="{{ route('customers.showCreate') }}"><i
                                            class="bi bi-plus-square me-2"></i>
                                        Create Customers</a>
                                </li>
                                {{-- <li class="nav-item">
                                    <a class="nav-link {{ Route::currentRouteName() == 'customers.showDetail' ? 'active' : '' }}"
                                        href="{{ route('customers.showDetail') }}"><i
                                            class="bi bi-file-earmark-text me-2"></i>
                                        Customer Details</a>
                                </li> --}}
                            </ul>
                        </li>



                        <li class="nav-item">
                            <a class="nav-link d-flex justify-content-between align-items-center" href="#"
                                id="StudentToggleBtn">
                                <span><i class="bi bi-people-fill me-2"></i> Subscriptions</span>
                                <i class="bi bi-chevron-down" id="StudentChevron"></i>
                            </a>
                            <ul class="nav flex-column" id="StudentSubmenu" style="display: none;">


                            </ul>
                        </li>


                        <style>
                            .rotate {
                                transform: rotate(180deg);
                                transition: transform 0.3s ease;
                            }
                        </style>
                        <li class="nav-item">
                            <a class="nav-link d-flex justify-content-between align-items-center" href="#"
                                id="templateToggleBtn">
                                <span><i class="bi bi-journal-bookmark me-2"></i> Design Templates</span>
                                <i class="bi bi-chevron-down" id="templateChevron"></i>
                            </a>
                            <ul class="nav flex-column collapse" id="templateSubmenu">
                                <li class="nav-item">
                                    <a class="nav-link" href=""><i class="bi bi-list me-2"></i> វេនព្រឹក</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#"><i class="bi bi-list me-2"></i> វេនល្ងាច</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#"><i class="bi bi-list me-2"></i> វេនយប់</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link " href=""><i class="bi bi-plus-square me-2"></i> បន្ថែមថ្នាក់</a>
                                </li>
                                {{-- add subject --}}
                                <li class="nav-item">
                                    <a class="nav-link" href=""><i
                                            class="bi bi-plus-square me-2"></i>បន្ថែមមុខវិជ្ជា</a>
                                </li>
                            </ul>
                        </li>


                        <li class="nav-item">
                            <a class="nav-link" href="#"><i class="bi bi-card-checklist me-2"></i> ពិន្ទុ</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link d-flex justify-content-between align-items-center" href="#"
                                id="paymentsToggleBtn">
                                <span><i class="bi bi-cash me-2"></i> ការទូទាត់</span>
                                <i class="bi bi-chevron-down" id="paymentsChevron"></i>
                            </a>
                            <ul class="nav flex-column collapse" id="paymentsSubmenu" style="display: none;">
                                <li class="nav-item">
                                    <a class="nav-link" href="#"><i class="bi bi-plus-square me-2"></i>
                                        បញ្ចូលការទូទាត់</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#"><i
                                            class="bi bi-list me-2"></i>សិស្សផុតកំណត់ប៉ង់ថ្លៃ</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#"><i class="bi bi-file-earmark-text me-2"></i>
                                        របាយការណ៍ទូទាត់</a>
                                </li>
                            </ul>
                        </li>



                        <li class="nav-item">
                            <a class="nav-link d-flex justify-content-between align-items-center" href="#"
                                id="settingsToggleBtn">
                                <span><i class="bi bi-gear me-2"></i>ការកំណត់</span>
                                <i class="bi bi-chevron-down" id="settingsChevron"></i>
                            </a>
                            <ul class="nav flex-column collapse" id="settingsSubmenu">
                                <li class="nav-item">
                                    <a class="nav-link " href=""><i class="bi bi-person me-2"></i>
                                        អ្នកប្រើប្រាស់</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#"><i class="bi bi-shield-lock me-2"></i> របាយការណ៍</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#"><i class="bi bi-shield-lock me-2"></i> សុវត្ថិភាព</a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="#"><i class="bi bi-box-arrow-right me-2"></i>
                                        ចេញពីប្រព័ន្ធ</a>
                                </li>
                            </ul>
                        </li>

                    </ul>
                </div>
            </nav>

            <!-- Main Content -->
            <main class="offset-md-3 offset-lg-2 col-md-9 col-lg-10 px-md-4 py-4 text-black">

                @yield('content')
                {{-- <div id="loading" class="d-flex justify-content-center align-items-center"
                    style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(20, 19, 19, 0.8); z-index: 9999;">
                    <img src="{{ asset('loading/Ellipsis@1x-1.0s-200px-200px.gif') }}" alt="Loading...">
                </div> --}}

            </main>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>
<script>
    // hide loading

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).ready(function () {
        $('#CustomerToggleBtn').click(function (e) {
            e.preventDefault();

            $('#CustomerSubmenu').stop(true, true).slideToggle(300);
            $('#CustomerChevron').toggleClass('rotate');
        });
        $('#settingsToggleBtn').click(function (e) {
            e.preventDefault();

            $('#settingsSubmenu').stop(true, true).slideToggle(300);
            $('#settingsChevron').toggleClass('rotate');
        });
        $('#paymentsToggleBtn').click(function (e) {
            e.preventDefault();

            $('#paymentsSubmenu').stop(true, true).slideToggle(300);
            $('#paymentsChevron').toggleClass('rotate');
        });
        $('#templateToggleBtn').click(function (e) {
            e.preventDefault();

            $('#templateSubmenu').stop(true, true).slideToggle(300);
            $('#templateChevron').toggleClass('rotate');
        });
        templateToggleBtn
    });

    // about all input to use arrow key up down 

    document.addEventListener('DOMContentLoaded', () => {
        const formElements = Array.from(document.querySelectorAll('#myForm input, #myForm select'));

        formElements.forEach((el, idx) => {
            el.addEventListener('keydown', (e) => {
                if (['ArrowRight', 'ArrowDown', 'ArrowLeft', 'ArrowUp'].includes(e.key)) {
                    e.preventDefault();

                    if (e.key === 'ArrowRight' || e.key === 'ArrowDown') {
                        let nextIdx = (idx + 1) % formElements.length;
                        formElements[nextIdx].focus();
                    } else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
                        let prevIdx = (idx - 1 + formElements.length) % formElements.length;
                        formElements[prevIdx].focus();
                    }
                }
            });
        });
    });

</script>

@yield('scripts')

</html>