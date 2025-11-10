<?php
// edit.php
include 'db.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) { header('Location: index.php'); exit; }
$id = (int)$_GET['id'];

$res = mysqli_query($conn, "SELECT * FROM books WHERE id=$id");
if (mysqli_num_rows($res) == 0) { header('Location: index.php'); exit; }
$book = mysqli_fetch_assoc($res);

$errors = [];
if (isset($_POST['submit'])) {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $year = !empty($_POST['year']) ? (int)$_POST['year'] : null;
    $description = trim($_POST['description'] ?? '');

    if ($title === '') $errors[] = 'Judul harus diisi.';
    if ($author === '') $errors[] = 'Penulis harus diisi.';

    $cover_name = $book['cover']; // default tetap yang lama
    if (isset($_FILES['cover']) && $_FILES['cover']['error'] !== UPLOAD_ERR_NO_FILE) {
        $file = $_FILES['cover'];
        $allowed = ['image/jpeg','image/png','image/gif'];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Upload cover gagal.';
        } elseif (!in_array(mime_content_type($file['tmp_name']), $allowed)) {
            $errors[] = 'Tipe file tidak diperbolehkan (jpg, png, gif).';
        } else {
            $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
            $cover_name = uniqid('cover_') . '.' . $ext;
            $target = __DIR__ . '/uploads/' . $cover_name;
            if (!move_uploaded_file($file['tmp_name'], $target)) {
                $errors[] = 'Gagal memindahkan file.';
            } else {
                if ($book['cover'] && file_exists(__DIR__.'/uploads/'.$book['cover'])) {
                    @unlink(__DIR__.'/uploads/'.$book['cover']);
                }
            }
        }
    }

    if (empty($errors)) {
        $t = mysqli_real_escape_string($conn, $title);
        $a = mysqli_real_escape_string($conn, $author);
        $d = mysqli_real_escape_string($conn, $description);
        $y = $year ? "'" . mysqli_real_escape_string($conn, (string)$year) . "'" : "NULL";
        $c = $cover_name ? "'" . mysqli_real_escape_string($conn, $cover_name) . "'" : "NULL";

        $sql = "UPDATE books SET title='$t', author='$a', year=$y, cover=$c, description='$d' WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            header('Location: index.php');
            exit;
        } else {
            $errors[] = 'DB Error: ' . mysqli_error($conn);
        }
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Edit Buku</title></head>
<body>
  <h1>Edit Buku</h1>
  <?php if (!empty($errors)): ?>
    <ul style="color:red"><?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    Judul:<br><input type="text" name="title" value="<?php echo htmlspecialchars($book['title']); ?>"><br><br>
    Penulis:<br><input type="text" name="author" value="<?php echo htmlspecialchars($book['author']); ?>"><br><br>
    Tahun:<br><input type="number" name="year" min="1900" max="2100" value="<?php echo htmlspecialchars($book['year']); ?>"><br><br>
    Cover saat ini:<br>
    <?php if ($book['cover']): ?><img src="uploads/<?php echo htmlspecialchars($book['cover']); ?>" width="120"><?php else: echo '-'; endif; ?><br><br>
    Ganti Cover (kosongkan jika tidak ingin ganti):<br><input type="file" name="cover"><br><br>
    Deskripsi:<br><textarea name="description"><?php echo htmlspecialchars($book['description']); ?></textarea><br><br>
    <button type="submit" name="submit">Update</button>
  </form>

  <p><a href="index.php">Kembali</a></p>
</body>
</html>
