<?php
require "auth.php";
require "csrf.php";
require "database.php";

requireLogin();

try {
    $sql = "SELECT * FROM posts ORDER BY created_at DESC, id DESC";
    $stmt = $pdo->query($sql);

    $posts = $stmt->fetchAll();

} catch (PDOException $e) {
    http_response_code(500);
    exit("Data gagal ditampilkan. Silakan coba lagi.");
}

$isAdmin = ($_SESSION["role"] ?? "") === "admin";
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Catatan</title>
</head>

<body>

    <div>
        <p>
            Login sebagai: <strong><?= htmlspecialchars($_SESSION["name"], ENT_QUOTES, "UTF-8") ?></strong>
            (Role: <strong><?= htmlspecialchars($_SESSION["role"], ENT_QUOTES, "UTF-8") ?></strong>)
        </p>

        <form method="post" action="logout.php">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, "UTF-8") ?>">
            <button type="submit">Logout</button>
        </form>
    </div>

    <h1>Manajemen Data Catatan</h1>

    <p>
        <a href="create.php">Tambah Catatan</a>
    </p>

    <?php if (isset($_GET["status"]) && $_GET["status"] === "success"): ?>
        <p>Catatan berhasil disimpan.</p>
    <?php endif; ?>

    <?php if (isset($_GET["status"]) && $_GET["status"] === "updated"): ?>
        <p>Catatan berhasil diperbarui.</p>
    <?php endif; ?>

    <?php if (isset($_GET["status"]) && $_GET["status"] === "deleted"): ?>
        <p>Catatan berhasil dihapus.</p>
    <?php endif; ?>

    <?php if ($posts === []): ?>

        <p>Belum ada catatan. Silakan tambahkan catatan baru.</p>

    <?php else: ?>

        <table border="1" cellpadding="8" cellspacing="0">

            <thead>
                <tr>
                    <th>No.</th>
                    <th>Judul</th>
                    <th>Isi Catatan</th>
                    <th>Tanggal Dibuat</th>
                    <?php if ($isAdmin): ?>
                        <th>Aksi</th>
                    <?php endif; ?>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($posts as $index => $post): ?>

                    <tr>
                        <td><?= $index + 1 ?></td>

                        <td>
                            <?= htmlspecialchars($post["title"], ENT_QUOTES, "UTF-8") ?>
                        </td>

                        <td>
                            <?= nl2br(htmlspecialchars($post["content"], ENT_QUOTES, "UTF-8")) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($post["created_at"], ENT_QUOTES, "UTF-8") ?>
                        </td>

                        <?php if ($isAdmin): ?>
                            <td>
                                <a href="edit.php?id=<?= (int) $post["id"] ?>">Edit</a>

                                <form method="post" action="delete.php">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, "UTF-8") ?>">
                                    <input type="hidden" name="id" value="<?= (int) $post["id"] ?>">
                                    <button type="submit">Hapus</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

</body>

</html>
