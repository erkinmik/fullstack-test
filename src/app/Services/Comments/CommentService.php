<?php

namespace App\Services\Comments;

use App\Dto\CommentDto;
use App\Http\CommentDeleteSession;
use App\Models\CommentModel;
use CodeIgniter\Cache\CacheInterface;
use Config\Services;

class CommentService
{
    private CommentModel $model;
    private CacheInterface $cache;
    private const TTL_SECONDS = 3600;

    public function __construct()
    {
        $this->model = new CommentModel();
        $this->cache = Services::cache();
    }

    /**
     * Возвращает список комментариев
     *
     * @param int $page
     * @param int $perPage
     * @param string $sortBy
     * @param string $sortDir
     * @return array
     */
    public function getComments(int $page, int $perPage, string $sortBy, string $sortDir): array
    {
        $page = max(1, $page);

        $key = $this->cacheKey($page, $sortBy, $sortDir);

        $cached = $this->cache->get($key);
        if (!empty($cached['items']) && !empty($cached['total'])) {
            $items = $cached['items'];
            $total = $cached['total'];
        } else {
            $offset = ($page - 1) * $perPage;

            $items = $this->model->fetchList($perPage, $offset, $sortBy, $sortDir);
            $total = $this->model->fetchTotal();

            $this->cache->save($key, ['items' => $items, 'total' => $total], self::TTL_SECONDS);
        }

        foreach ($items as &$row) {
            $plain = CommentDeleteSession::getPlainTokenFor($row['id']);
            $hash  = $row['delete_token_hash'] ?? '';

            $row['can_delete'] = hash_equals($hash, hash('sha256', $plain));

            unset($row['delete_token_hash']);
        }
        unset($row);

        return ['items' => $items, 'total' => $total];
    }

    /**
     * Сброс кэша списков комментариев
     *
     * @return void
     */
    public function deleteListCache(): void
    {
        $this->cache->save('comments_cache_version', time(), 0);
    }

    /**
     * Создание комментария
     *
     * @param array $data
     * @param string $deleteTokenHash
     * @return int id новой записи
     * @throws \RuntimeException не удалось вставить строку
     */
    public function createComment(array $data, string $deleteTokenHash): int
    {
        $data['delete_token_hash'] = $deleteTokenHash;

        $dto = new CommentDto();
        $dto->setForCreate($data);

        if (!$this->model->insert($dto->toArray())) {
            throw new \RuntimeException('Не удалось сохранить комментарий');
        }

        $this->deleteListCache();

        return $this->model->getInsertID();
    }

    /**
     * Удаление комментария
     *
     * @param mixed $id
     * @return void
     * @throws \Exception код 404 — нет комментария; 403 — нет права на удаление
     * @throws \RuntimeException не удалось удалить строку
     */
    public function deleteComment($id): void
    {
        $row = $this->model->select('id, delete_token_hash')->where('id', $id)->first();
        if ($row === null) {
            throw new \Exception('Комментарий не найден.', 404);
        }

        $plain = CommentDeleteSession::getPlainTokenFor($row['id']);
        $hash  = $row['delete_token_hash'] ?? '';

        if ($plain === null || $plain === '' || $hash === '' || ! hash_equals($hash, hash('sha256', $plain))) {
            throw new \Exception('Нет прав на удаление этого комментария.', 403);
        }

        if (! $this->model->delete($row['id'])) {
            throw new \RuntimeException('Не удалось удалить комментарий');
        }

        CommentDeleteSession::forget($row['id']);
        $this->deleteListCache();
    }

    /**
     * Ключ кэша для страницы списка
     *
     * @param int $page
     * @param string $sortBy
     * @param string $sortDir
     * @return string
     */
    private function cacheKey(int $page, string $sortBy, string $sortDir): string
    {
        $ver = $this->cache->get('comments_cache_version') ?? 1;
        return 'comments_list_v' . $ver . '_p' . $page . '_s' . $sortBy . '_d' . $sortDir;
    }
}