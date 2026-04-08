# 📚 Kütüphane Yönetim Sistemi

Modern, hızlı ve kullanıcı dostu bir kütüphane yönetim çözümü. PHP MVC mimarisi üzerine inşa edilmiş olan bu sistem, hem kütüphane yöneticileri hem de üyeler için kapsamlı bir yönetim arayüzü sunar.

🔗 **Canlı Demo:** [kutuphane.mertkesik.com](http://kutuphane.mertkesik.com)

---

## ✨ Özellikler

### 🔐 Kimlik Doğrulama ve Güvenlik
- **Rol Tabanlı Erişim:** Yönetici, Personel ve Üye rolleri için özelleştirilmiş yetkilendirme seviyeleri.
- **Güvenli Giriş:** PDO ve veri temizleme (sanitization) ile SQL Injection ve XSS koruması.
- **Profil Yönetimi:** Tüm kullanıcıların kendi bilgilerini ve şifrelerini güncelleyebilmesi.

### 👑 Yönetici Paneli (Admin)
- **Detaylı Dashboard:** Toplam kitap, üye, aktif ödünç işlemleri ve bekleyen personel başvurularının anlık takibi.
- **Kitap Yönetimi:** Kitap ekleme, düzenleme, silme, kategori ve yazar yönetimi.
- **Kullanıcı & Personel Yönetimi:** Yeni personel kaydı oluşturma, personel yetkilerini (kitap alma/üyelik) onaylama veya iptal etme.
- **Üye Yönetimi:** Üye kayıtları, askıya alma işlemleri ve detaylı üye geçmişi görüntüleme.
- **Ödünç İşlemleri:** Hızlı ödünç verme, iade alma ve gecikme cezası yönetimi.
- **Sistem Günlükleri (Logs):** Personel ve yönetici tarafından yapılan tüm kritik işlemlerin kronolojik takibi.

### 👨‍💼 Personel Paneli (Staff)
- **Sınırlı Yetki:** Kütüphane operasyonlarını yürütebilen ancak sistem genel ayarlarını değiştiremeyen ara rol.
- **Kitap Alma Yetkisi:** Personellerin kitap ödünç alabilmesi için yöneticiden "Okuyucu Yetkisi" talep etme sistemi.
- **Profil Kontrolü:** Kişisel bilgilerini güncelleme ve ilk giriş şifresini değiştirme zorunluluğu.

### 👤 Üye Paneli (Member)
- **Kişisel Dashboard:** Mevcut ödünç alınan kitaplar ve geçmiş iadeler.
- **Kitap Arama:** Kütüphane kataloğunda arama yapma ve uygunluk durumunu kontrol etme.
- **Ceza Takibi:** Gecikmiş kitaplar için hesaplanan cezaların şeffaf gösterimi.

---

## 🚀 Teknoloji Yığıtı

- **Backend:** PHP (Özel MVC Mimarisi)
- **Database:** MySQL (MariaDB)
- **Frontend:** HTML5, CSS3 (Bootstrap 5)
- **JavaScript:** jQuery, AJAX, SweetAlert2, DataTables, Select2
- **Icons:** Bootstrap Icons

---

## 🛠️ Kurulum ve Yapılandırma

Projeyi yerel ortamınızda veya sunucunuzda çalıştırmak için aşağıdaki adımları izleyin:

### 1. Dosyaları Hazırlayın
Projeyi klonlayın veya zip dosyasını çıkarın.
```bash
git clone https://github.com/merttkesik/kutuphane-yonetim-sistemi.git
```

### 2. Veritabanı Kurulumu
1. MySQL arayüzünüzden (phpMyAdmin vb.) `kutuphane_db` adında yeni bir veritabanı oluşturun.
2. Proje kök dizininde bulunan **`kutuphane_db.sql`** dosyasını bu veritabanına import edin.

### 3. Konfigürasyon
`app/config/database.php` dosyasını açın ve veritabanı bilgilerinizi güncelleyin:
```php
$host = 'localhost';
$db   = 'kutuphane_db';
$user = 'root';
$pass = '';
```

### 4. Sunucu Yapılandırması
Proje, URL yönlendirmesi için `.htaccess` kullanmaktadır.
- Projenin `public/` klasörünü ana dizin (document root) olarak ayarlayın.
- Apache kullanıyorsanız `mod_rewrite` modülünün aktif olduğundan emin olun.