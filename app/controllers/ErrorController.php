<?php
class ErrorController {
    public function notFound() {
        http_response_code(404);
        $pageTitle = "404 - Sayfa Bulunamadı";
        require 'views/error/404.php';
    }
}
?>