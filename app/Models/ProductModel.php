<?php
namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'description', 'price', 'image_url', 'whatsapp_text', 'created_at'];
    protected $returnType = 'array';
    protected $useTimestamps = false;
}
