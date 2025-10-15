<!DOCTYPE html>
<html>
<head>
    <title>Data Genre</title>
</head>
<body>
    <h2>Daftar Genre Buku</h2>
    <a href="/authors">Lihat Author</a>
    <table border="1" cellpadding="8">
        <tr><th>ID</th><th>Nama Genre</th><th>Deskripsi</th></tr>
        <?php foreach ($genres as $genre): ?>
        <tr>
            <td><?= $genre['id'] ?></td>
            <td><?= $genre['name'] ?></td>
            <td><?= $genre['description'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
