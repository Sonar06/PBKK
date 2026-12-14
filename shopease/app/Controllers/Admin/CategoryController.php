<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CategoryController extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        return view('admin/categories/index', [
            'categories' => $this->categoryModel->findAll()
        ]);
    }

    public function create()
    {
        return view('admin/categories/create');
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[3]|max_length[100]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name = trim($this->request->getPost('name'));

        $this->categoryModel->insert([
            'name'        => $name,
            'slug'        => url_title($name, '-', true) . '-' . time(),
            'description' => $this->request->getPost('description')
        ]);

        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/categories/edit', ['category' => $category]);
    }

    public function update($id)
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            throw PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name = trim($this->request->getPost('name'));

        $this->categoryModel->update($id, [
            'name'        => $name,
            'slug'        => url_title($name, '-', true) . '-' . $id,
            'description' => $this->request->getPost('description')
        ]);

        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id)
    {
        $productModel = new ProductModel();
        $hasProducts  = $productModel->where('id_category', $id)->countAllResults();

        if ($hasProducts > 0) {
            return redirect()->back()
                ->with('error', 'Kategori masih memiliki produk dan tidak dapat dihapus.');
        }

        $this->categoryModel->delete($id);

        return redirect()->to('/admin/categories')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}