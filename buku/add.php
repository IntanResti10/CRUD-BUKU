<?php
// add.php
include 'db.php';

$errors = [];
if (isset($_POST['submit'])) {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $year = !empty($_POST['year']) ? (int)$_POST['year'] : null;
    $description = trim($_POST['description'] ?? '');

    if ($title === '') $errors[] = 'Judul harus diisi.';
    if ($author === '') $errors[] = 'Penulis harus diisi.';

    $cover_name = null;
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
            }
        }
    }

    if (empty($errors)) {
        $t = mysqli_real_escape_string($conn, $title);
        $a = mysqli_real_escape_string($conn, $author);
        $d = mysqli_real_escape_string($conn, $description);
        $y = $year ? "'" . mysqli_real_escape_string($conn, (string)$year) . "'" : "NULL";
        $c = $cover_name ? "'" . mysqli_real_escape_string($conn, $cover_name) . "'" : "NULL";

        $sql = "INSERT INTO books (title, author, year, cover, description) VALUES ('$t', '$a', $y, $c, '$d')";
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
<head><meta charset="utf-8"><title>Tambah Buku</title></head>
<body>
  <h1>Tambah Buku</h1>
  <?php if (!empty($errors)): ?>
    <ul style="color:red"><?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?></ul>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    Judul:<br><input type="text" name="title" value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>"><br><br>
    Penulis:<br><input type="text" name="author" value="<?php echo htmlspecialchars($_POST['author'] ?? ''); ?>"><br><br>
    Tahun:<br><input type="number" name="year" min="1900" max="2100" value="<?php echo htmlspecialchars($_POST['year'] ?? ''); ?>"><br><br>
    Cover (jpg/png/gif):<br><input type="file" name="cover"><br><br>
    Deskripsi:<br><textarea name="description"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea><br><br>
    <button type="submit" name="submit">Simpan</button>
  </form>

  <p><a href="index.php">Kembali</a></p>
</body>
</html>
