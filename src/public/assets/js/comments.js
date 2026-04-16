(function () {
    var PER_PAGE = 3;

    var API = {
        list: '/api/comments',
        create: '/api/comments',
        del: function (id) {
            return '/api/comments/' + encodeURIComponent(id);
        }
    };
    var state = {
        sortBy: 'id',
        sortDir: 'desc',
        page: 1,
        deleteId: null
    };

    var touched = {
        email: false,
        comment: false,
        date: false
    };

    function pad2(n) {
        return (n < 10 ? '0' : '') + n;
    }

    function datetimeLocalNowValue() {
        var d = new Date();
        return d.getFullYear() + '-' + pad2(d.getMonth() + 1) + '-' + pad2(d.getDate()) + 'T' + pad2(d.getHours()) + ':' + pad2(d.getMinutes());
    }

    function formatDateStringFromDatetimeLocal(value) {
        if (!value || typeof value !== 'string') return '';
        var m = value.match(/^(\d{4})-(\d{2})-(\d{2})T(\d{2}):(\d{2})$/);
        if (!m) return '';
        return m[3] + '.' + m[2] + '.' + m[1] + ' ' + m[4] + ':' + m[5];
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(email || '').trim());
    }

    function escapeHtml(text) {
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function toPlainText(html) {
        return $('<div>').html(String(html || '')).text();
    }

    function sanitizeCommentHtml(html) {
        return DOMPurify.sanitize(String(html || ''), {
            ALLOWED_TAGS: [
                'b', 'strong', 'i', 'em', 'u', 's', 'strike',
                'p', 'br', 'div', 'span',
                'ul', 'ol', 'li',
                'a', 'blockquote', 'pre', 'code'
            ],
            ALLOWED_ATTR: ['href', 'target', 'rel', 'style'],
        });
    }

    var comments = [];
    var totalCount = 0;

    function pageCount(total) {
        return Math.max(1, Math.ceil(total / PER_PAGE));
    }

    function clampPage(p) {
        var max = pageCount(totalCount);
        return Math.min(Math.max(1, p), max);
    }

    function renderAlert(type, msg) {
        var html = '' +
            '<div class="alert alert-' + type + ' alert-dismissible fade show" role="alert">' +
            '  ' + escapeHtml(msg) +
            '  <button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
            '    <span aria-hidden="true">&times;</span>' +
            '  </button>' +
            '</div>';
        $('#alertArea').html(html);
    }

    function renderList() {
        state.page = clampPage(state.page);
        if (comments.length === 0) {
            $('#commentsList').html(
                '<div class="card">' +
                '  <div class="card-body text-center text-muted">Комментариев пока нет. Добавьте первый ниже.</div>' +
                '</div>'
            );
        } else {
            var html = comments.map(function (c) {
                var safeCommentHtml = sanitizeCommentHtml(c.comment);
                var displayDate = c.user_date || c.date || '';
                var canDelete = c.can_delete === true;
                var deleteBlock = canDelete
                    ? '<button type="button" class="btn btn-outline-danger btn-sm btnDelete" data-id="' + escapeHtml(c.id) + '">Удалить</button>'
                    : '';
                return '' +
                    '<div class="card comment-card mb-2" data-id="' + escapeHtml(c.id) + '">' +
                    '  <div class="card-body">' +
                    '    <div class="d-flex flex-column flex-sm-row justify-content-between">' +
                    '      <div class="mb-2 mb-sm-0">' +
                    '        <div class="comment-meta">#' + escapeHtml(c.id) + ' · ' + escapeHtml(displayDate) + '</div>' +
                    '        <div class="font-weight-bold">' + escapeHtml(c.email) + '</div>' +
                    '      </div>' +
                    '      <div class="text-sm-right">' +
                    deleteBlock +
                    '      </div>' +
                    '    </div>' +
                    '    <hr class="my-2">' +
                    '    <div class="comment-text">' + safeCommentHtml + '</div>' +
                    '  </div>' +
                    '</div>';
            }).join('');
            $('#commentsList').html(html);
        }

        renderPagination();
        renderPageSelect();
    }

    function setLoading(isLoading) {
        $('#loadingOverlay').toggleClass('is-active', !!isLoading);
        $('#commentsList').toggle(!isLoading);
        $('#pagination').toggle(!isLoading);

        $('#sortBy, #sortDir, #btnReset, #btnSubmit').prop('disabled', !!isLoading);
    }

    function loadAndRender() {
        setLoading(true);
        $.ajax({
            method: 'GET',
            url: API.list,
            dataType: 'json',
            data: {
                sort_by: state.sortBy === 'date' ? 'user_date' : state.sortBy,
                sort_dir: state.sortDir,
                page: state.page,
                per_page: PER_PAGE
            }
        }).done(function (data) {
            comments = Array.isArray(data && data.items) ? data.items : [];
            totalCount = Number(data && data.total) || 0;
        }).fail(function () {
            comments = [];
            totalCount = 0;
            renderAlert('danger', 'Не удалось загрузить комментарии.');
        }).always(function () {
            renderList();
            setLoading(false);
        });
    }

    function renderPageSelect() {
        var totalPages = pageCount(totalCount);
        var $sel = $('#pageSelect');
        var opts = '';
        for (var p = 1; p <= totalPages; p++) {
            opts += '<option value="' + p + '"' + (p === state.page ? ' selected' : '') + '>Стр. ' + p + '</option>';
        }
        $sel.html(opts);
    }

    function renderPagination() {
        var totalPages = pageCount(totalCount);
        var p = state.page;
        var $pg = $('#pagination');

        function createLi(label, page, disabled, active) {
            var cls = 'page-item' + (disabled ? ' disabled' : '') + (active ? ' active' : '');
            var href = '#';
            var a = '<a class="page-link" href="' + href + '" data-page="' + page + '">' + label + '</a>';
            return '<li class="' + cls + '">' + a + '</li>';
        }

        if (totalPages <= 1) {
            $pg.html('');
            return;
        }

        var html = '';
        html += createLi('&laquo;', 1, p === 1, false);
        html += createLi('&lsaquo;', p - 1, p === 1, false);

        var start = Math.max(1, p - 2);
        var end = Math.min(totalPages, start + 4);
        start = Math.max(1, end - 4);

        for (var i = start; i <= end; i++) {
            html += createLi(String(i), i, false, i === p);
        }

        html += createLi('&rsaquo;', p + 1, p === totalPages, false);
        html += createLi('&raquo;', totalPages, p === totalPages, false);
        $pg.html(html);
    }

    function setSort(sortBy, sortDir) {
        state.sortBy = sortBy;
        state.sortDir = sortDir;
        state.page = 1;
        $('#sortBy').val(sortBy);
        $('#sortDir').val(sortDir);
        loadAndRender();
    }

    function validateForm(showAll) {
        var email = $('#email').val();
        var commentHtml = $('#comment').summernote ? $('#comment').summernote('code') : $('#comment').val();
        var dateValue = $('#date').val();

        var emailOk = isValidEmail(email);
        var commentOk = String(toPlainText(commentHtml) || '').trim().length > 0;
        var dateOk = String(dateValue || '').trim().length > 0;

        var validateEmail = showAll || touched.email;
        var validateComment = showAll || touched.comment;
        var validateDate = showAll || touched.date;

        if (validateEmail) {
            $('#email').toggleClass('is-invalid', !emailOk);
        } else {
            $('#email').removeClass('is-invalid');
        }

        if (validateComment) {
            $('#comment').toggleClass('is-invalid', !commentOk);
        } else {
            $('#comment').removeClass('is-invalid');
        }

        if (validateDate) {
            $('#date').toggleClass('is-invalid', !dateOk);
        } else {
            $('#date').removeClass('is-invalid');
        }

        return emailOk && commentOk && dateOk;
    }

    $(function () {
        $('#email, #comment, #date').removeClass('is-invalid');
        $('#date').val(datetimeLocalNowValue());

        if ($.fn.summernote) {
            $('#comment').summernote({
                height: 160,
                placeholder: 'Ваш комментарий...',
                lang: 'ru-RU',
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['font', ['strikethrough']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link']],
                    ['view', ['codeview']]
                ]
            });
        }

        $('#sortBy').val(state.sortBy);
        $('#sortDir').val(state.sortDir);
        loadAndRender();

        $('#sortBy, #sortDir').on('change', function () {
            setSort($('#sortBy').val(), $('#sortDir').val());
        });

        $('#btnReset').on('click', function () {
            setSort('id', 'desc');
        });

        $('#pageSelect').on('change', function () {
            state.page = Number($(this).val()) || 1;
            loadAndRender();
        });

        $('#pagination').on('click', 'a.page-link', function (e) {
            e.preventDefault();
            var page = Number($(this).data('page'));
            if (!page || page < 1) return;
            state.page = page;
            loadAndRender();
        });

        $('#email').on('input blur', function () {
            touched.email = true;
            validateForm(false);
        });

        $('#date').on('change blur', function () {
            touched.date = true;
            validateForm(false);
        });

        if ($.fn.summernote) {
            $('#comment').on('summernote.change', function () {
                touched.comment = true;
                validateForm(false);
            });
        } else {
            $('#comment').on('input blur', function () {
                touched.comment = true;
                validateForm(false);
            });
        }

        $('#commentForm').on('submit', function (e) {
            e.preventDefault();
            if (!validateForm(true)) {
                renderAlert('danger', 'Проверьте корректность email, выберите дату и заполните комментарий.');
                return;
            }

            var rawCommentHtml = $('#comment').summernote ? $('#comment').summernote('code') : $('#comment').val();
            var userDate = formatDateStringFromDatetimeLocal($('#date').val());
            var payload = {
                email: String($('#email').val() || '').trim(),
                comment: sanitizeCommentHtml(rawCommentHtml),
                user_date: userDate
            };

            $('#btnSubmit').prop('disabled', true).text('Добавляем...');

            $.ajax({
                method: 'POST',
                url: API.create,
                dataType: 'json',
                contentType: 'application/json; charset=utf-8',
                data: JSON.stringify(payload)
            }).done(function () {
                if ($('#comment').summernote) {
                    $('#comment').summernote('reset');
                } else {
                    $('#comment').val('');
                }
                touched.comment = false;
                touched.date = false;
                $('#date').val(datetimeLocalNowValue());

                renderAlert('success', 'Комментарий добавлен.');
                state.page = 1;
                loadAndRender();
            }).fail(function (xhr) {
                var msg = 'Не удалось добавить комментарий.';
                if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
                    msg = String(xhr.responseJSON.message);
                }
                renderAlert('danger', msg);
            }).always(function () {
                $('#btnSubmit').prop('disabled', false).text('Добавить');
            });
        });

        $('#commentsList').on('click', '.btnDelete', function () {
            state.deleteId = Number($(this).data('id'));
            $('#deleteModal').modal('show');
        });

        $('#confirmDelete').on('click', function () {
            if (!state.deleteId) return;
            var id = state.deleteId;
            state.deleteId = null;

            $('#confirmDelete').prop('disabled', true).text('Удаляем...');

            $.ajax({
                method: 'DELETE',
                url: API.del(id),
                dataType: 'json'
            }).done(function () {
                $('#deleteModal').modal('hide');
                renderAlert('warning', 'Комментарий удалён.');
                loadAndRender();
            }).fail(function (xhr) {
                var msg = 'Не удалось удалить комментарий.';
                if (xhr && xhr.responseJSON && xhr.responseJSON.message) {
                    msg = String(xhr.responseJSON.message);
                }
                renderAlert('danger', msg);
            }).always(function () {
                $('#confirmDelete').prop('disabled', false).text('Удалить');
            });
        });
    });
})();