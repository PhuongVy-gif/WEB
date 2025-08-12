<?php
session_start();
include 'header.php';
include 'config/database.php';
// Xử lý thêm vào giỏ hàng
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
<style>
/* Hiệu ứng hover cho sản phẩm giống Featured Products */
.latest-product-card {
  transition: box-shadow 0.3s, transform 0.3s;
  box-shadow: 0 0 0 rgba(0,0,0,0);
}
.latest-product-card:hover {
  box-shadow: 0 8px 24px rgba(0,0,0,0.12), 0 1.5px 6px rgba(0,0,0,0.08);
  transform: translateY(-6px) scale(1.03);
  z-index: 2;
}
.latest-product-card .card-img-top {
  transition: transform 0.3s;
}
.latest-product-card:hover .card-img-top {
  transform: scale(1.08);
}
</style>

<!--page loader-->

<!--end loader-->

<!--end top header-->

<!--start page content-->
<div class="page-content">

    <!--start carousel-->
    <section class="slider-section">
      <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active"
            aria-current="true"></button>
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1"></button>
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2"></button>
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="3"></button>
          <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="4"></button>
        </div>
        <div class="carousel-inner">
        <!-- Carousel controls -->
        <button class="carousel-control-prev custom-carousel-nav" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next custom-carousel-nav" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">Next</span>
        </button>
        <style>
        #carouselExampleCaptions .custom-carousel-nav {
          opacity: 0;
          transition: opacity 0.3s;
          width:60px;height:60px;top:50%;transform:translateY(-50%);
          background:#fff;border-radius:8px;box-shadow:0 4px 24px rgba(0,0,0,0.10);z-index:10;
          position: absolute;
        }
        #carouselExampleCaptions .carousel-control-prev.custom-carousel-nav {
          left:10px;
        }
        #carouselExampleCaptions .carousel-control-next.custom-carousel-nav {
          right:10px;
        }
        #carouselExampleCaptions:hover .custom-carousel-nav {
          opacity: 1;
        }
        #carouselExampleCaptions .carousel-control-prev-icon,
        #carouselExampleCaptions .carousel-control-next-icon {
          filter: invert(1);
          width:32px;height:32px;
        }
        </style>
          <?php
          // Danh sách banner, mỗi phần tử là mảng: [background, tiêu đề nhỏ, tiêu đề lớn, mô tả, link, ảnh]
          $banners = [
            ["bg-primary", "New Arrival", "Women Fashion", "Last call for upto 25%", "shop-grid.html", "assets/images/Node 030.png"],
            ["bg-red", "Latest Trending", "Fashion Wear", "Last call for upto 35%", "shop-grid.html", "assets/images/Rrr 02.png"],
            ["bg-success", "Best Seller", "Men's Glasses", "Save up to 40%", "shop-grid.html", "assets/images/Zodiac 031.png"],
            ["bg-warning", "Hot Deal", "Kids Eyewear", "Special offer for kids", "shop-grid.html", "assets/images/Milky Way 02BL.png"],
            ["bg-info", "Premium", "Luxury Frames", "Exclusive collection", "shop-grid.html", "assets/images/Atomic 02(B).png"]
          ];
          foreach ($banners as $i => $b): ?>
          <div class="carousel-item <?php echo $i === 0 ? 'active' : ''; ?> <?php echo $b[0]; ?>">
            <div class="row d-flex align-items-center" style="min-height:340px;">
              <div class="col d-none d-lg-flex justify-content-center">
                <div>
                  <h3 class="h3 fw-light text-white fw-bold"><?php echo $b[1]; ?></h3>
                  <h1 class="h1 text-white fw-bold"><?php echo $b[2]; ?></h1>
                  <p class="text-white fw-bold"><i><?php echo $b[3]; ?></i></p>
                  <div><a class="btn btn-dark btn-ecomm" href="<?php echo $b[4]; ?>">Shop Now</a></div>
                </div>
              </div>
              <div class="col d-flex justify-content-center align-items-center" style="min-height:320px;">
                <img src="<?php echo $b[5]; ?>" class="img-fluid" alt="..." style="height:300px;object-fit:cover;max-width:100%;">
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <!--start Featured Products slider-->
    <section class="section-padding">
      <div class="container">
        <div class="text-center pb-3">
          <h3 class="mb-0 h3 fw-bold">Featured Products</h3>
          <p class="mb-0 text-capitalize">The purpose of lorem ipsum in showcasing premium eyewear collections</p>
        </div>
        <div class="product-thumbs">
          <?php
          include 'config/database.php';
          $stmt = $conn->query('SELECT * FROM products ORDER BY created_at DESC LIMIT 8');
          $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
          foreach ($products as $prod):
          ?>
          <div class="card">
            <div class="position-relative overflow-hidden" style="height:260px;display:flex;align-items:center;justify-content:center;">
              <div class="product-options d-flex align-items-center justify-content-center gap-2 mx-auto position-absolute bottom-0 start-0 end-0" style="z-index:3;">
                <a href="javascript:;"><i class="bi bi-heart"></i></a>
                <form method="post" style="display:inline;">
                  <input type="hidden" name="product_id" value="<?php echo $prod['id']; ?>">
                  <button type="submit" name="add_to_cart" class="btn btn-link p-0 border-0"><i class="bi bi-basket3"></i></button>
                </form>
              </div>
              <a href="product-details.php?id=<?php echo $prod['id']; ?>">
                <?php if ($prod['thumbnail']): ?>
                  <img src="assets/images/product-images/<?php echo htmlspecialchars($prod['thumbnail']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($prod['name']); ?>" style="height:220px;object-fit:cover;max-width:100%;">
                <?php else: ?>
                  <img src="assets/images/product-images/no-image.png" class="card-img-top" alt="No image" style="height:220px;object-fit:cover;max-width:100%;">
                <?php endif; ?>
              </a>
            </div>
            <div class="card-body">
              <div class="product-info text-center">
                <h6 class="mb-1 fw-bold product-name"><?php echo htmlspecialchars($prod['name']); ?></h6>
                <p class="mb-0 h6 fw-bold product-price">$<?php echo number_format($prod['price'],2); ?></p>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
                
    <!--end Featured Products slider-->


    <!--start tabular product-->
    <section class="product-tab-section section-padding bg-light">
      <div class="container">
        <div class="text-center pb-3">
          <h3 class="mb-0 h3 fw-bold">Latest Products</h3>
          <p class="mb-0 text-capitalize">Explore the newest arrivals in stylish and functional eyewear</p>
        </div>
        <?php
        include 'config/database.php';
        // Lấy 4 danh mục sản phẩm thực tế
        $stmt = $conn->query("SELECT * FROM categories ORDER BY name ASC LIMIT 4");
        $real_categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <div class="row">
          <div class="col-auto mx-auto">
            <div class="product-tab-menu table-responsive">
              <ul class="nav nav-pills flex-nowrap" id="pills-tab" role="tablist">
                <?php foreach ($real_categories as $i => $cat): ?>
                  <li class="nav-item" role="presentation">
                    <button class="nav-link<?php echo $i === 0 ? ' active' : ''; ?>" data-bs-toggle="pill" data-bs-target="#cat-<?php echo $cat['id']; ?>" type="button">
                      <?php echo htmlspecialchars($cat['name']); ?>
                    </button>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          </div>
        </div>
        <hr>
        <div class="tab-content tabular-product">
          <?php foreach ($real_categories as $i => $cat): ?>
            <div class="tab-pane fade<?php echo $i === 0 ? ' show active' : ''; ?>" id="cat-<?php echo $cat['id']; ?>">
              <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-4 row-cols-xxl-5 g-4">
                <?php
                $stmt = $conn->prepare('SELECT * FROM products WHERE category_id = ? ORDER BY created_at DESC LIMIT 20');
                $stmt->execute([$cat['id']]);
                $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
                foreach ($products as $prod):
                ?>
                <div class="col">
                  <div class="card latest-product-card">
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
                    <div class="card-body">
                      <div class="product-info text-center">
                        <h6 class="mb-1 fw-bold product-name" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:140px;margin:auto;" title="<?php echo htmlspecialchars($prod['name']); ?>"><?php echo htmlspecialchars($prod['name']); ?></h6>
                        <p class="mb-0 h6 fw-bold product-price">$<?php echo number_format($prod['price'],2); ?></p>
                      </div>
                    </div>
                  </div>
                </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <!--end tabular product-->


    <!--start features-->
    <section class="product-thumb-slider section-padding">
      <div class="container">
        <div class="text-center pb-3">
          <h3 class="mb-0 h3 fw-bold">What We Offer!</h3>
          <p class="mb-0 text-capitalize">Providing you with the best eyewear shopping experience</p>
        </div>
        <div class="row row-cols-1 row-cols-lg-4 g-4">
          <div class="col d-flex">
            <div class="card depth border-0 rounded-0 border-bottom border-primary border-3 w-100">
              <div class="card-body text-center">
                <div class="h1 fw-bold my-2 text-primary">
                  <i class="bi bi-truck"></i>
                </div>
                <h5 class="fw-bold">Free Delivery</h5>
                <p class="mb-0">Enjoy fast and free delivery on all your eyewear orders.</p>
              </div>
            </div>
          </div>
          <div class="col d-flex">
            <div class="card depth border-0 rounded-0 border-bottom border-danger border-3 w-100">
              <div class="card-body text-center">
                <div class="h1 fw-bold my-2 text-danger">
                  <i class="bi bi-credit-card"></i>
                </div>
                <h5 class="fw-bold">Secure Payment</h5>
                <p class="mb-0">Shop confidently with our encrypted and secure payment system.</p>
              </div>
            </div>
          </div>
          <div class="col d-flex">
            <div class="card depth border-0 rounded-0 border-bottom border-success border-3 w-100">
              <div class="card-body text-center">
                <div class="h1 fw-bold my-2 text-success">
                  <i class="bi bi-minecart-loaded"></i>
                </div>
                <h5 class="fw-bold">Free Returns</h5>
                <p class="mb-0">If your glasses don't fit or you're not satisfied, you can return them within 7 days.</p>
              </div>
            </div>
          </div>
          <div class="col d-flex">
            <div class="card depth border-0 rounded-0 border-bottom border-warning border-3 w-100">
              <div class="card-body text-center">
                <div class="h1 fw-bold my-2 text-warning">
                  <i class="bi bi-headset"></i>
                </div>
                <h5 class="fw-bold">24/7 Support</h5>
                <p class="mb-0">Our team of consultants are always ready to help you choose the best glasses for you.</p>
              </div>
            </div>
          </div>
        </div>
        <!--end row-->
      </div>
    </section>
    <!--end features-->


    <!--start special product-->
    <section class="section-padding bg-section-2">
      <div class="container">
        <div class="card border-0 rounded-0 p-3 depth">
          <div class="row align-items-center justify-content-center">
            <div class="col-lg-6 text-center">
              <img src="assets/images/glasses/4optical.jpg" class="img-fluid rounded-0" alt="...">
            </div>
            <div class="col-lg-6">
              <div class="card-body">
                <h3 class="fw-bold">New Features of Trending Eyewear</h3>
                <ul class="list-group list-group-flush">
                  <li class="list-group-item bg-transparent px-0">Our new glasses are not just about style – they also help you see better.</li>
                  <li class="list-group-item bg-transparent px-0">We choose the best designs for your comfort and clear vision.
                  </li>
                  <li class="list-group-item bg-transparent px-0">Each pair is made with care and modern materials.</li>
                  <li class="list-group-item bg-transparent px-0">You can find many styles to match your look and lifestyle.</li>
                </ul>
                <div class="buttons mt-4 d-flex flex-column flex-lg-row gap-3">
                  <a href="javascript:;" class="btn btn-lg btn-dark btn-ecomm px-5 py-3">Buy Now</a>
                  <a href="javascript:;" class="btn btn-lg btn-outline-dark btn-ecomm px-5 py-3">View Details</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--start special product-->


    <!--start Brands-->
    <section class="section-padding">
      <div class="container">
        <div class="text-center pb-3">
          <h3 class="mb-0 h3 fw-bold">Shop By Brands</h3>
          <p class="mb-0 text-capitalize">Select your favorite brands and purchase</p>
        </div>
        <div class="brands">
          <style>
          .brands .brand-box {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 120px;
          }
          .brands .brand-box img {
            height: 100px;
            width: auto;
            object-fit: contain;
            background: #f8f9fa;
            display: block;
            margin: auto;
            padding: 8px;
            max-width: 100%;
          }
          </style>
          <div class="row row-cols-2 row-cols-lg-5 g-4">
            <div class="col">
              <div class="p-3 border rounded brand-box">
                <div class="d-flex align-items-center">
                  <a href="javascript:;">
                    <img src="assets/images/logo/zara.jpg" class="img-fluid" alt="">
                  </a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="p-3 border rounded brand-box">
                <div class="d-flex align-items-center">
                  <a href="javascript:;">
                    <img src="assets/images/logo/lv.jpg" class="img-fluid" alt="">
                  </a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="p-3 border rounded brand-box">
                <div class="d-flex align-items-center">
                  <a href="javascript:;">
                    <img src="assets/images/logo/chanel1.jpg" class="img-fluid" alt="">
                  </a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="p-3 border rounded brand-box">
                <div class="d-flex align-items-center">
                  <a href="javascript:;">
                    <img src="assets/images/logo/balenciaga.jpg" class="img-fluid" alt="">
                  </a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="p-3 border rounded brand-box">
                <div class="d-flex align-items-center">
                  <a href="javascript:;">
                    <img src="assets/images/logo/celine.jpg" class="img-fluid" alt="">
                  </a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="p-3 border rounded brand-box">
                <div class="d-flex align-items-center">
                  <a href="javascript:;">
                    <img src="assets/images/logo/gucci.jpg" class="img-fluid" alt="">
                  </a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="p-3 border rounded brand-box">
                <div class="d-flex align-items-center">
                  <a href="javascript:;">
                    <img src="assets/images/logo/ysl.jpg" class="img-fluid" alt="">
                  </a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="p-3 border rounded brand-box">
                <div class="d-flex align-items-center">
                  <a href="javascript:;">
                    <img src="assets/images/brands/08.webp" class="img-fluid" alt="">
                  </a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="p-3 border rounded brand-box">
                <div class="d-flex align-items-center">
                  <a href="javascript:;">
                    <img src="assets/images/brands/09.webp" class="img-fluid" alt="">
                  </a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="p-3 border rounded brand-box">
                <div class="d-flex align-items-center">
                  <a href="javascript:;">
                    <img src="assets/images/brands/10.webp" class="img-fluid" alt="">
                  </a>
                </div>
              </div>
            </div>
          </div>
          <!--end row-->
        </div>
      </div>
    </section>
    <!--end Brands-->


    <!--start cartegory slider-->
    <section class="cartegory-slider section-padding bg-section-2">
      <div class="container">
        <div class="text-center pb-3">
          <h3 class="mb-0 h3 fw-bold">Top Categories</h3>
          <p class="mb-0 text-capitalize">Select your favorite categories and purchase</p>
        </div>
        <div class="cartegory-box">
          <?php
          include 'config/database.php';
          $stmtCat = $conn->query('SELECT c.*, COUNT(p.id) as product_count FROM categories c LEFT JOIN products p ON c.id = p.category_id GROUP BY c.id ORDER BY c.name ASC LIMIT 6');
          while ($cat = $stmtCat->fetch(PDO::FETCH_ASSOC)):
            // Gán hình theo tên danh mục
            $categoryImages = [
              'Black Frame' => 'qq.png',
              'Colored Frame' => 'tt.png',
              'Metal Frame' => 'aa.png',
              'Trendy' => 'ai.png',
              // Thêm các mục khác nếu cần
            ];
            $img = isset($categoryImages[$cat['name']]) ? 'assets/images/glasses/' . $categoryImages[$cat['name']] : 'assets/images/glasses/aa.png';
          ?>
          <a href="categories.php?id=<?php echo $cat['id']; ?>">
            <div class="card">
              <div class="card-body">
                <div class="overflow-hidden">
                  <img src="<?php echo $img; ?>" class="card-img-top rounded-0" alt="<?php echo htmlspecialchars($cat['name']); ?>" style="height:220px;object-fit:cover;max-width:100%;">
                </div>
                <div class="text-center">
                  <h5 class="mb-1 cartegory-name mt-3 fw-bold"><?php echo htmlspecialchars($cat['name']); ?></h5>
                  <h6 class="mb-0 product-number fw-bold"><?php echo $cat['product_count']; ?> Products</h6>
                </div>
              </div>
            </div>
          </a>
          <?php endwhile; ?>
        </div>
      </div>
    </section>
    <!--end cartegory slider-->


    <!--subscribe banner-->
    <section class="product-thumb-slider subscribe-banner p-5">
      <div class="row">
        <div class="col-12 col-lg-6 mx-auto">
          <div class="text-center">
            <h3 class="mb-0 fw-bold text-white">Get Latest Update by <br> Subscribe Our Newslater</h3>
            <div class="mt-3">
              <input type="text" class="form-control form-control-lg bubscribe-control rounded-0 px-5 py-3"
                placeholder="Enter your email">
            </div>
            <div class="mt-3 d-grid">
              <button type="button" class="btn btn-lg btn-ecomm bubscribe-button px-5 py-3">Subscribe</button>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!--subscribe banner-->


    <!--start blog-->
    <section class="section-padding">
      <div class="container">
        <div class="text-center pb-3">
          <h3 class="mb-0 fw-bold">Latest Blog</h3>
          <p class="mb-0 text-capitalize">Check our latest news</p>
        </div>
        <div class="blog-cards">
          <style>
          .blog-cards .card-img-top {
            height: 300px;
            object-fit: cover;
            width: 100%;
            background: #f8f9fa;
          }
          .blog-cards .card-title {
            white-space: normal;
            overflow: visible;
            text-overflow: unset;
            max-width: 100%;
            margin: auto;
            display: block;
            text-align: center;
            word-break: break-word;
          }
          </style>
          <div class="row row-cols-1 row-cols-lg-3 g-4">
            <div class="col">
              <div class="card">
                <img src="assets/images/web.png" class="card-img-top rounded-0" alt="Kính thời trang nữ">
                <div class="card-body">
                  <div class="d-flex align-items-center gap-4">
                    <div class="posted-by">
                      <p class="mb-0"><i class="bi bi-person me-2"></i>Antonia Kraskowski</p>
                    </div>
                    <div class="posted-date">
                      <p class="mb-0"><i class="bi bi-calendar me-2"></i>February 12, 2025</p>
                    </div>
                  </div>
                  <h5 class="card-title fw-bold mt-3">2025 Women's Eyewear Trends</h5>
                  <p class="mb-0">Discover the latest glasses styles to help you stand out and protect your eyes.</p>
                  <a href="https://www.womanandhome.com/fashion/eyeglasses-trends-2025/" target="_blank" rel="noopener" class="btn btn-outline-dark btn-ecomm mt-3">View Details</a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card">
                <img src="assets/images/UV.png" class="card-img-top rounded-0" alt="Kính chống tia UV">
                <div class="card-body">
                  <div class="d-flex align-items-center gap-4">
                    <div class="posted-by">
                      <p class="mb-0"><i class="bi bi-person me-2"></i> sunglasses, UV</p>
                    </div>
                    <div class="posted-date">
                      <p class="mb-0"><i class="bi bi-calendar me-2"></i>July 17, 2025</p>
                    </div>
                  </div>
                  <h5 class="card-title fw-bold mt-3">UV Protection Glasses for Summer</h5>
                  <p class="mb-0">Protect your eyes from sunlight with high-quality UV protection glasses.</p>
                  <a href="https://www.eye-emporium.com/blogs/news/the-ultimate-summer-sunglasses-guide-styles-uv-protection-face-fit-tips#:~:text=Find%20your%20perfect%20summer%20sunglasses%20with%20our%20guide,seasonal%20styles%E2%80%94plus%20picks%20for%20adults%20and%20kids%20alike." 
                  target="_blank" rel="noopener" class="btn btn-outline-dark btn-ecomm mt-3">View Details</a>
                </div>
              </div>
            </div>
            <div class="col">
              <div class="card">
                <img src="assets/images/children.jpg" class="card-img-top rounded-0" alt="Kính trẻ em">
                <div class="card-body">
                  <div class="d-flex align-items-center gap-4">
                    <div class="posted-by">
                      <p class="mb-0"><i class="bi bi-person me-2"></i>Childhood Eye</p>
                    </div>
                    <div class="posted-date">
                      <p class="mb-0"><i class="bi bi-calendar me-2"></i>March 21, 2025</p>
                    </div>
                  </div>
                  <h5 class="card-title fw-bold mt-3">Children's Eye Protection Glasses</h5>
                  <p class="mb-0">Introducing safe and suitable glasses for active children.</p>
                  <a href="https://chect.org.uk/protective-eyewear-for-children-with-monocular-vision/" target="_blank" rel="noopener" class="btn btn-outline-dark btn-ecomm mt-3">View Details</a>
                </div>
              </div>
            </div>
          </div>
          <!--end row-->
        </div>
      </div>
    </section>
    <!--end blog-->


  </div>
  <!--end page content-->

<?php include 'footer.php'; ?>

<!-- Toastr login success notification -->
<script>
if (window.location.search.includes('login=1')) {
    setTimeout(function() {
        toastr.success('Login successful!');
    }, 300);
}
</script>