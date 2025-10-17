<?php
// ===== Class User =====
class User {
    private $name;

    public function __construct($name) {
        $this->name = $name;
    }

    public function setName($name) {
        $this->name = $name;
    }

    public function getName() {
        return $this->name;
    }
}

// ===== Class Product =====
class Product {
    private $productName;
    private $price;

    public function __construct($productName, $price) {
        $this->productName = $productName;
        $this->price = $price;
    }

    public function setProductName($productName) {
        $this->productName = $productName;
    }

    public function getProductName() {
        return $this->productName;
    }

    public function setPrice($price) {
        $this->price = $price;
    }

    public function getPrice() {
        return $this->price;
    }
}

// ===== Class Order =====
class Order {
    private $user;
    private $product;
    private $quantity;

    public function __construct($user, $product, $quantity) {
        $this->user = $user;
        $this->product = $product;
        $this->quantity = $quantity;
    }

    public function getTotal() {
        return $this->product->getPrice() * $this->quantity;
    }

    public function showOrder() {
        echo "Nama User: " . $this->user->getName() . "<br>";
        echo "Produk: " . $this->product->getProductName() . "<br>";
        echo "Harga Satuan: " . number_format($this->product->getPrice(), 2, ',', '.') . "<br>";
        echo "Jumlah: " . $this->quantity . "<br>";
        echo "Total Harga: " . number_format($this->getTotal(), 2, ',', '.') . "<br>";
    }
}

// ===== Program Utama =====
$user = new User("Widianto");
$product = new Product("Laptop", 100000);
$order = new Order($user, $product, 2);

// Tampilkan hasil
$order->showOrder();
?>
