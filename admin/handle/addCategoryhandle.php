<?php
session_start();
require_once '../../inc/conn.php';
if(isset($_POST['addCategory'])){
    $title = $_POST['title'];

    $errors = [];
    if(empty($title)){
        $errors[]= "Title is required";
    }elseif(strlen($title) > 250){
        $errors[]= "Title must be less than 250 characters";
    }

    if(!empty($errors)){
        $_SESSION['errors'] = $errors;
        $_SESSION['title'] = $title;
        header("Location: ../view/addCategory.php");
        exit();
    }

    $query = "INSERT INTO categories (title) VALUES ('$title')";
    $result = mysqli_query($conn,$query);
    if($result){
        $_SESSION['success'] = "Category added successfully";
        header("Location: ../view/addCategory.php");
        exit();
    }
    


}