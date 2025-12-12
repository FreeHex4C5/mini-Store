<?php

require_once __DIR__ . "/../Service/Product.Service.php";

class ProductController {
  public function __construct($service) {
        $this->service = $service;
    }

    public function get() {
        $products = $this->service->getListByFile();

        header("Content-Type: application/json");
        echo json_encode($products);
    }

        public function getById($id) {
        $product = $this->service->getById($id);
        header("Content-Type: application/json");
        if ($product) {
            echo json_encode($product);
        } else {
            http_response_code(404);
            echo json_encode(["error" => "Product not found"]);
        }
    }
}

?>
