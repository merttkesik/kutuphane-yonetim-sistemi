<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if (isset($_SESSION['success'])): ?>
        Toast.fire({
            icon: 'success',
            title: '<?= addslashes(InputHelper::sanitizeChar($_SESSION['success'])) ?>'
        });
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error'])): ?>
        Toast.fire({
            icon: 'error',
            title: '<?= addslashes(InputHelper::sanitizeChar($_SESSION['error'])) ?>'
        });
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['warning'])): ?>
        Toast.fire({
            icon: 'warning',
            title: '<?= addslashes(InputHelper::sanitizeChar($_SESSION['warning'])) ?>'
        });
        <?php unset($_SESSION['warning']); ?>
    <?php endif; ?>
});
</script>