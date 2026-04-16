<?php

namespace App\Dto;

class CommentDto
{
    public ?int $id = null;

    public string $email = '';

    public string $comment = '';

    public string $user_date = '';

    public string $created_at;

    public ?string $delete_token_hash = null;

    /**
     * DTO комментария из полей.
     *
     * @param int|null $id
     * @param string $email
     * @param string $comment
     * @param string $user_date
     * @param string|null $created_at
     * @param string|null $delete_token_hash
     */
    public function __construct(
        ?int    $id = null,
        string  $email = '',
        string  $comment = '',
        string  $user_date = '',
        ?string $created_at = null,
        ?string $delete_token_hash = null
    )
    {
        $this->id = $id;
        $this->email = $email;
        $this->comment = $comment;
        $this->user_date = $user_date;
        $this->created_at = $created_at ?? date('Y-m-d H:i:s');
        $this->delete_token_hash = $delete_token_hash;
    }

    /**
     * Заполнение полей при создании
     *
     * @param array $data
     * @return void
     */
    public function setForCreate(array $data): void
    {
        $this->email = $data['email'];
        $this->comment = $data['comment'];
        $this->user_date = $data['user_date'];
        $this->delete_token_hash = $data['delete_token_hash'];
    }

    /**
     * Возвращает данные DTO в виде массива
     *
     * @return array
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'email' => $this->email,
            'comment' => $this->comment,
            'user_date' => $this->user_date,
            'created_at' => $this->created_at,
            'delete_token_hash' => $this->delete_token_hash,
        ];
    }

}
