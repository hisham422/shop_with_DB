<?php

include "../view/header.php";
require_once "../../inc/conn.php";
$query = "SELECT * FROM categories";
$result = mysqli_query($conn,$query);
if(mysqli_num_rows($result) == 0){
  $categories = null;
}else{
  $categories = mysqli_fetch_all($result,MYSQLI_ASSOC);
}

include "../view/sidebar.php";
include "../view/navbar.php";
?>

      <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="row w-100 m-0">
          <div class="content-wrapper full-page-wrapper d-flex align-items-center auth login-bg">
            <div class="card col-lg-4 mx-auto">
              <?php require_once "../../inc/error.php"; ?>
              <?php require_once "../../inc/success.php"; ?>

              <div class="card-body px-5 py-5">
                <h3 class="card-title text-left mb-3">Add Product</h3>
                <form method="POST" action="../handle/addProducthandle.php" enctype="multipart/form-data">
                  <div class="form-group">
                    <select name="cat" class="form-control p_input">
                      <option value="">Select Category</option>
                      <?php if($categories): ?>
                        <?php foreach($categories as $category): ?>
                          <option value="<?= $category['id'] ?>"><?= $category['title'] ?></option>
                        <?php endforeach; ?>
                      <?php endif; ?>
                    </select>
                  </div>
                  <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" class="form-control p_input">
                  </div>
                  <div class="form-group">
                    <label>Description</label>
                    <input type="text" name="desc" class="form-control p_input">
                  </div>
                  <div class="form-group">
                    <label>Price</label>
                    <input type="number" name="price" class="form-control p_input">
                  </div>
                  <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" name="quantity" class="form-control p_input">
                  </div>
                  <div class="form-group">
                    <label>Image</label>
                    <input type="file" name="img" class="form-control p_input">
                  </div>
                  <div class="text-center">
                    <button type="submit" name="addProduct" class="btn btn-primary btn-block enter-btn">Add</button>
                  </div>
                
                </form>
              </div>
            </div>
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