const Toast = Swal.mixin({
    toast: true,
    position: 'top-end',
    showConfirmButton: false,
    timer: 3000,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.onmouseenter = Swal.stopTimer;
        toast.onmouseleave = Swal.resumeTimer;
    }
});

$(document).ready(function () {
    if ($.fn.select2) {
        $('select:not(.no-select2)').select2({
            theme: 'bootstrap-5',
            width: '100%',
            dropdownAutoWidth: true
        });
    }

    if ($.fn.DataTable) {
        $('.datatable').each(function () {
            let order = $(this).data('order') || [[0, 'asc']];
            let paging = $(this).data('paging') !== false;
            $(this).DataTable({
                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/tr.json',
                    emptyTable: "Kayıtlı herhangi bir veri bulunamadı."
                },
                order: order,
                paging: paging,
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
                responsive: true,
                autoWidth: false,
                dom: '<"px-4 py-3 d-flex justify-content-between align-items-center"lf>rt' + (paging ? '<"px-4 py-3 d-flex justify-content-between align-items-center"ip>' : ''),
                drawCallback: function () {
                    $(this).closest('.dataTables_wrapper').find('.pagination').addClass('pagination-sm justify-content-center mb-0');
                }
            });
        });
    }

    $(document).on('submit', 'form.ajax-form', function (e) {
        e.preventDefault();
        const form = $(this);
        const submitBtn = form.find('button[type="submit"]');
        const originalBtnText = submitBtn.html();

        submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> İşleniyor...');

        $.ajax({
            url: form.attr('action'),
            method: form.attr('method') || 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function (response) {
                if (response.status === 'success') {
                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });

                    // Modalı kapat
                    const modalEl = document.getElementById('globalModal');
                    if (modalEl) {
                        const modal = bootstrap.Modal.getInstance(modalEl);
                        if (modal) modal.hide();
                    }

                    // Dinamik içerik güncelleme (Sayfa yenilemeden)
                    if (response.html_row) {
                        const rowId = response.row_id;
                        if (rowId) { // Güncelleme (Edit)
                            const existingRow = $('#' + rowId);
                            if (existingRow.length) {
                                if ($.fn.DataTable.isDataTable(existingRow.closest('table'))) {
                                    const table = existingRow.closest('table').DataTable();
                                    const row = table.row(existingRow);
                                    if (row.any()) {
                                        // Satırın içeriğini güncelle (tr node'unu bozmadan)
                                        existingRow.html($(response.html_row).html());
                                        row.invalidate().draw(false);
                                    } else {
                                        existingRow.replaceWith(response.html_row);
                                    }
                                } else {
                                    existingRow.replaceWith(response.html_row);
                                }
                                
                                const updatedRow = $('#' + rowId);
                                updatedRow.addClass('table-success');
                                setTimeout(() => updatedRow.removeClass('table-success'), 2000);

                                // Tooltipleri yeniden yükle
                                var tooltipTriggerList = [].slice.call(updatedRow[0].querySelectorAll('[data-bs-toggle="tooltip"]'))
                                tooltipTriggerList.map(function (tooltipTriggerEl) {
                                    return new bootstrap.Tooltip(tooltipTriggerEl)
                                });
                            }
                        } else if (response.is_new) { // Yeni Kayıt (Add)
                            const tableEl = $('.datatable').first();
                            if ($.fn.DataTable.isDataTable(tableEl)) {
                                const table = tableEl.DataTable();
                                const newRow = table.row.add($(response.html_row)).draw(false).node();
                                $(newRow).addClass('table-success');
                                setTimeout(() => $(newRow).removeClass('table-success'), 2000);
                                
                                // Tooltipleri yeniden yükle
                                var tooltipTriggerList = [].slice.call(newRow.querySelectorAll('[data-bs-toggle="tooltip"]'))
                                tooltipTriggerList.map(function (tooltipTriggerEl) {
                                    return new bootstrap.Tooltip(tooltipTriggerEl)
                                });
                            } else {
                                $('table tbody').prepend(response.html_row);
                                const newRowId = $(response.html_row).attr('id');
                                if (newRowId) {
                                    const newRow = $('#' + newRowId);
                                    newRow.addClass('table-success');
                                    setTimeout(() => newRow.removeClass('table-success'), 2000);
                                    
                                    var tooltipTriggerList = [].slice.call(newRow[0].querySelectorAll('[data-bs-toggle="tooltip"]'))
                                    tooltipTriggerList.map(function (tooltipTriggerEl) {
                                        return new bootstrap.Tooltip(tooltipTriggerEl)
                                    });
                                }
                            }
                        }
                        return; // Sayfa yenilemesini engelle
                    }

                    // Eğer dinamik güncelleme yoksa standart davranışa dön
                    setTimeout(() => {
                        if (response.redirect) {
                            window.location.href = response.redirect;
                        } else {
                            location.reload();
                        }
                    }, 1000);
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: response.message
                    });
                    submitBtn.prop('disabled', false).html(originalBtnText);
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX Error:', status, error, xhr.responseText);
                Toast.fire({
                    icon: 'error',
                    title: 'İşlem sırasında bir hata oluştu.'
                });
                submitBtn.prop('disabled', false).html(originalBtnText);
            }
        });
    });

    $(document).on('click', '.ajax-confirm, .ajax-delete', function (e) {
        e.preventDefault();
        const el = $(this);
        const url = el.attr('href');
        const row = el.closest('tr');
        const isDelete = el.hasClass('ajax-delete');

        const title = el.data('confirm-title') || (isDelete ? 'Emin misiniz?' : 'Onaylıyor musunuz?');
        const text = el.data('confirm-text') || (isDelete ? 'Bu kayıt kalıcı olarak silinecektir!' : 'Bu işlemi gerçekleştirmek istediğinize emin misiniz?');
        const icon = el.data('confirm-icon') || (isDelete ? 'warning' : 'question');
        const confirmBtnColor = isDelete ? '#d33' : '#3085d6';
        const confirmBtnText = el.data('confirm-button') || (isDelete ? 'Evet, sil!' : 'Evet, devam et!');

        Swal.fire({
            title: title,
            text: text,
            icon: icon,
            showCancelButton: true,
            confirmButtonColor: confirmBtnColor,
            cancelButtonColor: '#aaa',
            confirmButtonText: confirmBtnText,
            cancelButtonText: 'İptal'
        }).then((result) => {
            if (result.isConfirmed) {
                const csrfToken = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: url,
                    method: 'POST',
                    data: { csrf_token: csrfToken },
                    dataType: 'json',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    success: function (response) {
                        if (response.status === 'success') {
                            Toast.fire({
                                icon: 'success',
                                title: response.message
                            });
                            if (isDelete) {
                                if ($.fn.DataTable.isDataTable('.datatable')) {
                                    el.closest('table').DataTable().row(row).remove().draw(false);
                                } else {
                                    row.fadeOut(function () { $(this).remove(); });
                                }
                            } else if (response.html_row) {
                                // Dynamic Row Update for actions like "Return Book"
                                const rowId = response.row_id || row.attr('id');
                                if (rowId) {
                                    const existingRow = $('#' + rowId);
                                    if (existingRow.length) {
                                         if ($.fn.DataTable.isDataTable(existingRow.closest('table'))) {
                                            const table = existingRow.closest('table').DataTable();
                                            const dtRow = table.row(existingRow);
                                            if (dtRow.any()) {
                                                existingRow.html($(response.html_row).html());
                                                dtRow.invalidate().draw(false);
                                            } else {
                                                existingRow.replaceWith(response.html_row);
                                            }
                                        } else {
                                            existingRow.replaceWith(response.html_row);
                                        }
                                        
                                        const updatedRow = $('#' + rowId);
                                        updatedRow.addClass('table-success');
                                        setTimeout(() => updatedRow.removeClass('table-success'), 2000);

                                        // Tooltipleri yeniden yükle
                                        var tooltipTriggerList = [].slice.call(updatedRow[0].querySelectorAll('[data-bs-toggle="tooltip"]'))
                                        tooltipTriggerList.map(function (tooltipTriggerEl) {
                                            return new bootstrap.Tooltip(tooltipTriggerEl)
                                        });
                                    }
                                }
                            } else {
                                if (response.redirect) {
                                    window.location.href = response.redirect;
                                } else {
                                    location.reload();
                                }
                            }
                        } else {
                            Toast.fire({
                                icon: 'error',
                                title: response.message
                            });
                        }
                    },
                    error: function (xhr, status, error) {
                        console.error('AJAX Error:', status, error, xhr.responseText);
                        Toast.fire({
                            icon: 'error',
                            title: 'İşlem sırasında bir hata oluştu.'
                        });
                    }
                });
            }
        });
    });

    $(document).on('click', '.ajax-link', function (e) {
        e.preventDefault();
        const url = $(this).attr('href');

        $.ajax({
            url: url,
            method: 'GET',
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function (response) {
                if (response.status === 'success') {
                    Toast.fire({
                        icon: 'success',
                        title: response.message
                    });
                    if (response.redirect) {
                        setTimeout(() => { window.location.href = response.redirect; }, 1000);
                    } else if (response.row_id) {
                        const row = $('#' + response.row_id);
                        if (row.length) {
                             row.addClass('opacity-75 bg-transparent border-transparent').removeClass('bg-primary bg-opacity-10 border-start border-primary border-4');
                             row.find('.bi-bell-fill').addClass('bi-bell text-muted').removeClass('bi-bell-fill text-primary');
                             row.find('.ajax-link').fadeOut();
                        }
                    }
                } else {
                    Toast.fire({
                        icon: 'error',
                        title: response.message
                    });
                }
            },
            error: function (xhr, status, error) {
                console.error('AJAX Error:', status, error, xhr.responseText);
                Toast.fire({
                    icon: 'error',
                    title: 'İşlem sırasında bir hata oluştu.'
                });
            }
        });
    });

    $(document).on('click', '.ajax-modal', function (e) {
        e.preventDefault();
        const url = $(this).attr('href');
        const title = $(this).data('modal-title') || 'Form';

        $('#globalModalLabel').text(title);
        $('#globalModalBody').html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2 text-muted">Yükleniyor...</p></div>');

        const modal = new bootstrap.Modal(document.getElementById('globalModal'));
        modal.show();

        $.get(url, function (html) {
            $('#globalModalBody').html(html);
            if ($.fn.select2) {
                $('#globalModalBody select:not(.no-select2)').select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    dropdownParent: $('#globalModal')
                });
            }
            // Re-initialize tooltips in modal
            var tooltipTriggerList = [].slice.call(document.getElementById('globalModalBody').querySelectorAll('[data-bs-toggle="tooltip"]'))
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });
        }).fail(function () {
            $('#globalModalBody').html('<div class="alert alert-danger">Form yüklenirken bir hata oluştu.</div>');
        });
    });
});