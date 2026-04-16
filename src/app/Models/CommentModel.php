<?php

namespace App\Models;

use CodeIgniter\Model;

class CommentModel extends Model
{
    protected $table = 'comments';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'email',
        'comment',
        'user_date',
        'delete_token_hash',
        'created_at',
    ];
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';
    protected $deletedField = '';
    protected $dateFormat = 'datetime';

    private const SORT_FIELDS = [
        'id' => 'id',
        'user_date' => 'user_date',
        'created_at' => 'created_at',
    ];

    /**
     * Страница строк комментариев
     *
     * @param int $limit
     * @param int $offset
     * @param string $sortBy
     * @param string $sortDir
     * @return array
     */
    public function fetchList(int $limit, int $offset, string $sortBy, string $sortDir): array
    {
        $sortBy  = self::SORT_FIELDS[$sortBy] ?? 'id';
        $sortDir = strtolower($sortDir) === 'asc' ? 'asc' : 'desc';

        return $this->builder()
            ->select('id,email,comment,user_date,created_at,delete_token_hash')
            ->orderBy($sortBy, $sortDir)
            ->limit($limit, $offset)
            ->get()
            ->getResultArray();
    }

    /**
     * Число всех комментариев
     *
     * @return int
     */
    public function fetchTotal(): int
    {
        return $this->builder()->countAllResults();
    }
}