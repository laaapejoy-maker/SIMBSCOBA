<?php
require 'function.php';
if (!is_logged_in()) { header("Location: login.php"); exit; }
if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    hapus_buku($id);
}
header("Location: index.php");
exit;