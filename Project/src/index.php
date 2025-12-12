<?php
require_once __DIR__ . "/Model/Product.php";
require_once __DIR__ . "/Model/Product.Category.php";
require_once __DIR__ . "/Interface/IProduct.php";
require_once __DIR__ . "/Service/Product.Service.php";
require_once __DIR__ . "/Controller/Product.Controller.php";
require_once __DIR__ . "/Service/CategoryService.php";
require_once __DIR__ . "/Controller/CategoryController.php";

$serviceProduct = new ProductService();
$controllerProduct = new ProductController($serviceProduct);

$serviceCategory = new CategoryService();
$controllerCategory = new CategoryController($serviceCategory);


// گرفتن مسیر از URL
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// روتر ساده
// روتر ساده
switch (true) {
    case ($path === '/products'):
        $controllerProduct->get(); // لیست همه محصولات
        break;

    case (preg_match('#^/products/(\d+)$#', $path, $matches)):
        $id = $matches[1];
        $controllerProduct->getById($id); // محصول با id مشخص
        break;

    case ($path === '/categories'):
        $controllerCategory->get(); // لیست همه دسته‌بندی‌ها
        break;

    case (preg_match('#^/categories/(\d+)$#', $path, $matches)):
        $id = $matches[1];
        $controllerCategory->getById($id); // دسته‌بندی با id مشخص
        break;

    default:
        http_response_code(404);
        echo json_encode(["error" => "Route not found"]);
        break;
}


?>