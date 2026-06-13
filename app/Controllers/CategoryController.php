<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Session;
use App\Models\Category;

// Category management - admin only (guarded by the route middleware).
class CategoryController extends Controller
{
    public function index()
    {
        $this->view('admin.categories.index', [
            'title' => 'Manage Categories',
            'categories' => (new Category())->allWithPostCounts(),
        ], 'admin');
    }

    public function create()
    {
        $this->view('admin.categories.create', ['title' => 'New Category'], 'admin');
    }

    public function store()
    {
        $this->verifyCsrf();

        $name = trim($_POST['name'] ?? '');
        $model = new Category();
        $slug = slugify($name);

        $errors = [];
        if ($name === '') {
            $errors[] = 'Name is required.';
        } elseif ($model->slugExists($slug)) {
            $errors[] = 'A category with a similar name already exists.';
        }

        if ($errors) {
            Session::setOld(['name' => $name]);
            Session::flash('errors', $errors);
            $this->redirect('/admin/categories/create');
        }

        $model->create(['name' => $name, 'slug' => $slug]);
        Session::flash('success', 'Category created.');
        $this->redirect('/admin/categories');
    }

    public function edit($id)
    {
        $category = (new Category())->find($id);
        if (!$category) {
            $this->redirect('/admin/categories');
        }
        $this->view('admin.categories.edit', [
            'title' => 'Edit Category',
            'category' => $category,
        ], 'admin');
    }

    public function update($id)
    {
        $this->verifyCsrf();

        $model = new Category();
        $category = $model->find($id);
        if (!$category) {
            $this->redirect('/admin/categories');
        }

        $name = trim($_POST['name'] ?? '');
        $slug = slugify($name);

        $errors = [];
        if ($name === '') {
            $errors[] = 'Name is required.';
        } elseif ($model->slugExists($slug, $id)) {
            $errors[] = 'A category with a similar name already exists.';
        }

        if ($errors) {
            Session::setOld(['name' => $name]);
            Session::flash('errors', $errors);
            $this->redirect('/admin/categories/' . $id . '/edit');
        }

        $model->update($id, ['name' => $name, 'slug' => $slug]);
        Session::flash('success', 'Category updated.');
        $this->redirect('/admin/categories');
    }

    public function destroy($id)
    {
        $this->verifyCsrf();

        $model = new Category();
        if ($model->find($id)) {
            // Detach posts first so the foreign key doesn't block the delete.
            $model->detachPosts($id);
            $model->delete($id);
            Session::flash('success', 'Category deleted.');
        }
        $this->redirect('/admin/categories');
    }
}
