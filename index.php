<?php

require_once __DIR__ . '/includes/bootstrap.php';

if (empty($_SESSION['user_id'])) {
    redirect('login.php');
}

redirect('dashboard.php');
