<?php

namespace App\Controllers\Comments;

use App\Controllers\BaseController;

class ShowListCommentsController extends BaseController
{
    /**
     * Страница со списком комментариев.
     *
     * @return string HTML
     */
    public function index(): string
    {
        return view('comments/list');
    }
}
