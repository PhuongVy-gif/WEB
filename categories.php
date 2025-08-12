
<?php
session_start();
include 'header.php';
include 'config/database.php';
// Handle add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
  $product_id = intval($_POST['product_id']);
  if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
  if (!isset($_SESSION['cart'][$product_id])) {
    $_SESSION['cart'][$product_id] = 1;
  } else {
    $_SESSION['cart'][$product_id]++;
  }
  echo '<script>setTimeout(function(){toastr.success("Đã thêm vào giỏ hàng!");}, 300);</script>';
}
?>
<!-- Toastr JS for add to cart notification -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<!--start page content-->
<div class="page-content">


   <!--start breadcrumb-->
   <div class="py-4 border-bottom">
    <div class="container">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0"> 
          <li class="breadcrumb-item"><a href="javascript:;">Home</a></li>
          <li class="breadcrumb-item"><a href="javascript:;">Shop</a></li>
          <li class="breadcrumb-item active" aria-current="page">Shop With Grid</li>
        </ol>
      </nav>
    </div>
   </div>
   <!--end breadcrumb-->


   <!--start product grid-->
   <section class="py-4">
    <h5 class="mb-0 fw-bold d-none">Product Grid</h5>
    <div class="container">
      <div class="btn btn-dark btn-ecomm d-xl-none position-fixed top-50 start-0 translate-middle-y"  data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbarFilter"><span><i class="bi bi-funnel me-1"></i> Filters</span></div>
       <div class="row">
          <div class="col-12 col-xl-3 filter-column">
              <nav class="navbar navbar-expand-xl flex-wrap p-0">
                <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasNavbarFilter" aria-labelledby="offcanvasNavbarFilterLabel">
                  <div class="offcanvas-header">
                    <h5 class="offcanvas-title mb-0 fw-bold text-uppercase" id="offcanvasNavbarFilterLabel">Filters</h5>
                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                  </div>
                  <div class="offcanvas-body">
                    <div class="filter-sidebar">
                      <div class="card rounded-0">
                        <div class="card-header d-none d-xl-block bg-transparent">
                            <h5 class="mb-0 fw-bold">Filters</h5>
                        </div>
                        <div class="card-body">
                          <h6 class="p-1 fw-bold bg-light">Categories</h6>
                            <div class="categories">
                             <div class="categories-wrapper height-1 p-1">
                              <?php
                              // Hiển thị danh mục thực tế
                              include_once 'config/database.php';
                              $stmtCate = $conn->query('SELECT c.id, c.name, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id, c.name ORDER BY c.name ASC');
                              $i = 1;
                              while ($cate = $stmtCate->fetch(PDO::FETCH_ASSOC)):
                              ?>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="<?php echo $cate['id']; ?>" id="chekCate<?php echo $i; ?>">
                                <label class="form-check-label" for="chekCate<?php echo $i; ?>">
                                  <span><?php echo htmlspecialchars($cate['name']); ?></span><span class="product-number">(<?php echo $cate['product_count']; ?>)</span>
                                </label>
                              </div>
                              <?php $i++; endwhile; ?>
                             </div>
                          </div>
                          <hr>
                          <div class="brands">
                            <h6 class="p-1 fw-bold bg-light">Brands</h6>
                             <div class="brands-wrapper height-1 p-1">
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekBrand1">
                                <label class="form-check-label" for="chekBrand1">
                                  <span>ZARA</span><span class="product-number">(1548)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekBrand2">
                                <label class="form-check-label" for="chekBrand2">
                                  <span>LOUIS VUITTON</span><span class="product-number">(478)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekBrand3">
                                <label class="form-check-label" for="chekBrand3">
                                  <span>CHANEL</span><span class="product-number">(689)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekBrand4">
                                <label class="form-check-label" for="chekBrand4">
                                  <span>BALENCIAGA</span><span class="product-number">(987)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekBrand5">
                                <label class="form-check-label" for="chekBrand5">
                                  <span>CÈLINE</span><span class="product-number">(358)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekBrand6">
                                <label class="form-check-label" for="chekBrand6">
                                  <span>GUCCI</span><span class="product-number">(5682)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekBrand7">
                                <label class="form-check-label" for="chekBrand7">
                                  <span>YSL</span><span class="product-number">(5712)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekBrand8">
                                <label class="form-check-label" for="chekBrand8">
                                  <span>PUMA</span><span class="product-number">(657)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekBrand9">
                                <label class="form-check-label" for="chekBrand9">
                                  <span>ADIDAS</span><span class="product-number">(984)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekBrand10">
                                <label class="form-check-label" for="chekBrand10">
                                  <span>NEWBALENCE</span><span class="product-number">(524)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekBrand11">
                                <label class="form-check-label" for="chekBrand11">
                                  <span>GENTLE MONSTER</span><span class="product-number">(168)</span>
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekBrand12">
                                <label class="form-check-label" for="chekBrand12">
                                  <span>RAY-BAN</span><span class="product-number">(279)</span>
                                </label>
                              </div>
                             </div>
                          </div>
                          <hr>
                          <div class="Price">
                            <h6 class="p-1 fw-bold bg-light">Price</h6>
                             <div class="Price-wrapper p-1">
                              <div class="input-group">
                                <input type="text" class="form-control rounded-0" placeholder="$10">
                                <span class="input-group-text bg-section-1 border-0">-</span>
                                <input type="text" class="form-control rounded-0" placeholder="$10000">
                                <button type="button" class="btn btn-outline-dark rounded-0 ms-2"><i class="bi bi-chevron-right"></i></button>
                              </div>
                             </div>
                           </div>
                           <hr>
                           <div class="colors">
                            <h6 class="p-1 fw-bold bg-light">Colors</h6>
                             <div class="color-wrapper height-1 p-1">
                              <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor1">
                                <label class="form-check-label" for="chekColor1">
                                  <i class="bi bi-circle-fill me-1 text-danger"></i><span>Red</span><span class="product-number">(845)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor2">
                                <label class="form-check-label" for="chekColor2">
                                  <i class="bi bi-circle-fill me-1 text-primary"></i><span>Blue</span><span class="product-number">(257)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor3">
                                <label class="form-check-label" for="chekColor3">
                                  <i class="bi bi-circle-fill me-1 text-warning"></i><span>Yellow</span><span class="product-number">(968)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor4">
                                <label class="form-check-label" for="chekColor4">
                                  <i class="bi bi-circle-fill me-1 text-success"></i><span>Green</span><span class="product-number">(478)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor5">
                                <label class="form-check-label" for="chekColor5">
                                  <i class="bi bi-circle-fill me-1 text-info"></i><span>Skyblue</span><span class="product-number">(256)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor6">
                                <label class="form-check-label" for="chekColor6">
                                  <i class="bi bi-circle-fill me-1 text-dark"></i><span>Black</span><span class="product-number">(124)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor7">
                                <label class="form-check-label" for="chekColor7">
                                  <i class="bi bi-circle-fill me-1 text-purple"></i><span>Purple</span><span class="product-number">(897)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor8">
                                <label class="form-check-label" for="chekColor8">
                                  <i class="bi bi-circle-fill me-1 text-orange"></i><span>Orange</span><span class="product-number">(68)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor9">
                                <label class="form-check-label" for="chekColor9">
                                  <i class="bi bi-circle-fill me-1 text-cyane"></i><span>Cyane</span><span class="product-number">(784)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor10">
                                <label class="form-check-label" for="chekColor10">
                                  <i class="bi bi-circle-fill me-1 text-brown"></i><span>Brown</span><span class="product-number">(532)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor11">
                                <label class="form-check-label" for="chekColor11">
                                  <i class="bi bi-circle-fill me-1 text-ten"></i><span>Ten</span><span class="product-number">(532)</span>
                                </label>
                               </div>
                               <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="chekColor12">
                                <label class="form-check-label" for="chekColor12">
                                  <i class="bi bi-circle-fill me-1 text-pink"></i><span>Pink</span><span class="product-number">(452)</span>
                                </label>
                               </div>
                             </div>
                           </div>
                           <hr>
                           <div class="discount">
                            <h6 class="p-1 fw-bold bg-light">Discount Range</h6>
                             <div class="discount-wrapper p-1">
                              <div class="form-check">
                                <input class="form-check-input" name="exampleRadios" type="radio" value="option1" id="chekDisc1">
                                <label class="form-check-label" for="chekDisc1">
                                  10% and Above
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" name="exampleRadios" type="radio" value="option2" id="chekDisc2">
                                <label class="form-check-label" for="chekDisc2">
                                  20% and Above
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" name="exampleRadios" type="radio" value="option3" id="chekDisc3">
                                <label class="form-check-label" for="chekDisc3">
                                  30% and Above
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" name="exampleRadios" type="radio" value="option4" id="chekDisc4">
                                <label class="form-check-label" for="chekDisc4">
                                  40% and Above
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" name="exampleRadios" type="radio" value="option5" id="chekDisc5">
                                <label class="form-check-label" for="chekDisc5">
                                  50% and Above
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" name="exampleRadios" type="radio" value="option6" id="chekDisc6">
                                <label class="form-check-label" for="chekDisc6">
                                  60% and Above
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" name="exampleRadios" type="radio" value="option7" id="chekDisc7">
                                <label class="form-check-label" for="chekDisc7">
                                  70% and Above
                                </label>
                              </div>
                              <div class="form-check">
                                <input class="form-check-input" name="exampleRadios" type="radio" value="option8" id="chekDisc8">
                                <label class="form-check-label" for="chekDisc8">
                                  80% and Above
                                </label>
                              </div>
                              </div>
                            </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </nav>
          </div>
          <div class="col-12 col-xl-9">
            <div class="shop-right-sidebar">
              <div class="card rounded-0">
                <div class="card-body p-2">
                  <div class="d-flex align-items-center justify-content-between bg-light p-2">
                     <div class="product-count">657 Items Found</div>
                     <div class="view-type hstack gap-2 d-none d-xl-flex">
                      <p class="mb-0">Grid</p>
                      <div>
                        <a href="shop-grid.html" class="grid-type-3 d-flex gap-1">
                          <span></span>
                          <span></span>
                          <span></span>
                        </a>
                      </div>
                      <div>
                        <a href="shop-grid-type-4.html" class="grid-type-3 d-flex gap-1 active">
                        <span></span>
                        <span></span>
                        <span></span>
                        <span></span>
                        </a>
                      </div>
                   </div>
                     <form>
                      <div class="input-group">
                        <span class="input-group-text bg-transparent rounded-0 border-0">Sort By</span>
                        <select class="form-select rounded-0">
                          <option selected>Whats'New</option>
                          <option value="1">Popularity</option>
                          <option value="2">Better Discount</option>
                          <option value="3">Price : Hight to Low</option>
                          <option value="4">Price : Low to Hight</option>
                          <option value="5">Custom Rating</option>
                        </select>
                      </div>
                    </form> 
                  </div>
                </div>
              </div>

              <div class="product-grid mt-4">
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
                  <?php
                  include 'config/database.php';
                  $category_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
                  if ($category_id > 0) {
                    $stmt = $conn->prepare('SELECT * FROM products WHERE category_id = ? ORDER BY created_at DESC');
                    $stmt->execute([$category_id]);
                  } else {
                    $stmt = $conn->query('SELECT * FROM products ORDER BY created_at DESC');
                  }
                  $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                  foreach ($products as $prod):
                  ?>
                  <div class="col">
                    <div class="card border shadow-none">
                      <div class="position-relative overflow-hidden" style="height:220px;display:flex;align-items:center;justify-content:center;">
                        <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0" style="z-index:3;">
                          <a href="javascript:;"><i class="bi bi-heart"></i></a>
                          <form method="post" style="display:inline;">
                            <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">
                            <button type="submit" name="add_to_cart" class="btn btn-link p-0 border-0"><i class="bi bi-basket3"></i></button>
                          </form>
                        </div>
                        <a href="product-details.php?id=<?php echo $prod['id']; ?>">
                          <?php if ($prod['thumbnail']): ?>
                            <img src="assets/images/product-images/<?php echo htmlspecialchars($prod['thumbnail']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($prod['name']); ?>" style="height:180px;object-fit:cover;max-width:100%;">
                          <?php else: ?>
                            <img src="assets/images/product-images/no-image.png" class="card-img-top" alt="No image" style="height:180px;object-fit:cover;max-width:100%;">
                          <?php endif; ?>
                        </a>
                      </div>
<style>
.product-options {
  left: 0;
  right: 0;
  bottom: 0;
  position: absolute;
  z-index: 3;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  background: rgba(255,255,255,0.85);
  padding: 8px 0;
  transition: opacity 0.3s;
  opacity: 0;
}
.card:hover .product-options {
  opacity: 1;
}
.product-options a, .product-options button {
  color: #222;
  font-size: 1.25rem;
  background: none;
  border: none;
  padding: 0 8px;
  cursor: pointer;
}
</style>
                      <div class="card-body">
                        <div class="product-info text-center">
                          <h6 class="mb-1 fw-bold product-name" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:140px;margin:auto;" title="<?php echo htmlspecialchars($prod['name']); ?>"><?php echo htmlspecialchars($prod['name']); ?></h6>
                          <p class="mb-0 h6 fw-bold product-price">$<?php echo number_format($prod['price'],2); ?></p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php endforeach; ?>
                </div><!--end row-->
            </div>

            </div>
          </div>
       </div><!--end row-->
    </div>
  </section>
   <!--start product details-->


  
  
 </div>
  <!--end page content-->
<?php include 'footer.php'; ?>