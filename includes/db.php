<?php
// Database Helper Functions - JSON File System

class Database {
    private $data_dir;
    
    public function __construct() {
        $this->data_dir = __DIR__ . '/../data';
        if (!file_exists($this->data_dir)) {
            mkdir($this->data_dir, 0755, true);
        }
    }
    
    public function read($file) {
        $path = $this->data_dir . '/' . $file . '.json';
        if (!file_exists($path)) {
            return [];
        }
        $content = file_get_contents($path);
        return json_decode($content, true) ?: [];
    }
    
    public function write($file, $data) {
        $path = $this->data_dir . '/' . $file . '.json';
        return file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT));
    }
    
    public function generateId($prefix = 'ID') {
        return $prefix . '-' . strtoupper(bin2hex(random_bytes(8)));
    }
    
    public function findById($file, $id) {
        $data = $this->read($file);
        foreach ($data as $item) {
            if ($item['id'] == $id) {
                return $item;
            }
        }
        return null;
    }
    
    public function findBy($file, $field, $value) {
        $data = $this->read($file);
        foreach ($data as $item) {
            if (isset($item[$field]) && $item[$field] == $value) {
                return $item;
            }
        }
        return null;
    }
    
    public function findAllBy($file, $field, $value) {
        $data = $this->read($file);
        $results = [];
        foreach ($data as $item) {
            if (isset($item[$field]) && $item[$field] == $value) {
                $results[] = $item;
            }
        }
        return $results;
    }
    
    public function insert($file, $record) {
        $data = $this->read($file);
        if (!isset($record['id'])) {
            $record['id'] = $this->generateId();
        }
        $record['created_at'] = date('c');
        $data[] = $record;
        $this->write($file, $data);
        return $record['id'];
    }
    
    public function update($file, $id, $updates) {
        $data = $this->read($file);
        $found = false;
        foreach ($data as &$item) {
            if ($item['id'] == $id) {
                $item = array_merge($item, $updates);
                $item['updated_at'] = date('c');
                $found = true;
                break;
            }
        }
        if ($found) {
            $this->write($file, $data);
            return true;
        }
        return false;
    }
    
    public function delete($file, $id) {
        $data = $this->read($file);
        $data = array_filter($data, function($item) use ($id) {
            return $item['id'] != $id;
        });
        $this->write($file, array_values($data));
        return true;
    }
    
    public function count($file) {
        return count($this->read($file));
    }
    
    public function getAll($file) {
        return $this->read($file);
    }
}

$db = new Database();
?>