<?php
// delete.php
include 'db.php';
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) { header('Location: index.php'); exit; }
$id = (int)$_GET['id'];

$res = mysqli_query($conn, "SELECT cover FROM books WHERE id=$id");
if (mysqli_num_rows($res)) {
    $r = mysqli_fetch_assoc($res);
    if ($r['cover'] && file_exists(__DIR__.'/uploads/'.$r['cover'])) {
        @unlink(__DIR__.'/uploads/'.$r['cover']);
    }
    mysqli_query($conn, "DELETE FROM books WHERE id=$id");
}
header('Location: index.php');
exit;
