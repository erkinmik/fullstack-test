<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Комментарии</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs4.min.css">
</head>
<body>

<nav class="navbar navbar-expand navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/comments/">Комментарии</a>
    </div>
</nav>

<main class="container py-4">
    <div class="row">
        <div class="col-lg-10 mx-auto">

            <div class="d-flex flex-wrap align-items-center justify-content-between mb-3">
                <div class="mb-2 mb-sm-0">
                    <h1 class="h4 mb-1">Список комментариев</h1>
                </div>
                <div class="mb-2 mb-sm-0">
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="btnReset">
                        Сбросить сортировку
                    </button>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-body">
                    <div class="toolbar form-row">
                        <div class="col-12 col-md-4 mb-2">
                            <label class="small mb-1" for="sortBy">Сортировка</label>
                            <select class="custom-select" id="sortBy">
                                <option value="id" selected>ID</option>
                                <option value="date">Дата (выбрал автор)</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4 mb-2">
                            <label class="small mb-1" for="sortDir">Направление</label>
                            <select class="custom-select" id="sortDir">
                                <option value="desc" selected>По убыванию</option>
                                <option value="asc">По возрастанию</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div id="loadingOverlay" class="align-items-center justify-content-center mb-3" style="min-height: 140px;">
                <div class="text-center">
                    <div class="spinner-border text-secondary" role="status" aria-hidden="true"></div>
                    <div class="mt-2 text-muted small">Загрузка комментариев…</div>
                </div>
            </div>

            <div id="commentsList" class="mb-3"></div>

            <nav aria-label="Пагинация" class="mb-4">
                <ul class="pagination justify-content-center mb-0" id="pagination"></ul>
            </nav>

            <div id="alertArea"></div>

            <div class="card">
                <div class="card-header bg-white">
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="font-weight-semibold">Добавить комментарий</span>
                        <span class="text-muted small" id="formHint">Поля обязательны</span>
                    </div>
                </div>
                <div class="card-body">
                    <form id="commentForm" novalidate>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="email">Email</label>
                                <input type="email" class="form-control" id="email" name="email"
                                       placeholder="name@example.com" required>
                                <div class="invalid-feedback" id="emailError">Введите корректный email.</div>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="date">Дата</label>
                                <input type="datetime-local" class="form-control" id="date" name="date" required>
                                <div class="invalid-feedback">Выберите дату.</div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="comment">Комментарий</label>
                            <textarea class="form-control" id="comment" name="comment" rows="4"
                                      placeholder="Ваш комментарий..." required></textarea>
                            <div class="invalid-feedback">Комментарий не должен быть пустым.</div>
                        </div>
                        <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-between">
                            <button type="submit" class="btn btn-primary" id="btnSubmit">
                                Добавить
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</main>

<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalTitle"
     aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalTitle">Удалить комментарий?</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Это действие нельзя отменить.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-dismiss="modal">Отмена</button>
                <button type="button" class="btn btn-danger" id="confirmDelete">Удалить</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-bs4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/lang/summernote-ru-RU.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/dompurify@3.1.6/dist/purify.min.js"></script>
<script src="/assets/js/comments.js"></script>

</body>
</html>
