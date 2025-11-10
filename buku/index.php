<?php
// index.php
include 'db.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$limit = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

$search_esc = mysqli_real_escape_string($conn, $search);
$where = '';
if ($search_esc !== '') {
    $where = "WHERE title LIKE '%$search_esc%' OR author LIKE '%$search_esc%'";
}

// count
$countSql = "SELECT COUNT(*) AS total FROM books $where";
$countRes = mysqli_query($conn, $countSql);
$countRow = mysqli_fetch_assoc($countRes);
$total = (int)$countRow['total'];
$pages = ($total > 0) ? ceil($total / $limit) : 1;

// fetch
$sql = "SELECT * FROM books $where ORDER BY created_at DESC LIMIT $start, $limit";
$res = mysqli_query($conn, $sql);
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Daftar Buku</title>
  <style>
    body{font-family:Arial, sans-serif; max-width:900px;margin:20px auto}
    table{border-collapse:collapse;width:100%}
    th,td{border:1px solid #ddd;padding:8px}
    th{background:#f4f4f4}
    img{max-width:80px;height:auto}
    .actions a{margin-right:8px}
    .pagination a{margin-right:6px}
  </style>
</head>
<body>
  <h1>Daftar Buku</h1>

  <form method="GET" style="margin-bottom:12px">
    <input type="text" name="search" placeholder="Cari judul atau penulis..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Cari</button>
    <a href="add.php" style="margin-left:12px">+ Tambah Buku</a>
  </form>

  <table>
    <tr>
      <th>ID</th>
      <th>Cover</th>
      <th>Judul</th>
      <th>Penulis</th>
      <th>Tahun</th>
      <th>Aksi</th>
    </tr>

    <?php if (mysqli_num_rows($res) == 0): ?>
      <tr><td colspan="6" style="text-align:center">Belum ada data.</td></tr>
    <?php else: ?>
      <?php while ($row = mysqli_fetch_assoc($res)): ?>
        <tr>
          <td><?php echo $row['id']; ?></td>
          <td><?php echo $row['cover'] ? '<img src="uploads/' . htmlspecialchars($row['cover']) . '" alt="cover">' : '-'; ?></td>
          <td><?php echo htmlspecialchars($row['title']); ?></td>
          <td><?php echo htmlspecialchars($row['author']); ?></td>
          <td><?php echo htmlspecialchars($row['year']); ?></td>
          <td class="actions">
            <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a> |
            <a href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Hapus buku ini?');">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php endif; ?>
  </table>

  <div class="pagination" style="margin-top:12px">
    <?php
      // build base query for page links (keep search)
      for ($i = 1; $i <= $pages; $i++) {
          $q = http_build_query(['page'=>$i, 'search'=>$search]);
          if ($i == $page) {
              echo "<strong>$i</strong> ";
          } else {
              echo "<a href=\"?{$q}\">$i</a> ";
          }
      }
    ?>
  </div>

</body>
</html>
