<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Post extends Model
{
    protected $table = 'posts';

    // Common SELECT that also gets the author name and category name.
    private $select = 'SELECT p.*, u.username AS author_name, c.name AS category_name, c.slug AS category_slug
                       FROM posts p
                       JOIN users u ON u.id = p.user_id
                       LEFT JOIN categories c ON c.id = p.category_id';

    // Published posts for one page, with optional search and category filter.
    public function publishedPaginated($page, $perPage, $search = null, $categoryId = null)
    {
        $where = "WHERE p.status = 'published'";
        $params = [];

        if ($search) {
            // Search in title, content or author name.
            $where .= ' AND (p.title LIKE :s1 OR p.content LIKE :s2 OR u.username LIKE :s3)';
            $term = '%' . $search . '%';
            $params['s1'] = $term;
            $params['s2'] = $term;
            $params['s3'] = $term;
        }

        if ($categoryId) {
            $where .= ' AND p.category_id = :cat';
            $params['cat'] = $categoryId;
        }

        // Total count (for the pagination links).
        $countStmt = $this->db->prepare(
            'SELECT COUNT(*) FROM posts p JOIN users u ON u.id = p.user_id ' . $where
        );
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        // The actual page of posts.
        $offset = ($page - 1) * $perPage;
        $stmt = $this->db->prepare($this->select . ' ' . $where . ' ORDER BY p.created_at DESC LIMIT :limit OFFSET :offset');
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        $stmt->bindValue(':limit', (int) $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();

        return ['data' => $stmt->fetchAll(), 'total' => $total];
    }

    // Find one post by its slug. By default only published posts.
    public function findBySlug($slug, $publishedOnly = true)
    {
        $sql = $this->select . ' WHERE p.slug = :slug';
        if ($publishedOnly) {
            $sql .= " AND p.status = 'published'";
        }
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch() ?: null;
    }

    public function slugExists($slug, $ignoreId = null)
    {
        if ($ignoreId) {
            $stmt = $this->db->prepare('SELECT id FROM posts WHERE slug = ? AND id <> ?');
            $stmt->execute([$slug, $ignoreId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM posts WHERE slug = ?');
            $stmt->execute([$slug]);
        }
        return (bool) $stmt->fetch();
    }

    // All posts by one user (any status).
    public function byUser($userId)
    {
        $stmt = $this->db->prepare($this->select . ' WHERE p.user_id = ? ORDER BY p.created_at DESC');
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    // All posts (for the admin list).
    public function allForAdmin()
    {
        return $this->db->query($this->select . ' ORDER BY p.created_at DESC')->fetchAll();
    }

    public function create($data)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO posts (title, slug, content, excerpt, category_id, user_id, status)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['content'],
            $data['excerpt'] ?: null,
            $data['category_id'] ?: null,
            $data['user_id'],
            $data['status'],
        ]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare(
            'UPDATE posts SET title = ?, slug = ?, content = ?, excerpt = ?, category_id = ?, status = ?
             WHERE id = ?'
        );
        return $stmt->execute([
            $data['title'],
            $data['slug'],
            $data['content'],
            $data['excerpt'] ?: null,
            $data['category_id'] ?: null,
            $data['status'],
            $id,
        ]);
    }
}
