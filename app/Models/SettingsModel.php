<?php
namespace App\Models;

use CodeIgniter\Model;

class SettingsModel extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'key';
    protected $returnType = 'array';
    protected $allowedFields = ['key','value'];
    public $useTimestamps = false;

    public function getAllSettings()
    {
        $rows = $this->findAll();
        $out = [];
        foreach ($rows as $r) {
            $out[$r['key']] = $r['value'];
        }
        return $out;
    }

    public function getSetting($key, $default = null)
    {
        $row = $this->find($key);
        if ($row) return $row['value'];
        return $default;
    }

    public function setSetting($key, $value)
    {
        // Upsert
        if ($this->find($key)) {
            return $this->update($key, ['value' => $value]);
        }
        return $this->insert(['key' => $key, 'value' => $value]);
    }
}
