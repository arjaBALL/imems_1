<!-- Sidebar -->
<div id="sidebar">
    <div class="d-flex justify-content-end align-items-center px-4 py-2 ">
        <button class="toggle-btn" id="toggleSidebar"><i class="fas fa-bars"></i></button>
    </div>
    <div class="d-flex justify-content-center align-items-center">
        <img src="<?= base_url('public/logo.png') ?>" class="rounded-circle float-start " style="width: 65px" alt="">

    </div>
    <div class="d-flex justify-content-center">
        <div class="fs-5 fw-bold">IMEMS</div>
    </div>
    <nav class="nav flex-column mt-3 px-2">
        <?php if ($this->session->userdata('role_id') == 2): ?>
        <a class="nav-link mb-2" href="<?= site_url('admin_dashboard') ?>">
            <i class="fa-solid fa-pager"></i><span>Dashboard</span>
        </a>
        <?php else: ?>
        <a class="nav-link mb-2" href="<?= site_url('dashboard') ?>">
            <i class="fa-solid fa-pager"></i><span>Dashboard</span>
        </a>
        <?php endif; ?>
        <?php if ($this->session->userdata('role_id') == 1): ?>
        <div class="dropdown">
            <a class="btn btn-dark dropdown-toggle w-100 text-start" href="#" role="button" data-bs-toggle="dropdown">
                <i class="fa-solid fa-calendar-days"></i><span> Daily Reports</span>
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="<?= site_url('daily_report') ?>">Create Daily Report</a></li>
                <!-- <li><a class="dropdown-item" href="#">List of Daily Reports</a></li> -->
            </ul>
        </div>

        <div class="dropdown mt-2">
            <a class="btn btn-dark dropdown-toggle w-100 text-start" href="#" role="button" data-bs-toggle="dropdown">
                <i class="fa-solid fa-file"></i><span> Shift Reports</span>
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="<?= site_url('shifts')?>">Create Shift Report</a></li>
                <!-- <li><a class="dropdown-item" href="#">List of Shift Reports</a></li> -->
            </ul>
        </div>
        <?php endif; ?>

        <div class="dropdown mt-2">
            <a class="btn btn-dark dropdown-toggle w-100 text-start" href="#" role="button" data-bs-toggle="dropdown">
                <i class="fa-solid fa-gears"></i><span> File Maintenance</span>
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="<?= site_url('vessels') ?>">Vessels Entry</a></li>
                <?php if ($this->session->userdata('role_id') == 2): ?>
                <li><a class="dropdown-item" href="#">Location Entry</a></li>
                <li><a class="dropdown-item" href="<?= site_url('user')?>">User Account Entry</a></li>
                <?php endif; ?>
            </ul>
        </div>

        <a class="nav-link mt-2" href="<?= site_url('Auth/logout')?>"><i
                class="fas fa-sign-out-alt"></i><span>Logout</span></a>
    </nav>
</div>