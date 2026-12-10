<?php
require "auth.php";
require "csrf.php";
require "database.php";

requireRole("admin");

$id = $_GET["id"] ?? "";

if (!is_string($id) || !ctype_digit($id) || (int) $id < 1) {
    http_response_code(400);
    exit("ID tidak valid.");
}

try {
    $sql = "SELECT * FROM posts WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "id" => (int) $id,
    ]);

    $post = $stmt->fetch();

} catch (PDOException $e) {
    http_response_code(500);
    exit("Data gagal ditampilkan. Silakan coba lagi.");
}

if (!$post) {
    http_response_code(404);
    exit("Data tidak ditemukan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Catatan</title>
</head>
<body>

    <h1>Edit Catatan</h1>

    <p>
        <a href="index.php">Kembali ke Daftar Catatan</a>
    </p>

    <form method="post" action="update.php">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, "UTF-8") ?>"
        >

        <input
            type="hidden"
            name="id"
            value="<?= (int) $post["id"] ?>"
        >

        <div>
            <label for="title">Judul Catatan</label><br>
            <input
                type="text"
                id="title"
                name="title"
                maxlength="150"
                value="<?= htmlspecialchars($post["title"], ENT_QUOTES, "UTF-8") ?>"
                required
            >
        </div>

        <br>

        <div>
            <label for="content">Isi Catatan</label><br>
            <textarea
                id="content"
                name="content"
                rows="5"
                required
            ><?= htmlspecialchars($post["content"], ENT_QUOTES, "UTF-8") ?></textarea>
        </div>

        <br>

        <button type="submit">Simpan Perubahan</button>

    </form>

</body>
</html>
