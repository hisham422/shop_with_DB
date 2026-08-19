<?php
session_start();
require_once '../../inc/conn.php';
if(isset($_GET['id'])  || !empty($_GET['id'])){
    $id = $_GET['id'];
    $query = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $query);
    if(mysqli_num_rows($result) != 1){
        $_SESSION['errors'][] = "Product not found.";
        header("Location: ../view/allProduct.php");
        exit();
    }
    $product = mysqli_fetch_assoc($result);
    $oldImage = "../upload/" . $product['image'];


    $query="DELETE FROM products WHERE id = $id";
    $result = mysqli_query($conn, $query);

    if(mysqli_affected_rows($conn) == 0){
        $_SESSION['errors'][] = "Something went wrong.";
        header("Location: ../view/allProduct.php");
        exit();
    }
    
    if (file_exists($oldImage)) {
        unlink($oldImage);
    }

    $_SESSION['success'] = "Product deleted successfully.";
    header("Location: ../view/allProduct.php");




}else{
    $_SESSION['errors'][] = "Something went wrong.";
    header("Location: ../view/allProduct.php");
    exit();
    
}