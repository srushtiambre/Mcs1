<?php
if (session_status() === PHP_SESSION_NONE) {
     session_start();
}
$role = $_SESSION['role'] ?? 'guest';
?>
<!-- Sidebar -->
<div class="col-md-3 col-lg-2 d-md-block bg-light sidebar collapse show" id="sidebarMenu">
    <div class="position-sticky pt-3">
        <ul class="nav flex-column">

            <?php if($role === 'admin'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>admin/dashboard.php">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>admin/halls.php">
                        Manage Halls
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>admin/bookings.php">
                        Booking Requests
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>admin/users.php">
                        Manage Users
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>admin/reports.php">
                        Reports
                    </a>
                </li>

            <?php elseif($role === 'user'): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>user/index.php">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>user/halls.php">
                        View Halls
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>user/book.php">
                        Book Hall
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>user/history.php">
                        Booking History
                    </a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>auth/login.php">
                        Login
                    </a>
                </li>
            <?php endif; ?>

        </ul>
    </div>
</div>

<!-- Main content column starts in each page as:
<div class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    ...page content...
</div>
-->
