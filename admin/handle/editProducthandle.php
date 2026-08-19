<?php

session_start();
require_once '../../inc/conn.php';

if (isset($_POST['editProduct'])) {

    $id = (int) $_POST['id'];
    $cat = trim($_POST['cat']);
    $title = trim($_POST['title']);
    $desc = trim($_POST['desc']);
    $price = trim($_POST['price']);
    $quantity = trim($_POST['quantity']);

    $image = $_FILES['img'];

    $imageName = $image['name'];
    $imageTmp = $image['tmp_name'];

    $ext = strtolower(
        pathinfo($imageName, PATHINFO_EXTENSION)
    );

    $extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    $errors = [];


    if (empty($cat)) {
        $errors[] = "Category is required";
    }

    if (empty($title)) {
        $errors[] = "Title is required";
    }

    if (empty($desc)) {
        $errors[] = "Description is required";
    }

    if (empty($price)) {
        $errors[] = "Price is required";
    }

    if (empty($quantity)) {
        $errors[] = "Quantity is required";
    }


    if (!empty($imageName)) {

        if ($image['error'] != 0) {
            $errors[] = "Failed to upload image";
        }

        if (!in_array($ext, $extensions)) {
            $errors[] = "Invalid image format";
        }
    }


    if (!empty($errors)) {

        $_SESSION['errors'] = $errors;

        $_SESSION['data'] = [
            'cat' => $cat,
            'title' => $title,
            'desc' => $desc,
            'price' => $price,
            'quantity' => $quantity
        ];

        header("Location: ../view/editProduct.php?id=" . $id);
        exit();
    }


    $query = "SELECT * FROM products WHERE id=$id";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) != 1) {

        $_SESSION['errors'] = ["Product not found"];

        header("Location: ../view/allProduct.php");

        exit();

    }

    $product = mysqli_fetch_assoc($result);



    $query = "SELECT * FROM categories WHERE id=$cat";

    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) != 1) {

        $_SESSION['errors'] = ["Category not found"];

        header("Location: ../view/editProduct.php?id=" . $id);

        exit();
    }



    if (!empty($imageName)) {

        $oldImage = "../upload/" . $product['img'];

        $imageNewName = uniqid() . "." . $ext;

    } else {

        $imageNewName = $product['img'];
    }



    $query = "UPDATE products SET
                title='$title',
                description='$desc',
                price='$price',
                quantity='$quantity',
                image='$imageNewName',
                category_id='$cat'
              WHERE id=$id";

    $result = mysqli_query($conn, $query);


    if ($result) {

        if (!empty($imageName)) {

            if (move_uploaded_file(
                $imageTmp,
                "../upload/" . $imageNewName
            )) {

                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }

            }
        }

        $_SESSION['success'] = "Product updated successfully";

        header("Location: ../view/editProduct.php?id=" . $id);

        exit();

    } else {

        $_SESSION['errors'] = [
            "Failed to update product"
        ];

        header("Location: ../view/editProduct.php?id=" . $id);

        exit();
    }
}