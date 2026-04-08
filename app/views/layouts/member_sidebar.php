<?php
if (defined('IS_AJAX') && IS_AJAX) {
?>
    <div class="d-md-none d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded-4 shadow-sm">
        <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-book-half text-primary me-2"></i> Kütüphane</h5>
        <button class="btn btn-light border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
            <i class="bi bi-list fs-4"></i>
        </button>
    </div>
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4 d-none d-md-flex">
        <h2 class="h3 fw-bold text-dark"><?= InputHelper::sanitizeChar($pageTitle ?? 'Sayfa') ?></h2>
    </div>
    <?php require 'views/layouts/alerts.php'; ?>
<?php 
    return;
}
$route = $_GET['route'] ?? 'member_dashboard'; 
?>
        <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block bg-white sidebar border-end shadow-sm vh-100 sticky-md-top offcanvas-md offcanvas-start z-3" tabindex="-1" aria-labelledby="sidebarMenuLabel" data-bs-backdrop="false">
            <div class="offcanvas-header d-md-none border-bottom">
                <h5 class="offcanvas-title fw-bold text-primary" id="sidebarMenuLabel">
                    <i class="bi bi-book-half me-2"></i> <?= InputHelper::sanitizeChar(LIBRARY_NAME) ?>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Kapat"></button>
            </div>
            <div class="pt-3 h-100 d-flex flex-column offcanvas-body">
                <div class="text-center mb-4 mt-2 px-3">
                    <div class="d-none d-md-block">
                        <i class="bi bi-book-half text-primary fs-1"></i>
                        <h5 class="mt-3 fw-bold text-dark mb-0"><?= InputHelper::sanitizeChar(LIBRARY_NAME) ?></h5>
                    </div>
                    <p class="text-muted small mt-1">Hoş Geldin, <span class="fw-semibold text-secondary"><?= InputHelper::sanitizeChar($_SESSION['user_name'] ?? 'Üye') ?></span></p>
                </div>
                <ul class="nav flex-column mb-auto flex-grow-1 overflow-y-auto">
                    <li class="nav-item">
                        <a class="nav-link <?= $route === 'member_dashboard' ? 'active text-primary fw-bold' : 'text-dark fw-medium' ?>" href="<?= BASE_URL ?>member_dashboard">
                            <i class="bi bi-speedometer2 me-2"></i> Anasayfa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $route === 'member_books' ? 'active text-primary fw-bold' : 'text-dark fw-medium' ?>" href="<?= BASE_URL ?>member_books">
                            <i class="bi bi-journal-bookmark me-2"></i> Kitaplığım
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $route === 'member_profile' ? 'active text-primary fw-bold' : 'text-dark fw-medium' ?>" href="<?= BASE_URL ?>member_profile">
                            <i class="bi bi-person-gear me-2"></i> Profil & Ayarlar
                        </a>
                    </li>
                </ul>
                <div class="p-3 mt-4 border-top mt-auto">
                    <a href="<?= BASE_URL ?>auth/logout" class="btn btn-light text-danger w-100 fw-medium d-flex align-items-center justify-content-center border-danger-subtle">
                        <i class="bi bi-box-arrow-right me-2"></i> Çıkış Yap
                    </a>
                </div>
            </div>
        </nav>
        <main class="col-md-9 ms-sm-auto col-lg-10 p-3 p-md-4 min-vh-100 position-relative">
            <div class="d-md-none d-flex justify-content-between align-items-center mb-4 bg-white p-3 rounded-4 shadow-sm">
                <h5 class="mb-0 fw-bold text-dark"><i class="bi bi-book-half text-primary me-2"></i> Kütüphane</h5>
                <button class="btn btn-light border-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
                    <i class="bi bi-list fs-4"></i>
                </button>
            </div>
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center mb-4 d-none d-md-flex">
                <h2 class="h3 fw-bold text-dark"><?= InputHelper::sanitizeChar($pageTitle ?? 'Sayfa') ?></h2>
            </div>
            <?php require 'views/layouts/alerts.php'; ?>