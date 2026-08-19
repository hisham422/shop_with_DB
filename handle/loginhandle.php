<?php
session_start();
require_once '../inc/conn.php';
if(isset($_POST['login'])){
    $email = trim(htmlspecialchars($_POST['email']));
    $password = trim(htmlspecialchars($_POST['password']));
    $errors = [];
    if(empty($email)){
        $errors[] = "Email is required";
    }
    else if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $errors[] = "Invalid email format";
    }
    if(empty($password)){
        $errors[] = "Password is required";
    }else if(strlen($password) < 6){
        $errors[] = "Password must be at least 6 characters long";
    }

    if(!empty($errors)){
        $_SESSION['errors'] = $errors;
        $_SESSION['email'] = $email;
        header("location:../login.php");
        exit();
    }


    $query = "SELECT * FROM users WHERE email='$email'";
    $result = mysqli_query($conn,$query);
    if(mysqli_num_rows($result) == 0){
        $_SESSION['errors'] = ['user not found'];
        $_SESSION['email'] = $email;
        header("location:../login.php");
        exit();
    }
    $data = mysqli_fetch_assoc($result);
    $savedpassword = $data['password'];
    if(!password_verify($password,$savedpassword)){
        $_SESSION['errors'] = ['invalid password'];
        $_SESSION['email'] = $email;
        header("location:../login.php");
        exit();
    }
        if($data['role'] == 'admin'){
        $_SESSION['adminLogin'] = true;
        header("location:../admin/../admin/view/layout.php");
        exit();
    }
    $_SESSION['userLogin'] = true;
    $_SESSION['success'] = "Welcome back " . $data['name'];
        header("location:../shop.php");
        exit();


}
?>