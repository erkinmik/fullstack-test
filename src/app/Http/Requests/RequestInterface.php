<?php

namespace App\Http\Requests;

use CodeIgniter\HTTP\IncomingRequest;

interface RequestInterface
{
    /**
     * Сбор реквеста из HTTP
     *
     * @param IncomingRequest $request
     * @return static
     */
    public static function fromHttp(IncomingRequest $request): RequestInterface;

    /**
     * Валидация входных данных
     *
     * @return void
     * @throws \InvalidArgumentException
     */
    public function validateOrFail(): void;

    /**
     * Данные для сервиса или модели
     *
     * @return array
     */
    public function toArray(): array;
}