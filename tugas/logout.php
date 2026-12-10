<?php
require "auth.php";
require "csrf.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method tidak diizinkan.");
}

verifyCsrfToken($_POST["csrf_token"] ?? "");

$_SESSION = [];
session_destroy();

header("Location: login.php");
exit;
