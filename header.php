<?php 
session_start(); // Starts the session to track user data across pages 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>E-commerce Store</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <style>
        .header-bg {
            background: url('images/imag0.jpg') no-repeat center center;
            background-size: cover;
            height: 250px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <a class="navbar-brand" href="index.php">MyStore</a>
  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
      <li class="nav-item"><a class="nav-link" href="products.php">All Products</a></li>
      <li class="nav-item"><a class="nav-link" href="account.php">Account</a></li>
      <?php if(isset($_SESSION['user'])): ?>
        <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Logout</a></li>
      <?php endif; ?>
    </ul>
  </div>
</nav>

<div class="header-bg">
    <h1>Welcome to our store</h1>
</div>