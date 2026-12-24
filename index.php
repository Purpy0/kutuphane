<?php
require_once "ayarlar.php";

$ara = isset($_GET['ara']) ? trim($_GET['ara']) : '';
$where = "";
$params = [];

if ($ara !== '') {
    $where = "WHERE k.baslik LIKE ? OR y.ad_soyad LIKE ?";
    $params[] = "%$ara%";
    $params[] = "%$ara%";
}

$sql = "
    SELECT k.*, y.ad_soyad,
           o.id AS odunc_id, o.uye_adi, o.alis_tarihi
    FROM kitaplar k
    JOIN yazarlar y ON y.id = k.yazar_id
    LEFT JOIN oduncler o ON o.kitap_id = k.id AND o.iade_tarihi IS NULL
    $where
    ORDER BY k.id DESC
";
$sorgu = $db->prepare($sql);
$sorgu->execute($params);
$kitaplar = $sorgu->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Kütüphane</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Kütüphane Sistemi</h2>
        <div class="d-flex gap-2">
            <a href="oduncler.php" class="btn btn-outline-dark">Ödünç Kayıtları</a>
            <a href="ekle.php" class="btn btn-primary">+ Kitap Ekle</a>
        </div>
    </div>

    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-9">
            <input type="text" name="ara" class="form-control" placeholder="Kitap adı veya yazar ara..." value="<?= htmlspecialchars($ara) ?>">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-dark w-100">Ara</button>
            <a href="index.php" class="btn btn-outline-secondary">Sıfırla</a>
        </div>
    </form>

    <div class="card shadow-sm">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Kitap Adı</th>
                    <th>Yazar</th>
                    <th>Yıl</th>
                    <th>Sayfa</th>
                    <th>Durum</th>
                    <th class="text-end">İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kitaplar as $k): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($k['baslik']) ?></strong></td>
                        <td><?= htmlspecialchars($k['ad_soyad']) ?></td>
                        <td><?= (int)$k['yayin_yili'] ?></td>
                        <td><?= (int)$k['sayfa_sayisi'] ?></td>
                        <td>
                            <?php if ($k['odunc_id']): ?>
                                <span class="badge bg-danger">Ödünçte</span>
                                <small class="text-muted d-block"><?= htmlspecialchars($k['uye_adi']) ?></small>
                            <?php else: ?>
                                <span class="badge bg-success">Müsait</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-end">
                            <?php if ($k['odunc_id']): ?>
                                <a href="iade.php?id=<?= (int)$k['odunc_id'] ?>" class="btn btn-sm btn-outline-success">İade Al</a>
                            <?php else: ?>
                                <a href="odunc_ver.php?kitap_id=<?= (int)$k['id'] ?>" class="btn btn-sm btn-outline-primary">Ödünç Ver</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>