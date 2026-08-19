<?php

include "../view/header.php";
require_once "../../inc/conn.php";
$query = "SELECT products.* , categories.title as category_name FROM products INNER JOIN categories ON products.category_id = categories.id";
    $result = mysqli_query($conn, $query);
    if(mysqli_num_rows($result) != 0){
        $products = mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
include "../view/sidebar.php";
include "../view/navbar.php";

?>

      <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="row w-100 m-0">
          <div class="content-wrapper full-page-wrapper d-flex align-items-center auth login-bg">
            <!-- <div class="card col-lg-4 mx-auto"> -->

              <div class="card-body px-5 py-5">
                <h3 class="card-title text-left mb-3">All Products</h3>
                <?php if(empty($products)): ?>
                  <p>No products found.</p>
                <?php else: ?>
                <table class="table table-dark table-hover">
                  <thead>
                    <tr>
                      <th scope="col">#</th>
                      <th scope="col">Category</th>
                      <th scope="col">Title</th>
                      <th scope="col">Price</th>
                      <th scope="col">Quantity</th>
                      <th scope="col">Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($products as $product): ?>
                    <tr>
                      <th scope="row"><?= $product['id'] ?></th>
                      <td><?= $product['category_name'] ?></td>
                      <td><?= $product['title'] ?></td>
                      <td><?= $product['price'] ?></td>
                      <td><?= $product['quantity'] ?></td>
                      <td>
                        <a href="editProduct.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                        <a href="../handle/deleteProduct.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-danger">Delete</a>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
                <?php endif; ?>

              </div>
            <!-- </div> -->
          </div>
          <!-- content-wrapper ends -->
        </div>
        <!-- row ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>

<?php 
include "../view/footer.php";
 ?>