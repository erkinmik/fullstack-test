<?php

namespace App\Controllers\Api\Comments;

use App\Controllers\BaseController;
use App\Http\CommentDeleteSession;
use App\Http\Requests\Comments\CreateRequest;
use App\Security\DeleteTokenGenerator;
use App\Services\Comments\CommentService;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class CreateCommentsController extends BaseController
{
    private CommentService $service;

    /**
     * @param RequestInterface $request
     * @param ResponseInterface $response
     * @param LoggerInterface $logger
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->service = new CommentService();
    }

    /**
     * Создание комментария из тела запроса.
     *
     * @return ResponseInterface
     */
    public function store(): ResponseInterface
    {
        try {
            $createRequest = CreateRequest::fromHttp($this->request);
            $createRequest->validateOrFail();
            $data = $createRequest->toArray();

            $pair = DeleteTokenGenerator::generate();
            $id   = $this->service->createComment($data, $pair['hash']);

            CommentDeleteSession::remember($id, $pair['token']);

            return $this->response->setStatusCode(201)->setJSON([
                'id'         => $id,
                'email'      => $data['email'],
                'user_date'  => $data['user_date'],
            ]);
        } catch (\InvalidArgumentException $e) {
            $errors = json_decode($e->getMessage(), true) ?: [];

            return $this->response->setStatusCode(422)->setJSON([
                'message' => 'Ошибка при добавлении комментария',
                'errors'  => $errors,
            ]);
        }
    }
}
