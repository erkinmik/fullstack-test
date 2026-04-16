<?php

namespace App\Http\Requests\Comments;

use App\Http\Requests\RequestInterface;
use CodeIgniter\HTTP\IncomingRequest;
use Config\Services;

final class ListRequest implements RequestInterface
{
    public int $page;
    public int $perPage;
    public string $sortBy;
    public string $sortDir;

    private const DEFAULT_PER_PAGE = 3;
    private const MAX_PER_PAGE = 50;

    /**
     * @param int $page
     * @param int $perPage
     * @param string $sortBy
     * @param string $sortDir
     */
    public function __construct(int $page, int $perPage, string $sortBy, string $sortDir)
    {
        $this->page = $page;
        $this->perPage = $perPage;
        $this->sortBy = $sortBy;
        $this->sortDir = $sortDir;
    }

    /**
     * Разбор query-параметров списка
     *
     * @param IncomingRequest $request
     * @return self
     */
    public static function fromHttp(IncomingRequest $request): self
    {
        $get = $request->getGet();

        $page = filter_var($get['page'] ?? 1, FILTER_VALIDATE_INT);
        if ($page === false || $page < 1) {
            $page = 1;
        }

        $perPage = filter_var($get['per_page'] ?? self::DEFAULT_PER_PAGE, FILTER_VALIDATE_INT);
        if ($perPage === false || $perPage < 1) {
            $perPage = self::DEFAULT_PER_PAGE;
        }
        if ($perPage > self::MAX_PER_PAGE) {
            $perPage = self::MAX_PER_PAGE;
        }

        $sortByRaw = isset($get['sort_by']) ? trim($get['sort_by']) : 'id';

        if ($sortByRaw === 'date') {
            $sortByRaw = 'user_date';
        }

        $sortDir = isset($get['sort_dir']) ? strtolower(trim($get['sort_dir'])) : 'desc';
        if ($sortDir !== 'asc' && $sortDir !== 'desc') {
            $sortDir = 'desc';
        }

        return new self($page, $perPage, $sortByRaw, $sortDir);
    }

    /**
     * Валидация полей
     *
     * @return void
     * @throws \InvalidArgumentException ошибки валидации
     */
    public function validateOrFail(): void
    {
        $validation = Services::validation();

        $rules = [
            'page' => 'required|is_natural_no_zero',
            'per_page' => 'required|integer|greater_than[0]|less_than_equal_to[' . self::MAX_PER_PAGE . ']',
            'sort_by' => 'required|in_list[id,user_date]',
            'sort_dir' => 'required|in_list[asc,desc]',
        ];

        $messages = [
            'page' => [
                'required' => 'Укажите номер страницы',
                'is_natural_no_zero' => 'Номер страницы должен быть не меньше 1',
            ],
            'per_page' => [
                'required' => 'Укажите размер страницы',
                'integer' => 'Размер страницы должен быть числом',
                'greater_than' => 'Размер страницы должен быть больше 0',
                'less_than_equal_to' => 'Слишком большой размер страницы',
            ],
            'sort_by' => [
                'required' => 'Укажите поле сортировки',
                'in_list' => 'Сортировка только по id или дате добавления',
            ],
            'sort_dir' => [
                'required' => 'Укажите направление сортировки',
                'in_list' => 'Направление только по возрастанию или убыванию',
            ],
        ];

        $validation->setRules($rules, $messages);

        $data = [
            'page' => $this->page,
            'per_page' => $this->perPage,
            'sort_by' => $this->sortBy,
            'sort_dir' => $this->sortDir,
        ];

        if (!$validation->run($data)) {
            throw new \InvalidArgumentException(
                json_encode($validation->getErrors(), JSON_UNESCAPED_UNICODE)
            );
        }
    }

    /**
     * Параметры для сервиса.
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'page' => $this->page,
            'per_page' => $this->perPage,
            'sort_by' => $this->sortBy,
            'sort_dir' => $this->sortDir,
        ];
    }
}
