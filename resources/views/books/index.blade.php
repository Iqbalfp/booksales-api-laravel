<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Daftar Buku</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; background: #f5f5f5; }
    table { width: 100%; border-collapse: collapse; background: white; }
    th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
    th { background: #333; color: white; }
    img { height: 60px; }
  </style>
</head>
<body>
  <h1>📚 Daftar Buku</h1>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Judul</th>
        <th>Deskripsi</th>
        <th>Harga</th>
        <th>Stok</th>
        <th>Genre</th>
        <th>Author</th>
        <th>Cover</th>
      </tr>
    </thead>
    <tbody>
      @foreach($books as $book)
      <tr>
        <td>{{ $book->id }}</td>
        <td>{{ $book->title }}</td>
        <td>{{ $book->description }}</td>
        <td>Rp {{ number_format($book->price, 0, ',', '.') }}</td>
        <td>{{ $book->stock }}</td>
        <td>{{ $book->genre->name ?? '-' }}</td>
        <td>{{ $book->author->name ?? '-' }}</td>
        <td><img src="{{ $book->cover_photo }}" alt="cover"></td>
      </tr>
      @endforeach
    </tbody>
  </table>
</body>
</html>
