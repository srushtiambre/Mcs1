<?php
// config/config.php

// App config
define('BASE_URL', 'http://localhost/college-hall-booking-system/');
define('APP_NAME', 'College Hall Booking System');

// Session settings (MUST be before session_start)
// ini_set('session.cookie_httponly', 1);
// ini_set('session.use_only_cookies', 1);

// Start session safely (ONLY ONCE)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Timezone
date_default_timezone_set('Asia/Kolkata');
