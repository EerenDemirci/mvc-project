<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Models\Comment;
use App\Models\Post;

class CommentController extends Controller
{
    // Add a comment to a post (logged-in users only).
    public function store($postId)
    {
        $this->requireLogin();
        $this->verifyCsrf();

        $post = (new Post())->find($postId);
        if (!$post) {
            http_response_code(404);
            $this->view('errors.404', ['title' => 'Not Found']);
            return;
        }

        $content = trim($_POST['content'] ?? '');
        if ($content === '') {
            Session::flash('error', 'Comment cannot be empty.');
            $this->redirect('/posts/' . $post['slug'] . '#comments');
        }

        (new Comment())->create([
            'post_id' => $post['id'],
            'user_id' => Auth::id(),
            'content' => $content,
        ]);

        Session::flash('success', 'Comment posted.');
        $this->redirect('/posts/' . $post['slug'] . '#comments');
    }

    // Delete a comment (its author or an admin).
    public function destroy($id)
    {
        $this->requireLogin();
        $this->verifyCsrf();

        $commentModel = new Comment();
        $comment = $commentModel->find($id);

        if ($comment && (Auth::isAdmin() || $comment['user_id'] == Auth::id())) {
            $commentModel->delete($comment['id']);
            Session::flash('success', 'Comment deleted.');
        } else {
            Session::flash('error', 'You can only delete your own comments.');
        }

        $this->back();
    }
}
