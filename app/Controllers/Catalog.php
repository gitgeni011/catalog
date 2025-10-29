<?php
namespace App\Controllers;

use App\Models\ProductModel;

class Catalog extends BaseController
{
    public function index()
    {
        $model = new ProductModel();
        $products = $model->orderBy('created_at', 'DESC')->findAll();

        // Load site settings via helper (prefers DB, then file, then env)
        $settings = site_settings();

        $data = [
            'products' => $products,
            'waNumber' => $settings['wa_number'] ?? '6280000000000',
            'site_title' => $settings['site_title'] ?? 'Katalog',
            'site_logo' => $settings['logo'] ?? null,
            'site_banner' => $settings['banner'] ?? null,
        ];

        echo view('catalog/index', $data);
    }
}
