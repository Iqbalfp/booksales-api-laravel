<!DOCTYPE html>
<html>
<head>
    <title>Data Author</title>
</head>
<body>
    <h2>Daftar Penulis Buku</h2>
    <a href="/genres">Lihat Genre</a>
    <table border="1" cellpadding="8">
        <tr><th>ID</th><th>Nama</th><th>Foto</th><th>Bio</th></tr>
        <?php foreach ($authors as $author): ?>
        <tr>
            <td><?= $author['id'] ?></td>
            <td><?= $author['name'] ?></td>
            <td><img src="images/<?= $author['photo'] ?>" width="70"></td>
            <td><?= $author['bio'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
