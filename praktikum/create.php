<?php
require "auth.php";
require "csrf.php";
require "database.php";

requireLogin();

$errors = [];

$title = "";
$content = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    verifyCsrfToken($_POST["csrf_token"] ?? "");

    $title = trim($_POST["title"] ?? "");
    $content = trim($_POST["content"] ?? "");

    if ($title === "") {
        $errors[] = "Judul wajib diisi.";
    } elseif (strlen($title) > 150) {
        $errors[] = "Judul maksimal 150 karakter.";
    }

    if ($content === "") {
        $errors[] = "Isi catatan wajib diisi.";
    }

    if ($errors === []) {
        $sql = "INSERT INTO posts (title, content)
                VALUES (:title, :content)";

        $stmt = $pdo->prepare($sql);

        try {
            $stmt->execute([
                "title" => $title,
                "content" => $content,
            ]);

            header("Location: index.php?status=success");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === "23000") {
                $errors[] = "Judul catatan sudah digunakan.";
            } else {
                $errors[] = "Data gagal disimpan. Silakan coba lagi.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Catatan</title>
</head>
<body>

    <h1>Tambah Catatan</h1>

    <p>
        <a href="index.php">Kembali ke Daftar Catatan</a>
    </p>

    <?php if ($errors !== []): ?>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li>
                    <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

    <form method="post" action="create.php">

        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, "UTF-8") ?>">

        <div>
            <label for="title">Judul Catatan</label><br>
            <input
                type="text"
                id="title"
                name="title"
                maxlength="150"
                value="<?= htmlspecialchars($title, ENT_QUOTES, "UTF-8") ?>"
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
            ><?= htmlspecialchars($content, ENT_QUOTES, "UTF-8") ?></textarea>
        </div>

        <br>

        <button type="submit">Simpan Catatan</button>

    </form>

</body>
</html>
