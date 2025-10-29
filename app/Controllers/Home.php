<?php
namespace App\Controllers;

use App\Controllers\BaseController;

class Home extends BaseController
{
    public function index()
    {
        // Simple landing page that links to the existing catalog
        echo view('home/landing');
    }

    public function catalog()
    {
        // Reuse the Catalog controller's index by redirecting
        return redirect()->to(site_url('catalog'));
    }
}
