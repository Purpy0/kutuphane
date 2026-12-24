<?php
require_once "ayarlar.php";

$kayitlar = $db->query("
    SELECT o.*, k.baslik
    FROM oduncler o
    JOIN kitaplar k ON k.id = o.kitap_id
    ORDER BY o.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ödünç Kayıtları</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Ödünç Kayıtları</h2>
        <a href="index.php" class="btn btn-outline-secondary">&larr; Kitap Listesi</a>
    </div>
    <div class="card shadow-sm">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Kitap</th>
                    <th>Üye</th>
                    <th>Alış Tarihi</th>
                    <th>İade Tarihi</th>
                    <th>Durum</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($kayitlar as $r): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['baslik']) ?></td>
                        <td><?= htmlspecialchars($r['uye_adi']) ?></td>
                        <td><?= htmlspecialchars($r['alis_tarihi']) ?></td>
                        <td><?= $r['iade_tarihi'] ? htmlspecialchars($r['iade_tarihi']) : '-' ?></td>
                        <td>
                            <?php if ($r['iade_tarihi']): ?>
                                <span class="badge bg-secondary">İade Edildi</span>
                            <?php else: ?>
                                <span class="badge bg-danger">Ödünçte</span>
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