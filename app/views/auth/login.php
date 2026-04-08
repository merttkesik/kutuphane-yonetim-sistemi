<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= InputHelper::sanitizeChar($pageTitle ?? 'Giriş Yap') ?> - <?= InputHelper::sanitizeChar(LIBRARY_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-secondary-subtle d-flex align-items-center min-vh-100">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-sm-10 col-md-8 col-lg-5 col-xl-4">
            <div class="card border-0 rounded-4 shadow-lg overflow-hidden">
                <div class="bg-primary bg-gradient text-white p-4 text-center">
                    <i class="bi bi-book-half fs-1"></i>
                    <h3 class="mt-3 fw-bold mb-1"><?= InputHelper::sanitizeChar(LIBRARY_NAME) ?></h3>
                    <p class="mb-0 text-white-50 small">Kütüphane Yönetim Sistemi</p>
                </div>
                <div class="card-body p-4 p-md-5 bg-white">
                    <?php if (isset($error)): ?>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                Toast.fire({
                                    icon: 'error',
                                    title: 'Hata!',
                                    text: '<?= addslashes(InputHelper::sanitizeChar($error)) ?>'
                                });
                            });
                        </script>
                    <?php endif; ?>
                    <form action="<?= BASE_URL ?>auth/login" method="POST" class="ajax-form">
                        <?= CsrfHelper::getInput() ?>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold text-secondary small text-uppercase">E-posta Adresi</label>
                            <div class="input-group shadow-sm rounded-3">
                                <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                                <input type="email" class="form-control border-start-0 ps-0" id="email" name="email" required placeholder="ornek@email.com" autofocus>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold text-secondary small text-uppercase">Şifre</label>
                            <div class="input-group shadow-sm rounded-3">
                                <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-lock text-muted"></i></span>
                                <input type="password" class="form-control border-start-0 ps-0" id="password" name="password" required placeholder="••••••••">
                            </div>
                        </div>
                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm fw-semibold">
                                Sisteme Giriş Yap <i class="bi bi-box-arrow-in-right ms-2"></i>
                            </button>
                        </div>
                        
                        <div class="mt-4 pt-3 border-top">
                            <p class="text-center small text-muted mb-3">Hızlı Test Girişi:</p>
                            <div class="d-flex justify-content-center flex-wrap gap-2">
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" onclick="quickLogin('admin@admin.com', '123456')">
                                    <i class="bi bi-shield-lock me-1"></i> Admin
                                </button>
                                 <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" onclick="quickLogin('demo@demo.com', '123456')">
                                    <i class="bi bi-person-gear me-1"></i> Personel
                                </button>
                                 <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" onclick="quickLogin('user@example.com', '123456')">
                                    <i class="bi bi-person me-1"></i> Üye
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= BASE_URL ?>js/auth.js"></script>
</body>
</html>