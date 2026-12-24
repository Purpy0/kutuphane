# Kütüphane Sistemi

PHP (PDO), MySQL ve Bootstrap 5 ile geliştirilmiş kütüphane ve ödünç takip uygulaması.

## Özellikler
- Yazar ve kitap yönetimi (5 yazar, 10 kitap örnek veri)
- Kitap ve yazara göre arama
- `oduncler` tablosu ile ödünç verme / iade alma takibi
- Ödünçteki kitapların **"Ödünçte"** rozetiyle gösterimi
- `ayarlar.php` + `ayarlar.ornek.php` + `.gitignore` ile şifre güvenliği

## Kurulum
1. `veritabani.sql` dosyasını phpMyAdmin üzerinden içe aktarın.
2. `ayarlar.ornek.php` dosyasını `ayarlar.php` olarak kopyalayıp kendi veritabanı bilgilerinizi girin.