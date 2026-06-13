<?php

namespace App\Models;

use App\Core\Model;

class Category extends Model
{
    protected $table = 'categories';

    public function all()
    {
        return $this->db->query('SELECT * FROM categories ORDER BY name ASC')->fetchAll();
    }

    public function findBySlug($slug)
    {
        $stmt = $this->db->prepare('SELECT * FROM categories WHERE slug = ?');
        $stmt->execute([$slug]);
        return $stmt->fetch() ?: null;
    }

    public function slugExists($slug, $ignoreId = null)
    {
        if ($ignoreId) {
            $stmt = $this->db->prepare('SELECT id FROM categories WHERE slug = ? AND id <> ?');
            $stmt->execute([$slug, $ignoreId]);
        } else {
            $stmt = $this->db->prepare('SELECT id FROM categories WHERE slug = ?');
            $stmt->execute([$slug]);
        }
        return (bool) $stmt->fetch();
    }

    public function create($data)
    {
        $stmt = $this->db->prepare('INSERT INTO categories (name, slug) VALUES (?, ?)');
        $stmt->execute([$data['name'], $data['slug']]);
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $stmt = $this->db->prepare('UPDATE categories SET name = ?, slug = ? WHERE id = ?');
        return $stmt->execute([$data['name'], $data['slug'], $id]);
    }

    // Set category_id to NULL on posts before deleting a category.
    public function detachPosts($id)
    {
        $stmt = $this->db->prepare('UPDATE posts SET category_id = NULL WHERE category_id = ?');
        $stmt->execute([$id]);
    }

    // Categories with a count of their published posts (for the sidebar).
    public function allWithPostCounts()
    {
        $sql = "SELECT c.*, COUNT(p.id) AS post_count
                FROM categories c
                LEFT JOIN posts p ON p.category_id = c.id AND p.status = 'published'
                GROUP BY c.id
                ORDER BY c.name ASC";
        return $this->db->query($sql)->fetchAll();
    }
}
