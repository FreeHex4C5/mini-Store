<?php
require_once __DIR__ . "/../Service/CategoryService.php";

class CategoryController {
    private $service;

    public function __construct($service) {
        $this->service = $service;
    }

    public function get() {
        $categories = $this->service->getListByFile();

        header("Content-Type: application/json");
        echo json_encode($categories);
    }
}
?>