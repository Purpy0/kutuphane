<?php
require_once "ayarlar.php";

$kitap_id = isset($_GET['kitap_id']) ? (int)$_GET['kitap_id'] : 0;
$sorgu = $db->prepare("SELECT * FROM kitaplar WHERE id = ?");
$sorgu->execute([$kitap_id]);
$kitap = $sorgu->fetch(PDO::FETCH_ASSOC);

if (!$kitap) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uye_adi = trim($_POST['uye_adi']);
    $alis_tarihi = $_POST['alis_tarihi'];

    $ekle = $db->prepare("INSERT INTO oduncler (kitap_id, uye_adi, alis_tarihi, iade_tarihi) VALUES (?, ?, ?, NULL)");
    $ekle->execute([$kitap_id, $uye_adi, $alis_tarihi]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ödünç Ver</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 500px;">
    <h3 class="mb-3">Ödünç Ver</h3>
    <form method="POST" class="card p-4 shadow-sm">
        <p class="mb-3"><strong>Kitap:</strong> <?= htmlspecialchars($kitap['baslik']) ?></p>
        <div class="mb-3">
            <label class="form-label">Üye Adı Soyadı</label>
            <input type="text" name="uye_adi" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Alış Tarihi</label>
            <input type="date" name="alis_tarihi" class="form-control" value="<?= date('Y-m-d') ?>" required>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Kaydet</button>
            <a href="index.php" class="btn btn-secondary">Vazgeç</a>
        </div>
    </form>
</div>
</body>
</html>