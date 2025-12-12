<?php

class CategoryService {
    private $filePath;

    public function __construct($filePath = "categories.json") {
        $this->filePath = $filePath;
    }

    public function getListByFile() {
        if (!file_exists($this->filePath)) {
            return [];
        }
        $data = file_get_contents($this->filePath);
        $categories = json_decode($data, true);
        return $categories ?: [];
    }
}
?>