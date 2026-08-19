<?php
session_start();
require '../inc/conn.php';


if(isset($_POST['signup'])){
    $name = trim(htmlspecialchars($_POST['name']));
    $email = trim(htmlspecialchars($_POST['email']));
    $password = trim(htmlspecialchars($_POST['password']));
    $phone = trim(htmlspecialchars($_POST['phone']));
    $address = trim(htmlspecialchars($_POST['address']));

    $errors = [];
    if(empty($name) || empty($email) || empty($password) || empty($phone)){
        $errors[] = "All fields are required";
    }
    if(is_numeric($name)){
        $errors[] = "Name must be a string";
    }
    if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $errors[] = "Invalid email format";
    }
    if(strlen($password) < 6){
        $errors[] = "Password must be at least 6 characters long";
    }
    if(strlen($phone) < 11 || !is_numeric($phone)){
        $errors[] = "Phone number must be at least 11 digits and numeric";
    }

    if(!empty($errors)){
        $_SESSION['errors'] = $errors;
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        $_SESSION['phone'] = $phone;
        $_SESSION['address'] = $address;
        header("Location: ../signup.php");
        exit();
    }
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $query = "INSERT INTO users (name, email, password, phone, address) VALUES ('$name', '$email', '$hashedPassword', '$phone', '$address')";
    $result = mysqli_query($conn,$query);
    if($result){
        $_SESSION['success'] = "Registration successful. Please log in.";
        header("Location: ../login.php");
        exit();
    } else {
        $_SESSION['errors'] = ["Registration failed. Please try again."];
        header("Location: ../signup.php");
        exit();
}
}