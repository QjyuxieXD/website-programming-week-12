<?php
function csrfToken(): string
{
    if (!isset($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    return $_SESSION["csrf_token"];
}

function verifyCsrfToken(string $token): void
{
    $expected = $_SESSION["csrf_token"] ?? "";

    if ($expected === "" || !hash_equals($expected, $token)) {
        http_response_code(403);
        exit("Request tidak valid.");
    }
}
