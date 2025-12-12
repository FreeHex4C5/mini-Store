<?php

interface IProduct {
    public function getListFromFile($filePath);
    public function getListFromDb($pdo);
}

?>
