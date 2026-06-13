<?php

namespace App\Models;

use App\Core\Model;

class Comment extends Model
{
    protected $table = 'comments';

    // Comments for one post, oldest first, with the commenter's username.
    public function forPost($postId)
    {
        $stmt = $this->db->prepare(
            'SELECT cm.*, u.username AS author_name
             FROM comments cm
             JOIN users u ON u.id = cm.user_id
             WHERE cm.post_id = ?
             ORDER BY cm.created_at ASC'
        );
        $stmt->execute([$postId]);
        return $stmt->fetchAll();
    }

    public function create($data)
    {
        $stmt = $this->db->prepare(
            'INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)'
        );
        $stmt->execute([$data['post_id'], $data['user_id'], $data['content']]);
        return $this->db->lastInsertId();
    }
}
