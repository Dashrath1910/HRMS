<div class="sidebar" id="sidebar">
    <!-- Logo -->
    <div class="sidebar-logo">
        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/index" class="logo logo-normal">
            <img src="{{ asset('img/Provwaves_Logo.png') }}" alt="Logo">
        </a>
    </div>
    <!-- /Logo -->
    <div class="slimScrollDiv" style="position: relative; overflow: hidden; width: 100%; height: 917px;">
        <div class="sidebar-inner slimscroll" style="overflow: hidden; width: 100%; height: 885px;">
            <div id="sidebar-menu" class="sidebar-menu">
                <ul>
                    <li class="menu-title"><span>MAIN MENU</span></li>
                    <li>
                        <ul>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="active subdrop">
                                    <i class="fa-solid fa-gauge"></i>
                                    <span>Dashboard</span>

                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li>
                                        <a href="/" class="active">Admin Dashboard</a>
                                    </li>

                                </ul>
                            </li>
                        </ul>
                    </li>

                    <li class="menu-title"><span>HRM</span></li>
                    <li>
                        <ul>
                            <li class="submenu">
                                <a href="javascript:void(0);" class="">
                                    <i class="fa-solid fa-user"></i><span>Employees</span>
                                    <span class="menu-arrow"></span>
                                </a>
                                <ul>
                                    <li>
                                        <a href="/employees" class="">Employee Lists</a>
                                    </li>
                                    <li>
                                        <a href="javascript:void(0);" class="">Employee Birthday</a>
                                </ul>
                            </li>
                            <li>
                            <li class="">
                                <a href="/holidays">
                                    <i class="fa-solid fa-calendar-days"></i>
                                    <span>Holidays</span>
                                </a>
                            </li>


                    </li>
                    <li class="">
                        <a href="/probation-management">
                            <i class="fa-sharp fa-solid fa-hourglass-start"></i><span>Probation Management</span>
                            <span class="badge badge-danger fs-10 fw-medium text-white p-1">New</span>
                        </a>
                    </li>

                    <li class="{{ request()->routeIs('admin.attendance') ? 'active' : '' }}">
                        <a href="{{ route('admin.attendance') }}">
                            <i class="fa-sharp fa-solid fa-user-clock"></i>
                            <span>Attendance</span>
                        </a>
                    </li>

                    {{-- <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leaves"
                        class="">Leaves (Admin)</a>
                    </li>
                    <li>
                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leaves-employee"
                            class="">Leave (Employee)</a>
                    </li>
                    <li>
                        <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/leave-settings"
                            class="">Leave Settings</a>
                    </li>
                </ul>
                </li>
                <li>
                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/attendance-admin"
                        class="">Attendance (Admin)</a>
                </li>
                <li>
                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/attendance-employee"
                        class="">Attendance (Employee)</a>
                </li>
                <li>
                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/timesheets"
                        class="">Timesheets</a>
                </li>
                <li>
                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/schedule-timing"
                        class="">Shift &amp; Schedule</a>
                </li>
                <li>
                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/overtime"
                        class="">Overtime</a>
                </li>
                </ul>
                </li> --}}


                </ul>
                </li>
                <li class="menu-title"><span>RECRUITMENT</span></li>
                <li>
                    <ul>
                        <li class="submenu">
                            <a href="javascript:void(0);" class="">
                                <i class="ti ti-cash"></i><span>Payroll</span>
                                <span class="menu-arrow"></span>
                            </a>
                            <ul>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/employee-salary"
                                        class="">Employee Salary</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payslip"
                                        class="">Payslip</a>
                                </li>
                                <li>
                                    <a href="https://smarthr.dreamstechnologies.com/laravel/template/public/payroll"
                                        class="">Payroll Items</a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </li>
                </ul>
            </div>
        </div>
        <div class="slimScrollBar"
            style="background: #cccccc; width: 7px; position: absolute; top: 0px; opacity: 0.4; display: none; border-radius: 7px; z-index: 99; right: 1px; height: 945px;">
        </div>
        <div class="slimScrollRail"
            style="
              width: 7px;
              height: 100%;
              position: absolute;
              top: 0px;
              display: none;
              border-radius: 7px;
              background: #333333;
              opacity: 0.2;
              z-index: 90;
              right: 1px;">
        </div>
    </div>
</div>
<script>
    document.querySelectorAll('a[href]').forEach(a => {
        a.addEventListener('click', function(e) {
            if (this.getAttribute('href') !== '#') {
                window.location.href = this.href;
            }
        });
    });
</script>
