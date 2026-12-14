<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\ProductImageModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    protected $productModel;
    protected $categoryModel;
    protected $imageModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
        $this->imageModel    = new ProductImageModel();
    }

    public function index()
    {
        $products = $this->productModel
            ->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id_category = products.id_category')
            ->orderBy('products.id_product', 'DESC')
            ->findAll();

        return view('admin/products/index', [
            'products' => $products
        ]);
    }

    public function create()
    {
        return view('admin/products/create', [
            'categories' => $this->categoryModel->findAll()
        ]);
    }

    public function store()
    {
        $rules = [
            'id_category' => 'required|is_natural_no_zero',
            'name'        => 'required|min_length[3]|max_length[150]',
            'price'       => 'required|decimal',
            'stock'       => 'required|is_natural'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name = trim($this->request->getPost('name'));

        $id = $this->productModel->insert([
            'id_category' => $this->request->getPost('id_category'),
            'name'        => $name,
            'slug'        => url_title($name, '-', true) . '-' . time(),
            'description' => $this->request->getPost('description'),
            'price'       => $this->request->getPost('price'),
            'stock'       => $this->request->getPost('stock'),
            'status'      => $this->request->getPost('status')
        ]);

        $this->saveImages($id);

        return redirect()->to('/admin/products')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('admin/products/edit', [
            'product'    => $product,
            'categories' => $this->categoryModel->findAll(),
            'images'     => $this->imageModel->where('id_product', $id)->findAll()
        ]);
    }

    public function update($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            throw PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'id_category' => 'required|is_natural_no_zero',
            'name'        => 'required|min_length[3]|max_length[150]',
            'price'       => 'required|decimal',
            'stock'       => 'required|is_natural'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $name = trim($this->request->getPost('name'));

        $this->productModel->update($id, [
            'id_category' => $this->request->getPost('id_category'),
            'name'        => $name,
            'slug'        => url_title($name, '-', true) . '-' . $id,
            'description' => $this->request->getPost('description'),
            'price'       => $this->request->getPost('price'),
            'stock'       => $this->request->getPost('stock'),
            'status'      => $this->request->getPost('status')
        ]);

        $this->saveImages($id);

        return redirect()->to('/admin/products')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete($id)
    {
        $product = $this->productModel->find($id);
        if (!$product) {
            return redirect()->back()
                ->with('error', 'Produk tidak ditemukan.');
        }

        $images = $this->imageModel->where('id_product', $id)->findAll();
        foreach ($images as $image) {
            $path = FCPATH . 'uploads/products/' . $image['image'];
            if (is_file($path)) {
                unlink($path);
            }
        }

        $this->productModel->delete($id);

        return redirect()->to('/admin/products')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function saveImages($productId)
    {
        $files = $this->request->getFileMultiple('images');
        if (!$files) {
            return;
        }

        $directory = FCPATH . 'uploads/products/';
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        foreach ($files as $file) {
            if (!$file->isValid() || $file->hasMoved()) {
                continue;
            }
            if (!in_array($file->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'])) {
                continue;
            }
            if ($file->getSizeByUnit('mb') > 2) {
                continue;
            }

            $filename = $file->getRandomName();
            $file->move($directory, $filename);

            $this->imageModel->insert([
                'id_product' => $productId,
                'image'      => $filename,
                'is_primary' => 0
            ]);
        }
    }
}