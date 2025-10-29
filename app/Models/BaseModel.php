<?php

namespace App\Models;

use CodeIgniter\Model;

class BaseModel extends Model
{
    // Enable replication by default
    protected $replicateToDb2 = true;

    // Hook into Model events to perform replication in a signature-compatible way
    protected $afterInsert = ['replicateAfterInsert'];
    protected $afterUpdate = ['replicateAfterUpdate'];
    protected $afterDelete = ['replicateAfterDelete'];

    protected function replicateAfterInsert(array $data)
    {
        if (!$this->replicateToDb2) return $data;
        // $data contains ['id' => <id>, 'data' => <array>]
        $row = $data['data'] ?? [];
        // if id present, ensure we include it for replication
        if (isset($data['id'])) {
            $id = $data['id'];
            if (is_array($id) && count($id) === 1) $id = array_shift($id);
            if ($id) $row[$this->primaryKey] = $id;
        }
        $this->doReplicate('insert', $row);
        return $data;
    }

    protected function replicateAfterUpdate(array $data)
    {
        if (!$this->replicateToDb2) return $data;
        // $data contains ['id' => <id|array>, 'data' => <array>, 'result' => bool]
        $id = $data['id'] ?? null;
        $payload = ['id' => $id, 'data' => $data['data'] ?? []];
        $this->doReplicate('update', $payload);
        return $data;
    }

    protected function replicateAfterDelete(array $data)
    {
        if (!$this->replicateToDb2) return $data;
        // $data contains ['id' => <id|array>, 'purge' => bool, 'result' => bool]
        $id = $data['id'] ?? null;
        $payload = ['id' => $id];
        $this->doReplicate('delete', $payload);
        return $data;
    }

    protected function doReplicate($operation, $payload)
    {
        try {
            $db2 = \Config\Database::connect('db2');
            $table = $this->table;

            if ($operation === 'insert') {
                $row = $payload;
                if (is_object($row)) $row = (array) $row;
                $db2->table($table)->insert($row);
            } elseif ($operation === 'update') {
                $id = $payload['id'] ?? null;
                $data = $payload['data'] ?? [];
                if (is_array($id)) {
                    // handle multiple ids
                    $db2->table($table)->whereIn($this->primaryKey, $id)->update($data);
                } elseif ($id) {
                    $db2->table($table)->where($this->primaryKey, $id)->update($data);
                }
            } elseif ($operation === 'delete') {
                $id = $payload['id'] ?? null;
                if (is_array($id)) {
                    $db2->table($table)->whereIn($this->primaryKey, $id)->delete();
                } elseif ($id) {
                    $db2->table($table)->where($this->primaryKey, $id)->delete();
                }
            }
        } catch (\Exception $ex) {
            // log into replication_failures table on primary DB
            try {
                $db = \Config\Database::connect();
                $db->table('replication_failures')->insert([
                    'table_name' => $table,
                    'operation' => $operation,
                    'payload' => json_encode($payload),
                    'error_message' => $ex->getMessage(),
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            } catch (\Exception $e) {
                log_message('error', 'Replication failure and logging also failed: ' . $e->getMessage());
            }
            log_message('error', 'Replication to db2 failed for ' . $table . ' op=' . $operation . ' err=' . $ex->getMessage());
        }
    }
}
