<?php
require "auth.php";
require "csrf.php";
require "database.php";

requireRole("admin");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method tidak diizinkan.");
}

verifyCsrfToken($_POST["csrf_token"] ?? "");

$id = $_POST["id"] ?? "";
$title = $_POST["title"] ?? "";
$content = $_POST["content"] ?? "";

if (!is_string($title)) {
    $title = "";
}

if (!is_string($content)) {
    $content = "";
}

$title = trim($title);
$content = trim($content);

$errors = [];

if (!is_string($id) || !ctype_digit($id) || (int) $id < 1) {
    $errors[] = "ID tidak valid.";
}

if ($title === "") {
    $errors[] = "Judul wajib diisi.";
} elseif (strlen($title) > 150) {
    $errors[] = "Judul maksimal 150 karakter.";
}

if ($content === "") {
    $errors[] = "Isi catatan wajib diisi.";
}

if ($errors !== []) {
    http_response_code(422);
    exit(implode("<br>", $errors));
}

$sql = "UPDATE posts
        SET title = :title, content = :content
        WHERE id = :id";

$stmt = $pdo->prepare($sql);

try {
    $stmt->execute([
        "title" => $title,
        "content" => $content,
        "id" => (int) $id,
    ]);

    if ($stmt->rowCount() === 0) {
        $sql = "SELECT id FROM posts WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute(["id" => (int) $id]);

        if (!$stmt->fetch()) {
            http_response_code(404);
            exit("Data tidak ditemukan.");
        }
    }

    header("Location: index.php?status=updated");
    exit;

} catch (PDOException $e) {
    if ($e->getCode() === "23000") {
        http_response_code(422);
        exit("Judul catatan sudah digunakan.");
    }

    http_response_code(500);
    exit("Data gagal diperbarui. Silakan coba lagi.");
}
