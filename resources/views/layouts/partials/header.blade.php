<div class="header">
    <div class="main-header">
        <div class="header-left">
            <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/index" class="logo">
                <img src="{{ asset('img/Provwaves_Logo.png') }}" alt="Logo">
            </a>

        </div>

        <a id="mobile_btn" class="mobile_btn"
            href="https://smarthr.dreamstechnologies.com/laravel/template/public/index#sidebar">
            <span class="bar-icon">
                <span></span>
                <span></span>
                <span></span>
            </span>
        </a>

        <div class="header-user">
            <div class="nav user-menu nav-list">
                <div class="me-auto d-flex align-items-center" id="header-search">
                    <!-- Search -->
                    <div class="input-group input-group-flat d-inline-flex me-1">
                        <span class="input-icon-addon">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </span>
                        <input type="text" class="form-control" placeholder="Search in HRMS" fdprocessedid="hc2ear">
                    </div>
                    <!-- /Search -->

                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/profile-settings"
                        class="btn btn-menubar">
                        <i class="fa-solid fa-gear"></i>
                    </a>
                </div>

                <div class="d-flex align-items-center">




                    <div class="dropdown profile-dropdown">
                        <a href="javascript:void(0);" class="dropdown-toggle d-flex align-items-center"
                            data-bs-toggle="dropdown">
                            <span class="avatar avatar-sm online">
                                <img src="{{ asset('img/Provwaves_Logo.png') }}" alt="Img"
                                    class="img-fluid rounded-circle">
                            </span>
                        </a>
                        <div class="dropdown-menu shadow-none">
                            <div class="card mb-0">
                                <div class="card-header">
                                    <div class="d-flex align-items-center">
                                        <span class="avatar avatar-lg me-2 avatar-rounded">
                                            <img src="{{ asset('img/Provwaves_Logo.png') }}" alt="img">
                                        </span>
                                        <div>
                                            <h5 class="mb-0">Pro-Wave Technologies</h5>
                                            <p class="fs-12 fw-medium mb-0">
                                                admin@test.com
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <a class="dropdown-item d-inline-flex align-items-center p-0 py-2"
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/profile">
                                        <i class="fa-sharp fa-solid fa-circle-user"></i>My Profile
                                    </a>
                                    <a href="{{ route('password.form') }}" class="ddropdown-item d-inline-flex align-items-center p-0 py-2">
                                       <i class="fa-duotone fa-solid fa-key"></i>Change Password
                                    </a>

                                    {{-- <a class="dropdown-item d-inline-flex align-items-center p-0 py-2"
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/security-settings">
                                        <i class="ti ti-status-change me-1"></i>Status
                                    </a> --}}
                                    {{-- <a class="dropdown-item d-inline-flex align-items-center p-0 py-2"
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/profile-settings">
                                        <i class="ti ti-circle-arrow-up me-1"></i>My Account
                                    </a>
                                    <a class="dropdown-item d-inline-flex align-items-center p-0 py-2"
                                        href="https://smarthr.dreamstechnologies.com/laravel/template/public/knowledgebase">
                                        <i class="ti ti-question-mark me-1"></i>Knowledge Base
                                    </a> --}}
                                </div>
                                <div class="card-footer">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit"
                                            class="dropdown-item d-inline-flex align-items-center p-0 py-2 border-0 bg-transparent">
                                            <i class="fa-sharp fa-solid fa-arrow-left-from-bracket"></i>Logout
                                        </button>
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
                <a class="dropdown-item"
                    href="https://smarthr.dreamstechnologies.com/laravel/template/public/profile">My Profile</a>
                <a class="dropdown-item"
                    href="https://smarthr.dreamstechnologies.com/laravel/template/public/profile-settings">Settings</a>
                <a class="dropdown-item"
                    href="https://smarthr.dreamstechnologies.com/laravel/template/public/login">Logout</a>
            </div>
        </div>

    </div>
</div>
