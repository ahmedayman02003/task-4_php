<?php 

include 'header.php'; 
?>

<div class="jumbotron jumbotron-fluid text-white d-flex align-items-center" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1472851294608-062f824d29cc?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80'); background-size: cover; height: 500px; margin-bottom: 0;">
    <div class="container text-center">
        <h1 class="display-3 font-weight-bold">Welcome to Our Store</h1> 
        <p class="lead">Discover the best products with the highest quality and unbeatable prices.</p>
        <hr class="my-4 border-light">
        
        <?php if(!isset($_SESSION['user'])): ?>
            
            <p>Sign up now to start shopping and manage your profile!</p>
            <a class="btn btn-primary btn-lg px-5 mr-2" href="account.php" role="button">Login / Register</a>
        <?php else: ?>
           
            <p class="lead text-warning">Happy to see you again, <?php echo $_SESSION['user']; ?>!</p>
            <a class="btn btn-success btn-lg px-5" href="products.php" role="button">Start Shopping</a>
        <?php endif; ?>
    </div>
</div>


<div class="container py-5">
    <div class="row text-center">
        <div class="col-md-4">
            <div class="p-4">
                <i class="fas fa-shipping-fast fa-3x mb-3 text-primary"></i>
                <h4>Fast Delivery</h4>
                <p class="text-muted">We deliver your products to your doorstep in record time.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4 border-left border-right">
                <i class="fas fa-shield-alt fa-3x mb-3 text-primary"></i>
                <h4>Secure Payment</h4>
                <p class="text-muted">Your data and payments are always safe with us.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-4">
                <i class="fas fa-headset fa-3x mb-3 text-primary"></i>
                <h4>24/7 Support</h4>
                <p class="text-muted">Our team is ready to help you anytime, anywhere.</p>
            </div>
        </div>
    </div>
</div>


<div class="bg-light py-5">
    <div class="container text-center">
        <h2 class="mb-4">Explore Our Collection</h2>
        <p class="mb-4 text-secondary">Check out our latest 6 products curated just for you.</p>
        <a href="products.php" class="btn btn-outline-primary btn-lg">Go to All Products</a> <!-- رابط يوجه لصفحة المنتجات -->
    </div>
</div>


<footer class="bg-dark text-white py-4 mt-auto">
    <div class="container text-center">
        <p class="mb-0">&copy; 2026 MyStore Ecommerce. All Rights Reserved.</p>
    </div>
</footer>


<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<!-- Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>

</body>
</html>