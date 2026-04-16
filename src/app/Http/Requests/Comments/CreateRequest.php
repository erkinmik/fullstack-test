<?php

namespace App\Http\Requests\Comments;

use App\Http\Requests\RequestInterface;
use CodeIgniter\HTTP\IncomingRequest;
use Config\Services;

final class CreateRequest implements RequestInterface
{
    public string $email;
    public string $comment;
    public string $userDate;

    /**
     * @param string $email
     * @param string $comment
     * @param string $userDate
     */
    public function __construct(string $email, string $comment, string $userDate)
    {
        $this->email = $email;
        $this->comment = $comment;
        $this->userDate = $userDate;
    }

    /**
     * Разбор JSON или POST
     *
     * @param IncomingRequest $request
     * @return self
     */
    public static function fromHttp(IncomingRequest $request): self
    {
        $data = $request->getJSON(true);
        if (!is_array($data)) {
            $data = $request->getPost() ?: [];
        }

        $email = trim($data['email'] ?? '');
        $comment = $data['comment'] ?? '';
        $userDate = trim($data['user_date'] ?? '');

        return new self($email, $comment, $userDate);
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
            'email' => 'required|email_check',
            'comment' => 'required',
            'user_date' => 'required|user_date',
        ];

        $messages = [
            'email' => [
                'required' => 'Email обязателен',
                'email_check' => 'Email некорректный',
            ],
            'comment' => [
                'required' => 'Комментарий обязателен',
            ],
            'user_date' => [
                'required' => 'Дата обязательна',
                'user_date' => 'Дата должна быть в формате ДД.ММ.ГГГГ ЧЧ:ММ',
            ],
        ];

        $validation->setRules($rules, $messages);

        $data = [
            'email' => $this->email,
            'comment' => $this->comment,
            'user_date' => $this->userDate,
        ];

        if (!$validation->run($data)) {
            throw new \InvalidArgumentException(
                json_encode($validation->getErrors(), JSON_UNESCAPED_UNICODE)
            );
        }
    }

    /**
     * Поля для модели/сервиса
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'email' => $this->email,
            'comment' => $this->comment,
            'user_date' => $this->userDate,
        ];
    }
}