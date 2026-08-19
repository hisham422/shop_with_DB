<?php
session_start();
require_once '../../inc/conn.php';
if(isset($_POST['addProduct'])){
    $cat = trim(htmlspecialchars($_POST['cat']));
    $title = trim(htmlspecialchars($_POST['title']));
    $desc = trim(htmlspecialchars($_POST['desc']));
    $price = trim(htmlspecialchars($_POST['price']));
    $quantity = trim(htmlspecialchars($_POST['quantity']));
    $image =$_FILES['img'];
    $imgeName = $image['name'];
    $imageTmp = $image['tmp_name'];
    $ext = pathinfo($imgeName, PATHINFO_EXTENSION);
    $extentions = ['jpg','jpeg','png','gif','webp'];


    $errors = [];
    if(empty($cat)){
        $errors[]= "Category is required";
    }
    if(empty($title)){
        $errors[]= "Title is required";
    }
    if(empty($desc)){
        $errors[]= "Description is required";
    }
    if(empty($price)){
        $errors[]= "Price is required";
    }
    if(empty($quantity)){
        $errors[]= "Quantity is required";
    }
    if(empty($image['name'])){
        $errors[] = "Image is required";
    }elseif(!in_array($ext,$extentions)){
        $errors[] = "Invalid image format";
    }

    if(!empty($errors)){
        $_SESSION['errors'] = $errors;
        $_SESSION['data'] = [
            'cat' => $cat,
            'title' => $title,
            'desc' => $desc,
            'price' => $price,
            'quantity' => $quantity
        ];
        header("Location: ../view/addProduct.php");
        exit();
    }
    $imageNewName = uniqid() . '.' . $ext;

    $query = "INSERT INTO products (title,description,price,quantity,image,category_id) VALUES ('$title','$desc','$price','$quantity','$imageNewName','$cat')";
    $result = mysqli_query($conn,$query);
    if($result){
        move_uploaded_file($imageTmp, '../upload/' . $imageNewName);
        $_SESSION['success'] = "Product added successfully";
        header("Location: ../view/addProduct.php");
        exit();
    }else{
        $_SESSION['errors'] = ["Failed to add product"];
        $_SESSION['data'] = [
            'cat' => $cat,
            'title' => $title,
            'desc' => $desc,
            'price' => $price,
            'quantity' => $quantity
        ];
        header("Location: ../view/addProduct.php");
        exit();
    }

}