<?php
require_once "ayarlar.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $guncelle = $db->prepare("UPDATE oduncler SET iade_tarihi = ? WHERE id = ?");
    $guncelle->execute([date('Y-m-d'), $id]);
}
header("Location: index.php");
exit;