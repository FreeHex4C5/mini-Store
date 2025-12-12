<?php
class ProductService {
    private $filePath;

    public function __construct($filePath = "products.json") {
        $this->filePath = $filePath;
    }

    // گرفتن لیست از فایل JSON
    public function getListByFile() {
        if (!file_exists($this->filePath)) {
            return [];
        }
        $data = file_get_contents($this->filePath);
        $products = json_decode($data, true);
        return $products ?: [];
    }

      // گرفتن یک محصول با id
    public function getById($id) {
        $products = $this->getListByFile();
        foreach ($products as $product) {
            if ($product['id'] == $id) {
                return $product;
            }
        }
        return null;
    }
}
?> 