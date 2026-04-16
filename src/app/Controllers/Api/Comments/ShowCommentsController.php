<?php

namespace App\Controllers\Api\Comments;

use App\Controllers\BaseController;
use App\Http\Requests\Comments\ListRequest;
use App\Services\Comments\CommentService;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class ShowCommentsController extends BaseController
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
     * Список комментариев
     *
     * @return ResponseInterface
     */
    public function index(): ResponseInterface
    {
        try {
            $listRequest = ListRequest::fromHttp($this->request);
            $listRequest->validateOrFail();
            $data = $listRequest->toArray();

            $result = $this->service->getComments(
                $data['page'],
                $data['per_page'],
                $data['sort_by'],
                $data['sort_dir']
            );

            return $this->response->setJSON($result);
        } catch (\InvalidArgumentException $e) {
            $errors = json_decode($e->getMessage(), true) ?: [];

            return $this->response->setStatusCode(422)->setJSON([
                'message' => 'Ошибка при запросе комментариев',
                'errors'  => $errors,
            ]);
        }
    }
}
