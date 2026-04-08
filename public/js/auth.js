const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer)
        toast.addEventListener('mouseleave', Swal.resumeTimer)
    }
});

function quickLogin(email, pass) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = pass;
}

$(document).ready(function () {

    $(document).on('submit', 'form.ajax-form', function (e) {
        e.preventDefault();
        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');
        const originalBtnText = submitBtn.html();

        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>');

        $.ajax({
            url: form.attr('action'),
            method: form.attr('method') || 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            dataType: 'json',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function (response) {
                if (response.status === 'success') {
                    window.location.href = response.redirect;
                } else {
                    Toast.fire({ icon: 'error', title: 'Hata!', text: response.message });
                    submitBtn.prop('disabled', false).html(originalBtnText);
                }
            },
            error: function () {
                Toast.fire({ icon: 'error', title: 'Bağlantı Hatası!', text: 'İşlem sırasında bir hata oluştu.' });
                submitBtn.prop('disabled', false).html(originalBtnText);
            }
        });

        e.stopImmediatePropagation();
        return false;
    });
});