<?php include 'header.php'; ?>

<div class="container mt-5">
    <div class="row">
        <?php
        
        $products = [
            'Laptop' => ['price' => '15000', 'img' => 'images/image1.jpg', 'desc' => 'High performance laptop'],
            'Phone'  => ['price' => '8000', 'img' => 'images/image2.jpg', 'desc' => 'Latest smartphone model'],
            'camira'  => ['price' => '1200', 'img' => 'images/image3.jpg', 'desc' => 'Professional DSLR camera'],
            'watch' => ['price' => '5000', 'img' => 'images/image4.jpg', 'desc' => 'Waterproof smart watch'],
            'Tablet' => ['price' => '12000', 'img' => 'images/image5.jpg', 'desc' => 'Great for readging and design'],
            'Headphones' => ['price' => '600', 'img' => 'images/image6.jpg', 'desc' => 'Noise-canceling headphones']
        ];

        
        foreach($products as $name => $values) {
           echo '
<div class="col-md-4 mb-4">
    <div class="card shadow-sm">
        <img src="'.$values['img'].'" class="card-img-top" style="height: 250px; object-fit: cover;" alt="...">
        <div class="card-body">
            <h5 class="card-title">'.$name.'</h5> 
            <p class="card-text text-muted">'.$values['desc'].'</p>
            <!-- السطر المعدل بالأسفل -->
            <p class="font-weight-bold text-primary">Price: '.$values['price'].' EGP</p> 
        </div>
    </div>
</div>';
        }
        ?>
    </div>
</div>