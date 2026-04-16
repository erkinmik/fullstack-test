<?php

namespace App\Http\Requests\Comments;

use App\Http\Requests\RequestInterface;
use CodeIgniter\HTTP\IncomingRequest;
use Config\Services;

final class DeleteCommentRequest implements RequestInterface
{
    public string $id;

    /**
     * @param string $idRaw
     */
    private function __construct(string $idRaw)
    {
        $this->id = $idRaw;
    }

    /**
     * Разбор id из URI (.../comments/{id}).
     *
     * @param IncomingRequest $request
     * @return self
     */
    public static function fromHttp(IncomingRequest $request): self
    {
        $path = rtrim($request->getUri()->getPath(), '/');
        $id = '';
        if (preg_match('#/comments/(\d+)$#', $path, $m)) {
            $id = $m[1];
        }

        return new self($id);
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
            'id' => 'required|is_natural_no_zero',
        ];

        $messages = [
            'id' => [
                'required' => 'Не указан id комментария.',
                'is_natural_no_zero' => 'Некорректный id комментария.',
            ],
        ];

        $validation->setRules($rules, $messages);

        if (!$validation->run(['id' => $this->id])) {
            throw new \InvalidArgumentException(
                json_encode($validation->getErrors(), JSON_UNESCAPED_UNICODE)
            );
        }
    }

    /**
     * Поля данных
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
        ];
    }
}
