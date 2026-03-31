<!DOCTYPE html>
<html lang="en">


<head>

    <!-- Meta Tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SmartHR - Advanced Bootstrap 5 Multipurpose Admin Dashboard Template for HRM, Payroll & CRM
    </title>

    <meta name="description"
        content="SmartHR - An advanced Bootstrap 5 admin dashboard template for HRM and CRM. Ideal for managing employee records, payroll, attendance, recruitment, and team performance with an intuitive and responsive design. Perfect for HR teams and business managers looking to streamline workforce management.">
    <meta name="keywords"
        content="HR dashboard template, HRM admin template, Bootstrap 5 HR dashboard, workforce management dashboard, employee management system, payroll dashboard, HR analytics, admin dashboard, CRM admin template, human resources management, HR admin template, team management dashboard, recruitment dashboard, employee attendance system, performance management, HR CRM, HR dashboard HTML, Bootstrap HR template, employee engagement, HR software, project management dashboard">
    <meta name="author" content="Dreams Technologies">
    <meta name="robots" content="index, follow">

    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('Backend/assets') }}/img/apple-touch-icon.png">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('Backend/assets') }}/img/favicon.png" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('Backend/assets') }}/img/favicon.png" type="image/x-icon">

    <!-- Theme Script js -->
    {{-- <script src="{{asset('Backend/assets')}}/js/theme-script.js"></script> --}}

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('Backend/assets') }}/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('Backend/assets') }}/css/animate.css">




    <!-- Feather CSS -->
    <link rel="stylesheet" href="{{ asset('Backend/assets') }}/plugins/icons/feather/feather.css">


    <link rel="stylesheet" href="{{ asset('Backend/assets') }}/css/dataTables.bootstrap5.min.css">

    <!-- Tabler Icon CSS -->
    <link rel="stylesheet" href="{{ asset('Backend/assets') }}/plugins/tabler-icons/tabler-icons.min.css">

    <!-- Select2 CSS -->
    <link rel="stylesheet" href="{{ asset('Backend/assets') }}/plugins/select2/css/select2.min.css">

    <!-- Fontawesome CSS -->
    <link rel="stylesheet" href="{{ asset('Backend/assets') }}/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="{{ asset('Backend/assets') }}/plugins/fontawesome/css/all.min.css">

    <!-- Datetimepicker CSS -->
    <link rel="stylesheet" href="{{ asset('Backend/assets') }}/css/bootstrap-datetimepicker.min.css">

    <!-- Bootstrap Tagsinput CSS -->
    <link rel="stylesheet" href="{{ asset('Backend/assets') }}/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css">

    <!-- Summernote CSS -->
    <link rel="stylesheet" href="{{ asset('Backend/assets') }}/plugins/summernote/summernote-lite.min.css">

    <!-- Daterangepikcer CSS -->
    <link rel="stylesheet" href="{{ asset('Backend/assets') }}/plugins/daterangepicker/daterangepicker.css">

    <!-- Color Picker Css -->
    <link rel="stylesheet" href="{{ asset('Backend/assets') }}/plugins/flatpickr/flatpickr.min.css">
    <link rel="stylesheet" href="{{ asset('Backend/assets') }}/plugins/%40simonwep/pickr/themes/nano.min.css">

    <!-- Main CSS -->
    <link rel="stylesheet" href="{{ asset('Backend/assets') }}/css/style.css">


    <!-- ✅ CKEditor CDN -->
    <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>

    <!-- SweetAlert2 CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Global toast config (top-right, orange bg, white text)
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end', // top-right
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true,
            background: '#ff7a00', // orange background
            color: '#ffffff', // white text
            iconColor: '#ffffff', // white icon
            didOpen: (toast) => {
                // pause on hover
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        // helper: call Toast.fire from anywhere
        function toast(title = 'Done', icon = 'success') {
            Toast.fire({
                title,
                icon
            });
        }

        // OPTIONAL: different colored toasts (if kabhi zarurat ho)
        // Is request me aap ne orange hi mangi hai, isliye default orange rakha hai.
        // Example below shows how to temporarily override colors.
        /*
        function toastWarn(title='Heads up!') {
          Toast.fire({
            title,
            icon: 'warning',
            background: '#ff7a00',
            color: '#fff',
            iconColor: '#fff'
          });
        }
        */
    </script>


</head>

<body>

    {{-- <div id="global-loader">
		<div class="page-loader"></div>
	</div> --}}

    <!-- Main Wrapper -->
    <div class="main-wrapper">

        <!-- Header -->
        <div class="header">
            <div class="main-header">

                <div class="header-left">
                    <a href="index.html" class="logo">
                        <img src="{{ asset('Backend/assets') }}/img/logo.svg" alt="Logo">
                    </a>
                    <a href="index.html" class="dark-logo">
                        <img src="{{ asset('Backend/assets') }}/img/logo-white.svg" alt="Logo">
                    </a>
                </div>

                <a id="mobile_btn" class="mobile_btn" href="#sidebar">
                    <span class="bar-icon">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </a>

                <div class="header-user">
                    <div class="nav user-menu nav-list">

                        <div class="me-auto d-flex align-items-center" id="header-search">
                            <a id="toggle_btn" href="javascript:void(0);" class="btn btn-menubar me-1">
                                <i class="ti ti-arrow-bar-to-left"></i>
                            </a>
                            <!-- Search -->
                            <div class="input-group input-group-flat d-inline-flex me-1">
                                <h3> <span class="text-primary">M</span>y <span class="text-primary">M</span>art - <span
                                        class="text-primary">S</span>uper <span class="text-primary">M</span>arket</h3>
                            </div>

                        </div>



                        <div class="d-flex align-items-center">
                            <div class="me-1">
                                <a href="#" class="btn btn-menubar btnFullscreen">
                                    <i class="ti ti-maximize"></i>
                                </a>
                            </div>

                            <div class="dropdown profile-dropdown">
                                <a href="javascript:void(0);" class="dropdown-toggle d-flex align-items-center"
                                    data-bs-toggle="dropdown">
                                    <span class="avatar avatar-sm online">
                                        <img src="{{ asset('Backend/assets') }}/img/profiles/avatar-12.jpg"
                                            alt="Img" class="img-fluid rounded-circle">
                                    </span>
                                </a>
                                <div class="dropdown-menu shadow-none">
                                    <div class="card mb-0">
                                        <div class="card-header">
                                            <div class="d-flex align-items-center">
                                                <span class="avatar avatar-lg me-2 avatar-rounded">
                                                    <img src="{{ asset('Backend/assets') }}/img/profiles/avatar-12.jpg"
                                                        alt="img">
                                                </span>
                                                <div>
                                                    <h5 class="mb-0">{{ Auth::user()->name }}</h5>
                                                    <p class="fs-12 fw-medium mb-0">{{ Auth::user()->role }}</p>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <a class="dropdown-item d-inline-flex align-items-center p-0 py-2"
                                                href="{{ route('admin.profile') }}">
                                                <i class="ti ti-user-circle me-1"></i>My Profile
                                            </a>
                                            <a class="dropdown-item d-inline-flex align-items-center p-0 py-2"
                                                href="{{ route('admin.profile.setting') }}">
                                                <i class="ti ti-settings me-1"></i>Profile Settings
                                            </a>

                                        </div>
                                        <div class="card-footer">

                                            <form action="{{ route('logout') }}" method="post">
                                                @csrf
                                                <a class="dropdown-item d-inline-flex align-items-center p-0 py-2"
                                                    href="login.html">
                                                    <i class="ti ti-login me-2"></i>
                                                    <button class="bg-transparent border-0"
                                                        type="submit">Logout</button>
                                                </a>

                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>




                <!-- Mobile Menu -->
                <div class="dropdown mobile-user-menu">
                    <a href="javascript:void(0);" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
                        aria-expanded="false"><i class="fa fa-ellipsis-v"></i></a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a class="dropdown-item" href="{{ route('admin.profile') }}">My Profile</a>
                        <a class="dropdown-item" href="{{ route('admin.profile.setting') }}">Settings</a>
                        <form action="{{ route('logout') }}" method="post">
                            @csrf
                            <a class="dropdown-item d-inline-flex align-items-center p-0 py-2" href="#">
                                <i class="ti ti-login me-2"></i>
                                <button class="bg-transparent border-0" type="submit">Logout</button>
                            </a>

                        </form>

                    </div>
                </div>
                <!-- /Mobile Menu -->

            </div>

        </div>
        <!-- /Header -->

        <!-- Sidebar -->
        <div class="sidebar" id="sidebar">
            <!-- Logo -->
            <div class="sidebar-logo">
                <a href="index.html" class="logo logo-normal">
                    <img src="{{ asset('Backend/assets') }}/img/logo.svg" alt="Logo">
                </a>
                <a href="index.html" class="logo-small">
                    <img src="{{ asset('Backend/assets') }}/img/logo-small.svg" alt="Logo">
                </a>
                <a href="index.html" class="dark-logo">
                    <img src="{{ asset('Backend/assets') }}/img/logo-white.svg" alt="Logo">
                </a>
            </div>
            <!-- /Logo -->
            <div class="modern-profile p-3 pb-0">
                <div class="text-center rounded bg-light p-3 mb-4 user-profile">
                    <div class="avatar avatar-lg online mb-3">
                        <img src="{{ asset('Backend/assets') }}/img/profiles/avatar-02.jpg" alt="Img"
                            class="img-fluid rounded-circle">
                    </div>
                    <h6 class="fs-12 fw-normal mb-1">Adrian Herman</h6>
                    <p class="fs-10">System Admin</p>
                </div>
                <div class="sidebar-nav mb-3">
                    <ul class="nav nav-tabs nav-tabs-solid nav-tabs-rounded nav-justified bg-transparent"
                        role="tablist">
                        <li class="nav-item"><a class="nav-link active border-0" href="#">Menu</a></li>
                        <li class="nav-item"><a class="nav-link border-0" href="chat.html">Chats</a></li>
                        <li class="nav-item"><a class="nav-link border-0" href="email.html">Inbox</a></li>
                    </ul>
                </div>
            </div>
            <div class="sidebar-header p-3 pb-0 pt-2">
                <div class="text-center rounded bg-light p-2 mb-4 sidebar-profile d-flex align-items-center">
                    <div class="avatar avatar-md onlin">
                        <img src="{{ asset('Backend/assets') }}/img/profiles/avatar-02.jpg" alt="Img"
                            class="img-fluid rounded-circle">
                    </div>
                    <div class="text-start sidebar-profile-info ms-2">
                        <h6 class="fs-12 fw-normal mb-1">Adrian Herman</h6>
                        <p class="fs-10">System Admin</p>
                    </div>
                </div>
                <div class="input-group input-group-flat d-inline-flex mb-4">
                    <span class="input-icon-addon">
                        <i class="ti ti-search"></i>
                    </span>
                    <input type="text" class="form-control" placeholder="Search in HRMS">
                    <span class="input-group-text">
                        <kbd>CTRL + / </kbd>
                    </span>
                </div>
                <div class="d-flex align-items-center justify-content-between menu-item mb-3">
                    <div class="me-3">
                        <a href="calendar.html" class="btn btn-menubar">
                            <i class="ti ti-layout-grid-remove"></i>
                        </a>
                    </div>
                    <div class="me-3">
                        <a href="chat.html" class="btn btn-menubar position-relative">
                            <i class="ti ti-brand-hipchat"></i>
                            <span
                                class="badge bg-info rounded-pill d-flex align-items-center justify-content-center header-badge">5</span>
                        </a>
                    </div>
                    <div class="me-3 notification-item">
                        <a href="activity.html" class="btn btn-menubar position-relative me-1">
                            <i class="ti ti-bell"></i>
                            <span class="notification-status-dot"></span>
                        </a>
                    </div>
                    <div class="me-0">
                        <a href="email.html" class="btn btn-menubar">
                            <i class="ti ti-message"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{--    main sidebar start here  ......................... --}}

            <div class="sidebar-inner slimscroll">
                <div id="sidebar-menu" class="sidebar-menu">
                    <ul>
                        <li class="menu-title"><span>MAIN MENU</span></li>
                        <li>
                            <ul>

                                <li>
                                    <a href="{{ route('admin.dashboard') }}" class="active">
                                        <i class="ti ti-smart-home"></i><span>Dashboard</span>
                                        <span class="badge badge-danger fs-10 fw-medium text-white p-1">Hot</span>
                                    </a>
                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-settings"></i><span>Settings</span>
                                        <span class="menu-arrow"></span>
                                    </a>
                                    <ul>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);">General Settings<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="{{ route('admin.profile.setting') }}">Profile</a></li>
                                                <li><a href="{{ route('admin.security.settings') }}">Security</a></li>
                                                <li><a
                                                        href="{{ route('admin.notification.settings') }}">Notifications</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);">Website Settings<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="{{ route('admin.business.settings') }}">Business
                                                        Settings</a></li>
                                                <li><a href="{{ route('admin.seo.settings') }}">SEO Settings</a></li>
                                                <li><a
                                                        href="{{ route('admin.authentication.settings') }}">Authentication</a>
                                                </li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);">App Settings<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="{{ route('admin.salary.settings') }}">Salary Settings</a>
                                                </li>
                                                <li><a href="{{ route('admin.approval.settings') }}">Approval
                                                        Settings</a></li>
                                                <li><a href="{{ route('admin.invoice.settings') }}">Invoice
                                                        Settings</a></li>

                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);">System Settings<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="{{ route('admin.email.settings') }}">Email Settings</a>
                                                </li>
                                                <li><a href="{{ route('admin.email.template') }}">Email Templates</a>
                                                </li>
                                                <li><a href="{{ route('admin.sms.settings') }}">SMS Settings</a></li>
                                                <li><a href="{{ route('admin.sms.template') }}">SMS Templates</a></li>
                                                <li><a href="{{ route('admin.otp.settings') }}">OTP Setting</a></li>
                                                <li><a href="{{ route('admin.maintenance.mode') }}">Maintenance
                                                        Mode</a></li>
                                            </ul>
                                        </li>
                                        <li class="submenu submenu-two">
                                            <a href="javascript:void(0);">Financial Settings<span
                                                    class="menu-arrow inside-submenu"></span></a>
                                            <ul>
                                                <li><a href="#">Payment Gateways</a></li>
                                                <li><a href="#">Tax Rate</a></li>
                                                <li><a href="#">Currencies</a></li>
                                            </ul>
                                        </li>
                                    </ul>
                                </li>


                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-settings"></i><span>Category</span>
                                        <span class="menu-arrow"></span>
                                    </a>

                                    <ul>
                                        <li><a href="{{ route('api.category.create') }}">Add New</a></li>
                                        <li><a href="{{ route('api.category.index') }}">View All</a></li>

                                    </ul>

                                </li>

                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-settings"></i><span>Products</span>
                                        <span class="menu-arrow"></span>
                                    </a>

                                    <ul>
                                        <li><a href="{{ route('api.product.create') }}">Add New</a></li>
                                        <li><a href="{{ route('api.product.index') }}">View All</a></li>

                                    </ul>

                                </li>

                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-settings"></i><span>Offers</span>
                                        <span class="menu-arrow"></span>
                                    </a>

                                    <ul>
                                        <li><a href="{{ route('api.offers.create') }}">Add New</a></li>
                                        <li><a href="{{ route('api.offers.index') }}">View All</a></li>

                                    </ul>

                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-settings"></i><span>Rewards</span>
                                        <span class="menu-arrow"></span>
                                    </a>

                                    <ul>
                                        <li><a href="{{ route('api.rewards.index') }}">Manage Rewards</a></li>
                                 
                                    </ul>

                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-settings"></i><span>Users</span>
                                        <span class="menu-arrow"></span>
                                    </a>

                                    <ul>
                                        <li><a href="{{ route('admin.users.index') }}">View Users</a></li>
                                        <li><a href="{{ route('admin.profile.setting') }}">View All</a></li>

                                    </ul>

                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-settings"></i><span>Products</span>
                                        <span class="menu-arrow"></span>
                                    </a>

                                    <ul>
                                        <li><a href="{{ route('admin.profile.setting') }}">Add New</a></li>
                                        <li><a href="{{ route('admin.profile.setting') }}">View All</a></li>

                                    </ul>

                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-settings"></i><span>Products</span>
                                        <span class="menu-arrow"></span>
                                    </a>

                                    <ul>
                                        <li><a href="{{ route('admin.profile.setting') }}">Add New</a></li>
                                        <li><a href="{{ route('admin.profile.setting') }}">View All</a></li>

                                    </ul>

                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-settings"></i><span>Products</span>
                                        <span class="menu-arrow"></span>
                                    </a>

                                    <ul>
                                        <li><a href="{{ route('admin.profile.setting') }}">Add New</a></li>
                                        <li><a href="{{ route('admin.profile.setting') }}">View All</a></li>

                                    </ul>

                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-settings"></i><span>Products</span>
                                        <span class="menu-arrow"></span>
                                    </a>

                                    <ul>
                                        <li><a href="{{ route('admin.profile.setting') }}">Add New</a></li>
                                        <li><a href="{{ route('admin.profile.setting') }}">View All</a></li>

                                    </ul>

                                </li>
                                <li class="submenu">
                                    <a href="javascript:void(0);">
                                        <i class="ti ti-settings"></i><span>Products</span>
                                        <span class="menu-arrow"></span>
                                    </a>

                                    <ul>
                                        <li><a href="{{ route('admin.profile.setting') }}">Add New</a></li>
                                        <li><a href="{{ route('admin.profile.setting') }}">View All</a></li>

                                    </ul>

                                </li>



                            </ul>
                        </li>


                    </ul>
                </div>
            </div>
        </div>
        <!-- /Sidebar -->
