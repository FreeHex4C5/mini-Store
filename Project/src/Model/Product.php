<?php

class Product {
    public $id;
    public $name;
    public $price;
    public $description;
    public $category_id;

    public function __construct($id = null, $name = "", $price = 0, $description = "", $category_id = null) {
        $this->id = $id;
        $this->name = $name;
        $this->price = $price;
        $this->description = $description;
        $this->category_id = $category_id;
    }
}

