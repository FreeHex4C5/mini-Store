<?php

class ProductCategory {
    public $id;
    public $name;

    public function __construct($id = null, $name = "") {
        $this->id = $id;
        $this->name = $name;
    }
}
