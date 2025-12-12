<?php
class ProductRepository {
    private $pdo;

    public function __construct($dsn, $user, $pass) {
        $options = [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION];
        $this->pdo = new PDO($dsn, $user, $pass, $options);
    }

    // Create
    public function create($name, $email) {
        $stmt = $this->pdo->prepare("INSERT INTO products (name, email) VALUES (?, ?)");
        return $stmt->execute([$name, $email]);
    }

    // Read all
    public function getAll() {
        $stmt = $this->pdo->query("SELECT * FROM products");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Read by ID
    public function getById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM products WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update
    public function update($id, $name, $email) {
        $stmt = $this->pdo->prepare("UPDATE products SET name=?, email=? WHERE id=?");
        return $stmt->execute([$name, $email, $id]);
    }

    // Delete
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM products WHERE id=?");
        return $stmt->execute([$id]);
    }
}
?>
