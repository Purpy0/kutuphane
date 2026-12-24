<?php
require_once "ayarlar.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['yazar_ekle'])) {
        $ad = trim($_POST['ad_soyad']);
        if ($ad !== '') {
            $ekle = $db->prepare("INSERT INTO yazarlar (ad_soyad) VALUES (?)");
            $ekle->execute([$ad]);
        }
    } else {
        $baslik = trim($_POST['baslik']);
        $yazar_id = (int)$_POST['yazar_id'];
        $yil = (int)$_POST['yayin_yili'];
        $sayfa = (int)$_POST['sayfa_sayisi'];

        $ekle = $db->prepare("INSERT INTO kitaplar (yazar_id, baslik, yayin_yili, sayfa_sayisi) VALUES (?, ?, ?, ?)");
        $ekle->execute([$yazar_id, $baslik, $yil, $sayfa]);
        header("Location: index.php");
        exit;
    }
}

$yazarlar = $db->query("SELECT * FROM yazarlar ORDER BY ad_soyad ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kitap Ekle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 650px;">
    <h3 class="mb-3">Yeni Kitap Ekle</h3>
    <form method="POST" class="card p-4 shadow-sm mb-4">
        <div class="mb-3">
            <label class="form-label">Kitap Adı</label>
            <input type="text" name="baslik" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Yazar</label>
            <select name="yazar_id" class="form-select" required>
                <?php foreach ($yazarlar as $y): ?>
                    <option value="<?= (int)$y['id'] ?>"><?= htmlspecialchars($y['ad_soyad']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="row g-2 mb-3">
            <div class="col">
                <label class="form-label">Yayın Yılı</label>
                <input type="number" name="yayin_yili" class="form-control" required>
            </div>
            <div class="col">
                <label class="form-label">Sayfa Sayısı</label>
                <input type="number" name="sayfa_sayisi" class="form-control" required>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">Kaydet</button>
            <a href="index.php" class="btn btn-secondary">Vazgeç</a>
        </div>
    </form>

    <h5 class="mb-2">Hızlı Yazar Ekle</h5>
    <form method="POST" class="card p-3 shadow-sm d-flex flex-row gap-2">
        <input type="text" name="ad_soyad" class="form-control" placeholder="Yazar Adı Soyadı" required>
        <button type="submit" name="yazar_ekle" class="btn btn-dark text-nowrap">Yazar Ekle</button>
    </form>
</div>
</body>
</html>