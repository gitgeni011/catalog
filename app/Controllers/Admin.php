<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Admin extends BaseController
{
    public function products()
    {
        $model = new ProductModel();
        $data['products'] = $model->orderBy('created_at','DESC')->findAll();
        echo view('admin/products/index', $data);
    }

    public function productCreate()
    {
        echo view('admin/products/form');
    }

    public function productStore()
    {
        $model = new ProductModel();

        $rules = [
            'name' => 'required|min_length[3]',
            'price' => 'required|numeric',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imgUrl = '';
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . '../public/uploads/products', $newName);
            $imgUrl = 'uploads/products/' . $newName;
        }

        $model->insert([
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'image_url' => $imgUrl,
            'whatsapp_text' => $this->request->getPost('whatsapp_text'),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('admin/products'))->with('success','Produk berhasil dibuat.');
    }

    public function productEdit($id = null)
    {
        $model = new ProductModel();
        $data['product'] = $model->find($id);
        if (! $data['product']) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan');
        }
        echo view('admin/products/form', $data);
    }

    public function productUpdate($id = null)
    {
        $model = new ProductModel();
        $product = $model->find($id);
        if (! $product) {
            return redirect()->to(site_url('admin/products'))->with('error','Produk tidak ditemukan');
        }

        $rules = [
            'name' => 'required|min_length[3]',
            'price' => 'required|numeric',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $imgUrl = $product['image_url'];
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . '../public/uploads/products', $newName);
            $imgUrl = 'uploads/products/' . $newName;
        }

        $model->update($id, [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price'),
            'image_url' => $imgUrl,
            'whatsapp_text' => $this->request->getPost('whatsapp_text'),
        ]);

        return redirect()->to(site_url('admin/products'))->with('success','Produk berhasil diperbarui.');
    }

    public function productDelete($id = null)
    {
        $model = new ProductModel();
        $product = $model->find($id);
        if ($product) {
            // Optionally remove file
            if (! empty($product['image_url']) && file_exists(WRITEPATH . '../public/' . $product['image_url'])) {
                @unlink(WRITEPATH . '../public/' . $product['image_url']);
            }
            $model->delete($id);
            return redirect()->to(site_url('admin/products'))->with('success','Produk dihapus.');
        }
        return redirect()->to(site_url('admin/products'))->with('error','Produk tidak ditemukan.');
    }

    // Admin settings: edit logo, banner, wa number, site title
    public function settings()
    {
        // Use helper which prefers DB and falls back to settings.json
        $settings = site_settings();
        $data['settings'] = $settings;
        echo view('admin/settings/form', $data);
    }

    public function settingsSave()
    {
        $settingsFile = WRITEPATH . 'settings.json';
        $settings = [];
        if (is_file($settingsFile)) {
            $settings = json_decode(file_get_contents($settingsFile), true) ?: [];
        }

        // Ensure upload directory exists
        $uploadDir = WRITEPATH . '../public/uploads/site';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Handle logo upload
        $file = $this->request->getFile('logo');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName);
            $settings['logo'] = 'uploads/site/' . $newName;
        }

        // Handle banner upload
        $file = $this->request->getFile('banner');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName);
            $settings['banner'] = 'uploads/site/' . $newName;
        }

        // Other fields
        $settings['site_title'] = $this->request->getPost('site_title') ?: ($settings['site_title'] ?? '');
        $settings['wa_number'] = $this->request->getPost('wa_number') ?: ($settings['wa_number'] ?? '');
    // Color settings for landing page text (hex values)
    $settings['hero_text_color'] = $this->request->getPost('hero_text_color') ?: ($settings['hero_text_color'] ?? '#ffffff');
    $settings['feature_title_color'] = $this->request->getPost('feature_title_color') ?: ($settings['feature_title_color'] ?? '#222222');
    $settings['feature_muted_color'] = $this->request->getPost('feature_muted_color') ?: ($settings['feature_muted_color'] ?? '#6c757d');

        // Save settings file
        file_put_contents($settingsFile, json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        // Save to DB as well if possible
        try {
            $model = new \App\Models\SettingsModel();
            // Save each key as string (JSON encode for complex values)
            foreach ($settings as $k => $v) {
                $val = (is_array($v) || is_object($v)) ? json_encode($v, JSON_UNESCAPED_SLASHES) : (string) $v;
                $model->setSetting($k, $val);
            }
        } catch (\Exception $e) {
            // ignore DB errors (e.g., table missing) to avoid breaking save
        }

        return redirect()->to(site_url('admin/settings'))->with('success','Pengaturan disimpan.');
    }
}
