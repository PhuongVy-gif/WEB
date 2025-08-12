
<?php
session_start();
include 'header.php';
include 'config/database.php';
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
// Process add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $pid = intval($_POST['product_id']);
    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
    if (!isset($_SESSION['cart'][$pid])) {
        $_SESSION['cart'][$pid] = 1;
    } else {
        $_SESSION['cart'][$pid]++;
    }
    echo '<script>setTimeout(function(){toastr.success("Đã thêm vào giỏ hàng!");}, 300);</script>';
}
$stmt = $conn->prepare('SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?');
$stmt->execute([$product_id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$product) {
    echo '<div class="container py-5"><div class="alert alert-danger">Product not found.</div></div>';
    include 'footer.php';
    exit();
}
$stmt = $conn->prepare('SELECT * FROM product_images WHERE product_id = ?');
$stmt->execute([$product_id]);
$images = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!--start page content-->
<div class="page-content">
  <!--start breadcrumb-->
  <div class="py-4 border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="index.php">Home</a></li>
          <li class="breadcrumb-item"><a href="categories.php?id=<?php echo $product['category_id']; ?>">Category</a></li>
          <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($product['name']); ?></li>
        </ol>
      </nav>
    </div>
  </div>
  <!--end breadcrumb-->

  <!--start product details-->
  <section class="py-4">
    <div class="container">
      <div class="row g-4">
        <div class="col-12 col-xl-7">
          <div class="product-images">
            <div class="product-zoom-images">
              <div class="row row-cols-2 g-3">
                <div class="col">
                  <div class="img-thumb-container overflow-hidden position-relative" data-fancybox="gallery" data-src="assets/images/product-images/<?php echo htmlspecialchars($product['thumbnail']); ?>">
                    <img src="assets/images/product-images/<?php echo htmlspecialchars($product['thumbnail']); ?>" class="img-fluid" alt="Thumbnail">
                  </div>
                </div>
                <?php foreach ($images as $img): ?>
                <div class="col">
                  <div class="img-thumb-container overflow-hidden position-relative" data-fancybox="gallery" data-src="assets/images/product-images/<?php echo htmlspecialchars($img['image_url']); ?>">
                    <img src="assets/images/product-images/<?php echo htmlspecialchars($img['image_url']); ?>" class="img-fluid" alt="Product image">
                  </div>
                </div>
                <?php endforeach; ?>
              </div><!--end row-->
            </div>
          </div>
        </div>
        <div class="col-12 col-xl-5">
          <div class="product-info">
            <h4 class="product-title fw-bold mb-1"><?php echo htmlspecialchars($product['name']); ?></h4>
            <p class="mb-0"><?php echo htmlspecialchars($product['descriptions']); ?></p>
            <div class="product-rating">
              <div class="hstack gap-2 border p-1 mt-3 width-content">
                <div><span class="rating-number">4.8</span><i class="bi bi-star-fill ms-1 text-warning"></i></div>
                <div class="vr"></div>
                <div>162 Ratings</div>
              </div>
            </div>
            <hr>
            <div class="product-price d-flex align-items-center gap-3">
              <div class="h4 fw-bold">$<?php echo number_format($product['price'],2); ?></div>
              <div class="h5 fw-light text-muted text-decoration-line-through">$<?php echo number_format($product['price']*1.5,2); ?></div>
              <div class="h4 fw-bold text-danger">(<?php echo rand(10,70); ?>% off)</div>
            </div>
            <p class="fw-bold mb-0 mt-1 text-success">inclusive of all taxes</p>

            <div class="cart-buttons mt-3">
              <div class="buttons d-flex flex-column flex-lg-row gap-3 mt-4">
                <form method="post" class="col-lg-6">
                  <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                  <button type="submit" name="add_to_cart" class="btn btn-lg btn-dark btn-ecomm px-5 py-3 w-100"><i class="bi bi-basket2 me-2"></i>Add to Bag</button>
                </form>
                <a href="javascript:;" class="btn btn-lg btn-outline-dark btn-ecomm px-5 py-3"><i class="bi bi-suit-heart me-2"></i>Wishlist</a>
              </div>
            </div>
            <hr class="my-3">
            <div class="product-info">
              <h6 class="fw-bold mb-3">Product Details</h6>
              <p class="mb-1"><?php echo htmlspecialchars($product['descriptions']); ?></p>
            </div>
          </div>
        </div>
      </div><!--end row-->
    </div>
  </section>


  <!--start product details-->
  <section class="section-padding">
    <div class="container">
      <div class="separator pb-3">
        <div class="line"></div>
        <h3 class="mb-0 h3 fw-bold">Similar Products</h3>
        <div class="line"></div>
      </div>
      <?php
// Get 10 products in the same category, excluding the current product
      $stmt = $conn->prepare('SELECT * FROM products WHERE category_id = ? AND id != ? ORDER BY created_at DESC LIMIT 10');
      $stmt->execute([$product['category_id'], $product['id']]);
      $similar_products = $stmt->fetchAll(PDO::FETCH_ASSOC);
      ?>
      <div class="similar-products">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 row-cols-xxl-5 g-4">
          <?php foreach ($similar_products as $sp): ?>
          <div class="col">
            <a href="product-details.php?id=<?php echo $sp['id']; ?>">
              <div class="card rounded-0">
                <img src="assets/images/product-images/<?php echo htmlspecialchars($sp['thumbnail']); ?>" alt="<?php echo htmlspecialchars($sp['name']); ?>" class="card-img-top rounded-0" style="height:180px;object-fit:cover;">
                <div class="card-body border-top">
                  <h5 class="mb-0 fw-bold product-short-title" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="<?php echo htmlspecialchars($sp['name']); ?>"><?php echo htmlspecialchars($sp['name']); ?></h5>
                  <div class="product-price d-flex align-items-center gap-3 mt-2">
                    <div class="h6 fw-bold">$<?php echo number_format($sp['price'],2); ?></div>
                    <div class="h6 fw-light text-muted text-decoration-line-through">$<?php echo number_format($sp['price']*1.5,2); ?></div>
                    <div class="h6 fw-bold text-danger">(<?php echo rand(10,70); ?>% off)</div>
                  </div>
                </div>
              </div>
            </a>
          </div>
          <?php endforeach; ?>
        </div>
        <!--end row-->
      </div>
    </div>
  </section>
  <!--end product details-->


</div>
<!--end page content-->


<?php include 'footer.php'; ?>