<?php

namespace App\Controllers\Api\Comments;

use App\Controllers\BaseController;
use App\Http\Requests\Comments\DeleteCommentRequest;
use App\Services\Comments\CommentService;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class DeleteCommentsController extends BaseController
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
     * Удаление комментария
     *
     * @return ResponseInterface
     */
    public function destroy(): ResponseInterface
    {
        try {
            $request = DeleteCommentRequest::fromHttp($this->request);
            $request->validateOrFail();
            $this->service->deleteComment($request->id);

            return $this->response->setStatusCode(200)->setJSON(['ok' => true]);
        } catch (\InvalidArgumentException $e) {
            $errors = json_decode($e->getMessage(), true) ?: [];

            return $this->response->setStatusCode(422)->setJSON([
                'message' => 'Ошибка запроса.',
                'errors'  => $errors,
            ]);
        } catch (\Exception $e) {
            $code = $e->getCode();
            if ($code === 404 || $code === 403) {
                return $this->response->setStatusCode($code)->setJSON([
                    'message' => $e->getMessage(),
                ]);
            }

            throw $e;
        }
    }
}
