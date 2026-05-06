<?php 
include 'header.php'; 
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    if (!isset($_SESSION['user'])) {
        // Case 1: Simple Login [cite: 13]
        if (empty($_POST['email'])) $errors[] = "Email is required";
        if (strlen($_POST['password']) < 5) $errors[] = "Password too short";

        if (empty($errors)) {
            $_SESSION['user'] = $_POST['email'];  
            header("Location: products.php"); 
        }
    } else {
        
        if (empty($_POST['username'])) $errors[] = "Username is required";
        if (!filter_var($_POST['fb_url'], FILTER_VALIDATE_URL)) $errors[] = "Invalid FB URL";

        if (empty($errors)) {
            $_SESSION['full_data'] = $_POST; 
            header("Location: index.php"); 
        }
    }
}
?>

<div class="container mt-5">
    <?php foreach($errors as $error) echo "<div class='alert alert-danger'>$error</div>"; ?>

    <?php if(!isset($_SESSION['user'])): ?>
        <form method="POST" class="w-50 mx-auto">
            <h3>Login</h3>
            <input type="email" name="email" class="form-control mb-2" placeholder="Email">
            <input type="password" name="password" class="form-control mb-2" placeholder="Password">
            <button class="btn btn-primary">Submit</button>
        </form>
    <?php else: ?>
        <form method="POST" class="w-50 mx-auto">
            <h3>Update Profile</h3>
            <input type="text" name="username" class="form-control mb-2" placeholder="Username">
            <input type="email" name="email" class="form-control mb-2" placeholder="Email">
            <input type="text" name="phone" class="form-control mb-2" placeholder="Phone">
            <input type="text" name="fb_url" class="form-control mb-2" placeholder="Facebook URL">
            <button class="btn btn-success">Save Profile</button>
        </form>
    <?php endif; ?>
</div>