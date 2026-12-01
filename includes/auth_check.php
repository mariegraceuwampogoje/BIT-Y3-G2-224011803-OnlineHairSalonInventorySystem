<?php

function requireAuth(): void
{
    if (empty($_SESSION['user_id'])) {
        redirect('login.php');
    }
}

function requireAdmin(): void
{
    requireAuth();

    if (($_SESSION['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Administrator access required.');
    }
}
