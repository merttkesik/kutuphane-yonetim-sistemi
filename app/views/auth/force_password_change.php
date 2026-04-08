<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= InputHelper::sanitizeChar($pageTitle ?? 'Şifre Belirleme') ?> - <?= InputHelper::sanitizeChar(defined('LIBRARY_NAME') ? LIBRARY_NAME : 'Kütüphane') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        .card {
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0b5ed7;
            transform: translateY(-1px);
        }
    </style>
</head>
<body class="d-flex align-items-center py-4">
    <main class="w-100 m-auto" style="max-width: 450px;">
        <div class="card border-0">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex justify-content-center align-items-center mb-3" style="width: 80px; height: 80px;">
                        <i class="bi bi-shield-lock-fill fs-1"></i>
                    </div>
                    <h4 class="fw-bold text-dark">Güvenlik Adımı</h4>
                    <p class="text-muted small"><?= $message ?? 'Hesabınıza ilk kez giriş yapıyorsunuz. Güvenliğiniz için lütfen yeni bir şifre belirleyin.' ?></p>
                </div>

                <?php if (isset($_SESSION['error'])): ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            Toast.fire({
                                icon: 'error',
                                title: 'Hata!',
                                text: '<?= addslashes(InputHelper::sanitizeChar($_SESSION['error'])) ?>'
                            });
                        });
                    </script>
                    <?php unset($_SESSION['error']); ?>
                <?php endif; ?>

                <form action="<?= $actionUrl ?>" method="POST" class="ajax-form">
                    <?= CsrfHelper::getInput() ?>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label text-secondary small fw-bold">Yeni Şifre</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-key text-muted"></i></span>
                            <input type="password" name="password" id="password" class="form-control border-start-0 ps-0" required autofocus minlength="6">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label for="password_confirm" class="form-label text-secondary small fw-bold">Yeni Şifre (Tekrar)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-key-fill text-muted"></i></span>
                            <input type="password" name="password_confirm" id="password_confirm" class="form-control border-start-0 ps-0" required minlength="6">
                        </div>
                        <div class="form-text mt-2"><i class="bi bi-info-circle me-1"></i> Şifreniz en az 6 karakter olmalıdır.</div>
                    </div>

                    <button class="btn btn-primary w-100 py-3 rounded-pill fw-bold text-uppercase shadow-sm" type="submit">
                        <i class="bi bi-check2-circle me-2"></i> Şifremi Kaydet ve Başla
                    </button>
                    
                    <div class="text-center mt-4">
                        <a href="<?= BASE_URL ?>auth/logout" class="text-muted text-decoration-none small"><i class="bi bi-box-arrow-left me-1"></i> Farklı Bir Hesaba Geç veya Çıkış Yap</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= BASE_URL ?>js/auth.js"></script>
</body>
</html>