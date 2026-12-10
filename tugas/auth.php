<?php
declare(strict_types=1);

session_start();

function requireLogin(): void
{
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}

function requireRole(string $role): void
{
    requireLogin();

    if (($_SESSION["role"] ?? null) !== $role) {
        http_response_code(403);
        exit("Akses ditolak.");
    }
}
