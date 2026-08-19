<?php require 'inc/header.php';
      require_once 'inc/conn.php';
    if(!isset($_SESSION['userLogin'])|| $_SESSION['userLogin'] == false){
        header("location:login.php");
        exit();
    }

    $query = "SELECT products.* , categories.title as category_name FROM products INNER JOIN categories ON products.category_id = categories.id";
    $result = mysqli_query($conn, $query);
    if(mysqli_num_rows($result) != 0){
        $products = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
    

?>


<!-- Start Hero -->

    <section id="page-header">
        <h2>Super value deals</h2>
        <p>Save more woth coupons & up to 70% off!</p>
    </section>

    <!-- End Hero -->



    <!-- Start New Arrival or productCard Features -->
    <section id="product1" class="section-p1">
        <?php require 'inc/success.php' ?>
        <h2>Featured Products</h2>
        <p>Summer Collection New Modren Desgin</p>
        <?php if(!empty($products)): ?>
        <div class="pro-container">
            <?php foreach ($products as $product): ?>
            <div class="pro" onclick="window.location.href='product.html'">
                <img src="admin/upload/<?= $product['image'] ?>" alt="p1 ">
                <div class="des ">
                    <span><?= $product['category_name'] ?></span>
                    <h5><?= $product['title'] ?></h5>
                    <div class="star ">
                        <i class="fas fa-star "></i>
                        <i class="fas fa-star "></i>
                        <i class="fas fa-star "></i>
                        <i class="fas fa-star "></i>
                        <i class="fas fa-star "></i>
                    </div>
                    <h4>$<?= $product['price'] ?></h4>
                    <a href="# " class="cart "><i class="fas fa-shopping-cart "></i></a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php else: ?>
            <p>No products found.</p>
        <?php endif; ?>
    </section>

    <section id="pagenation" class="section-p1">

        <a href="# ">1</a>
        <a href="# ">2</a>
        <a href="# "><i class="fas fa-long-arrow-alt-right "></i></a>

    </section>

    <section id="newsletter" class="section-p1 section-m1">
        <div class="newstext ">
            <h4>Sign Up For Newletters</h4>
            <p>Get E-mail Updates about our latest shop and <span class="text-warning ">Special Offers.</span></p>
        </div>
        <div class="form ">
            <input type="text " placeholder="Enter Your E-mail... ">
            <button class="normal ">Sign Up</button>
        </div>
    </section>
<?php require 'inc/footer.php' ?>
    