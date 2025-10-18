<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    
    // Xử lý ảnh
    $target_dir = "images/";
    $target_file = $target_dir . basename($_FILES["image"]["name"]);
    
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
        $image = $_FILES["image"]["name"];
        $sql = "INSERT INTO products (name, price, category, image) VALUES ('$name', '$price', '$category', '$image')";

        if ($conn->query($sql) === TRUE) {
            echo "Thêm sản phẩm thành công!";
        } else {
            echo "Lỗi: " . $conn->error;
        }
    } else {
        echo "Lỗi khi tải ảnh lên.";
    }
}
?>
