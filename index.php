<?php
// index.php - Restaurant homepage
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <?php if (isLoggedIn() && (isAdmin() || isSuperAdmin())): ?>
    <title>Dashboard - POS System</title>
  <?php else: ?>
    <title>Cavite Brew | Nature-Themed Café</title>
  <?php endif; ?>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display&family=Open+Sans&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
  <?php if (isLoggedIn() && (isAdmin() || isSuperAdmin())): ?>
    <!-- Admin Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-store me-2"></i>Cavite Brew
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    Welcome, <?php echo $_SESSION['username']; ?> 
                    <span class="badge bg-light text-dark"><?php echo ucfirst(str_replace('_', ' ', $_SESSION['role'])); ?></span>
                </span>
                <a class="btn btn-outline-light" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>
  <?php else: ?>
    <!-- Public Navigation -->
    <header>
      <h1>Cavite Brew</h1>
      <p>A Nature-Inspired Café and Grill</p>
    </header>
    <nav>
      <a href="#home">Home</a>
      <a href="#menu">Menu</a>
      <a href="guest_order.php">Order Now</a>
      <?php if (isLoggedIn()): ?>
        <a href="pos_menu.php">POS System</a>
        <a href="logout.php">Logout</a>
      <?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      <?php endif; ?>
    </nav>
  <?php endif; ?>

  <?php if (isLoggedIn() && (isAdmin() || isSuperAdmin())): ?>
    <!-- Admin Sidebar Navigation -->
    <div class="container mt-4">
      <div class="row">
        <div class="col-md-3">
          <div class="card">
            <div class="card-header">
              <h5><i class="fas fa-bars me-2"></i>Navigation</h5>
            </div>
            <div class="card-body p-0">
              <div class="list-group list-group-flush">
                <a href="index.php" class="list-group-item list-group-item-action active">
                  <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </a>
                <a href="pos_menu.php" class="list-group-item list-group-item-action">
                  <i class="fas fa-shopping-cart me-2"></i>Point of Sale
                </a>
                <a href="products.php" class="list-group-item list-group-item-action">
                  <i class="fas fa-box me-2"></i>Products
                </a>
                <a href="reports.php" class="list-group-item list-group-item-action">
                  <i class="fas fa-chart-bar me-2"></i>Reports
                </a>
                <?php if (isSuperAdmin()): ?>
                <a href="users.php" class="list-group-item list-group-item-action">
                  <i class="fas fa-users me-2"></i>User Management
                </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-9">
  <?php endif; ?>

  <?php if (isLoggedIn() && (isAdmin() || isSuperAdmin())): ?>
    <!-- Admin Dashboard Content -->
    <?php
    try {
      $pdo = getDBConnection();
      
      // Get statistics
      $totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
      $totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
      $totalRevenue = $pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE status = 'completed'")->fetchColumn();
      $totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
      
      // Get recent orders count (last 7 days)
      $recentOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE date_added >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();
    } catch(PDOException $e) {
      $totalProducts = 0;
      $totalOrders = 0;
      $totalRevenue = 0;
      $totalUsers = 0;
      $recentOrders = 0;
    }
    ?>
    
    <!-- Welcome Banner -->
    <div class="dashboard-welcome mb-4">
      <div class="row align-items-center">
        <div class="col-md-8">
          <h2 class="dashboard-title mb-2">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
          <p class="dashboard-subtitle mb-0">Here's what's happening at Cavite Brew today.</p>
        </div>
        <div class="col-md-4 text-end">
          <div class="dashboard-time">
            <i class="fas fa-calendar-alt me-2"></i>
            <span id="current-date"></span>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row mb-4 dashboard-stats">
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="stat-card stat-card-primary">
          <div class="stat-card-content">
            <div class="stat-card-icon">
              <i class="fas fa-box"></i>
            </div>
            <div class="stat-card-info">
              <h6 class="stat-card-label">Total Products</h6>
              <h2 class="stat-card-value"><?php echo $totalProducts; ?></h2>
            </div>
          </div>
          <div class="stat-card-footer">
            <a href="products.php" class="stat-card-link">View All <i class="fas fa-arrow-right ms-1"></i></a>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="stat-card stat-card-success">
          <div class="stat-card-content">
            <div class="stat-card-icon">
              <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-card-info">
              <h6 class="stat-card-label">Total Orders</h6>
              <h2 class="stat-card-value"><?php echo $totalOrders; ?></h2>
              <small class="stat-card-subtext"><?php echo $recentOrders; ?> this week</small>
            </div>
          </div>
          <div class="stat-card-footer">
            <a href="reports.php" class="stat-card-link">View Reports <i class="fas fa-arrow-right ms-1"></i></a>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="stat-card stat-card-revenue">
          <div class="stat-card-content">
            <div class="stat-card-icon">
              <i class="fas fa-coins"></i>
            </div>
            <div class="stat-card-info">
              <h6 class="stat-card-label">Total Revenue</h6>
              <h2 class="stat-card-value"><?php echo formatCurrency($totalRevenue); ?></h2>
            </div>
          </div>
          <div class="stat-card-footer">
            <a href="reports.php" class="stat-card-link">View Details <i class="fas fa-arrow-right ms-1"></i></a>
          </div>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 mb-4">
        <div class="stat-card stat-card-users">
          <div class="stat-card-content">
            <div class="stat-card-icon">
              <i class="fas fa-users"></i>
            </div>
            <div class="stat-card-info">
              <h6 class="stat-card-label">Total Users</h6>
              <h2 class="stat-card-value"><?php echo $totalUsers; ?></h2>
            </div>
          </div>
          <div class="stat-card-footer">
            <?php if (isSuperAdmin()): ?>
            <a href="users.php" class="stat-card-link">Manage Users <i class="fas fa-arrow-right ms-1"></i></a>
            <?php else: ?>
            <span class="stat-card-link">View Only</span>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Quick Actions & Overview -->
    <div class="row">
      <div class="col-lg-8 mb-4">
        <div class="dashboard-card">
          <div class="dashboard-card-header">
            <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
          </div>
          <div class="dashboard-card-body">
            <div class="row">
              <div class="col-md-6 mb-3">
                <a href="pos_menu.php" class="action-card action-card-primary">
                  <div class="action-card-icon">
                    <i class="fas fa-shopping-cart"></i>
                  </div>
                  <div class="action-card-content">
                    <h6 class="action-card-title">Create New Order</h6>
                    <p class="action-card-desc">Start processing a new customer order</p>
                  </div>
                  <div class="action-card-arrow">
                    <i class="fas fa-chevron-right"></i>
                  </div>
                </a>
              </div>
              <div class="col-md-6 mb-3">
                <a href="products.php" class="action-card action-card-secondary">
                  <div class="action-card-icon">
                    <i class="fas fa-box"></i>
                  </div>
                  <div class="action-card-content">
                    <h6 class="action-card-title">Manage Products</h6>
                    <p class="action-card-desc">Add, edit, or remove menu items</p>
                  </div>
                  <div class="action-card-arrow">
                    <i class="fas fa-chevron-right"></i>
                  </div>
                </a>
              </div>
              <div class="col-md-6 mb-3">
                <a href="reports.php" class="action-card action-card-tertiary">
                  <div class="action-card-icon">
                    <i class="fas fa-chart-bar"></i>
                  </div>
                  <div class="action-card-content">
                    <h6 class="action-card-title">View Reports</h6>
                    <p class="action-card-desc">Analyze sales and order history</p>
                  </div>
                  <div class="action-card-arrow">
                    <i class="fas fa-chevron-right"></i>
                  </div>
                </a>
              </div>
              <?php if (isSuperAdmin()): ?>
              <div class="col-md-6 mb-3">
                <a href="users.php" class="action-card action-card-quaternary">
                  <div class="action-card-icon">
                    <i class="fas fa-user-shield"></i>
                  </div>
                  <div class="action-card-content">
                    <h6 class="action-card-title">User Management</h6>
                    <p class="action-card-desc">Manage staff accounts and permissions</p>
                  </div>
                  <div class="action-card-arrow">
                    <i class="fas fa-chevron-right"></i>
                  </div>
                </a>
              </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-4 mb-4">
        <div class="dashboard-card">
          <div class="dashboard-card-header">
            <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>System Overview</h5>
          </div>
          <div class="dashboard-card-body">
            <div class="overview-item">
              <div class="overview-icon overview-icon-success">
                <i class="fas fa-check-circle"></i>
              </div>
              <div class="overview-content">
                <h6>System Status</h6>
                <p class="mb-0">All systems operational</p>
              </div>
            </div>
            <div class="overview-item">
              <div class="overview-icon overview-icon-info">
                <i class="fas fa-database"></i>
              </div>
              <div class="overview-content">
                <h6>Database</h6>
                <p class="mb-0">Connected and ready</p>
              </div>
            </div>
            <div class="overview-item">
              <div class="overview-icon overview-icon-warning">
                <i class="fas fa-bell"></i>
              </div>
              <div class="overview-content">
                <h6>Notifications</h6>
                <p class="mb-0">No new alerts</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  <?php else: ?>
    <!-- Public Restaurant Content -->
    <section id="home" class="section">
      <h2>Welcome to Cavite Brew</h2>
      
      <h3>Our Story</h3>
      <p>Founded in 2020, Cavite Brew was born from a simple idea: to create a space where people can enjoy exceptional coffee in a peaceful, nature-inspired environment. Our cafe stands out through our commitment to:</p>
      <ul>
        <li>100% organic, fair-trade coffee beans</li>
        <li>Handcrafted pastries made fresh daily</li>
        <li>A serene atmosphere with indoor plants and natural light</li>
        <li>Personalized coffee experiences</li>
      </ul>

      <h3>Our Mission</h3>
      <p>To provide exceptional coffee experiences while fostering community connections and promoting sustainable practices in the heart of Cavite.</p>

      <h3>Our Vision</h3>
      <p>To be the leading coffee destination in Cavite, known for our commitment to quality, sustainability, and creating memorable experiences for our customers.</p>

      <h3>Our Core Values</h3>
      <h5>Sustainability</h5>
      <p>We are committed to environmentally friendly practices and supporting local farmers.</p>
      <h5>Quality</h5>
      <p>We never compromise on the quality of our ingredients and service.</p>
      <h5>Community</h5>
      <p>We believe in building strong relationships with our customers and local community.</p>
      <h5>Innovation</h5>
      <p>We continuously explore new ways to enhance our coffee experience.</p>

      <h3>Our History</h3>
      <div class="row">
        <div class="col-md-6">
          <div class="card mb-3">
            <div class="card-body">
              <h5 class="mb-1">2020 &mdash; The Beginning</h5>
              <p class="mb-0">Cavite Brew opened its doors in the heart of Cavite City, starting with a small team of passionate coffee enthusiasts.</p>
            </div>
          </div>
          <div class="card mb-3">
            <div class="card-body">
              <h5 class="mb-1">2021 &mdash; Expansion</h5>
              <p class="mb-0">We expanded our menu and introduced our signature blends, quickly becoming a local favorite.</p>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card mb-3">
            <div class="card-body">
              <h5 class="mb-1">2022 &mdash; Recognition</h5>
              <p class="mb-0">Received the "Best Coffee Shop in Cavite" award for our commitment to quality and customer service.</p>
            </div>
          </div>
          <div class="card mb-3">
            <div class="card-body">
              <h5 class="mb-1">2023 &mdash; Growth</h5>
              <p class="mb-0">Expanded our space to accommodate more customers while maintaining our cozy atmosphere.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="card mt-4">
        <div class="card-body">
          <h3 class="mb-3">Cavite Brew</h3>
          <p class="mb-0"><em>Where every cup tells a story</em></p>
        </div>
      </div>

      <div class="row mt-4">
        <div class="col-md-6">
          <div class="card h-100">
            <div class="card-body">
              <h5 class="mb-3">Quick Links</h5>
              <ul class="mb-0">
                <li><a href="#home">Home</a></li>
                <li><a href="#home">About</a></li>
                <li><a href="products.php">Products</a></li>
                <li><a href="index.php#contact">Contact</a></li>
              </ul>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card h-100" id="contact">
            <div class="card-body">
              <h5 class="mb-3">Contact Us</h5>
              <p class="mb-1">123 Coffee Street, Cavite City</p>
              <p class="mb-1">(046) 123-4567</p>
              <p class="mb-3">hello@cavitebrew.com</p>
              <h6 class="mb-2">Follow Us</h6>
              <div>
                <a href="#" class="btn btn-outline-secondary btn-sm me-2"><i class="fab fa-facebook"></i></a>
                <a href="#" class="btn btn-outline-secondary btn-sm me-2"><i class="fab fa-instagram"></i></a>
                <a href="#" class="btn btn-outline-secondary btn-sm"><i class="fab fa-twitter"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="menu" class="section">
      <h2>Our Menu</h2>
      <div class="row">
        <div class="col-lg-8">
          <div class="row" id="product-list">
            <?php
            try {
              $pdo = getDBConnection();
              $stmt = $pdo->query("SELECT * FROM products ORDER BY date_added DESC LIMIT 12");
              $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
              
              if (empty($products)) {
                $products = [
                  ['id' => 'demo1', 'name' => 'Sea Salt Coffee', 'price' => 150.00, 'image_path' => 'uploads/sea_salt_coffee.webp'],
                  ['id' => 'demo2', 'name' => 'Caramel Macchiato Frappe', 'price' => 180.00, 'image_path' => 'uploads/caramel-macchiato-frappe.5b66efaa.jpg'],
                  ['id' => 'demo3', 'name' => 'Signature Brew', 'price' => 120.00, 'image_path' => 'uploads/sea_salt_coffee.webp'],
                ];
              }
              
              foreach ($products as $product):
                $img = $product['image_path'] ? $product['image_path'] : 'uploads/sea_salt_coffee.webp';
            ?>
              <div class="col-md-4 mb-3">
                <div class="card h-100">
                  <div class="card-body text-center p-3">
                    <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         class="img-fluid mb-3" style="height: 150px; object-fit: cover; border-radius: 8px;">
                    <h6 class="card-title mb-2"><?php echo htmlspecialchars($product['name']); ?></h6>
                    <p class="card-text text-primary fw-bold mb-2">
                      <?php echo formatCurrency($product['price']); ?>
                    </p>
                    <div class="d-flex gap-2 justify-content-center">
                      <input type="number" class="form-control" style="width:90px" min="1" value="1" id="qty-<?php echo htmlspecialchars($product['id']); ?>">
                      <button class="btn btn-primary" onclick='addToCart(<?php 
                        echo json_encode([
                          'product_id' => $product['id'],
                          'product_name' => $product['name'],
                          'unit_price' => (float)$product['price'],
                        ]);
                      ?>)'>Add</button>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; 
              // Also render images found in uploads folder as extra items
              $uploadDir = __DIR__ . '/uploads';
              if (is_dir($uploadDir)) {
                $files = glob($uploadDir . '/*.{jpg,jpeg,png,webp,gif}', GLOB_BRACE);
                $idx = 1;
                foreach ($files as $path) {
                  $rel = 'uploads/' . basename($path);
                  $name = ucwords(str_replace(['-', '_'], ' ', pathinfo($path, PATHINFO_FILENAME)));
                  $price = 150.00;
                  ?>
                  <div class="col-md-4 mb-3">
                    <div class="card h-100">
                      <div class="card-body text-center p-3">
                        <img src="<?php echo htmlspecialchars($rel); ?>" alt="<?php echo htmlspecialchars($name); ?>" 
                             class="img-fluid mb-3" style="height: 150px; object-fit: cover; border-radius: 8px;">
                        <h6 class="card-title mb-2"><?php echo htmlspecialchars($name); ?></h6>
                        <p class="card-text text-primary fw-bold mb-2"><?php echo formatCurrency($price); ?></p>
                        <div class="d-flex gap-2 justify-content-center">
                          <input type="number" class="form-control" style="width:90px" min="1" value="1" id="qty-upload<?php echo $idx; ?>">
                          <button class="btn btn-primary" onclick='addToCart(<?php echo json_encode([
                            "product_id" => "upload$idx",
                            "product_name" => $name,
                            "unit_price" => $price,
                          ]); ?>)'>Add</button>
                        </div>
                      </div>
                    </div>
                  </div>
                  <?php
                  $idx++;
                }
              }
            } catch(PDOException $e) { ?>
              <div class="col-12">
                <div class="menu-item text-center" style="grid-column: 1 / -1; padding: 40px;">
                  <h3>Unable to Load Menu</h3>
                  <p class="text-muted">We're experiencing technical difficulties. Please try again later.</p>
                </div>
              </div>
            <?php } ?>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="order-summary">
            <h4><i class="fas fa-shopping-cart me-2"></i>Your Order</h4>
            <div id="cart-items">
              <div class="cart-empty">
                <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                <p>No items yet. Click on menu items to add them to your cart!</p>
              </div>
            </div>
            
            <div id="cart-summary" style="display:none;">
              <hr>
              <div class="d-flex justify-content-between mb-3">
                <strong class="fs-5">Total:</strong>
                <strong class="fs-5 text-primary" id="total-amount">₱0.00</strong>
              </div>
            </div>
            
            <div class="checkout-section" id="checkout-form" style="display:none;">
              <label for="customer_name" class="form-label">
                <i class="fas fa-user me-2"></i>Your Name
              </label>
              <input type="text" class="form-control mb-3" id="customer_name" placeholder="Enter your name" required>
              
              <label for="cash-input" class="form-label">
                <i class="fas fa-money-bill me-2"></i>Payment Amount
              </label>
              <input type="number" class="form-control" id="cash-input" placeholder="Enter cash amount..." step="0.01" min="0">
              
              <div id="payment-message" class="alert mt-2" style="display: none;"></div>
              
              <button class="btn btn-success btn-lg w-100 mt-3" onclick="submitGuestOrder()">
                <i class="fas fa-check me-2"></i>Submit Order
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <?php if (isLoggedIn() && (isAdmin() || isSuperAdmin())): ?>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Cart logic for home page ordering (guest order)
    let cart = [];
    
    function addToCart(product) {
      const qtyInput = document.getElementById(`qty-${product.product_id}`);
      const qty = Math.max(1, parseInt(qtyInput ? qtyInput.value : 1));
      const existing = cart.find(i => i.product_id == product.product_id);
      if (existing) {
        existing.quantity += qty;
        existing.subtotal = existing.unit_price * existing.quantity;
      } else {
        cart.push({
          product_id: product.product_id,
          product_name: product.product_name,
          unit_price: parseFloat(product.unit_price),
          quantity: qty,
          subtotal: parseFloat(product.unit_price) * qty
        });
      }
      updateCartDisplay();
    }

    function updateQuantity(index, change) {
      const item = cart[index];
      item.quantity += change;
      if (item.quantity < 1) {
        cart.splice(index, 1);
      } else {
        item.subtotal = item.unit_price * item.quantity;
      }
      updateCartDisplay();
    }

    function removeFromCart(index) {
      cart.splice(index, 1);
      updateCartDisplay();
    }

    function updateCartDisplay() {
      const cartItems = document.getElementById('cart-items');
      const cartSummary = document.getElementById('cart-summary');
      const checkoutForm = document.getElementById('checkout-form');
      const totalAmount = document.getElementById('total-amount');

      if (!cartItems || !cartSummary || !checkoutForm || !totalAmount) return;

      if (cart.length === 0) {
        cartItems.innerHTML = `
          <div class="cart-empty">
            <i class="fas fa-shopping-cart fa-3x mb-3"></i>
            <p>No items yet. Click on menu items to add them to your cart!</p>
          </div>
        `;
        cartSummary.style.display = 'none';
        checkoutForm.style.display = 'none';
        return;
      }

      let html = '';
      let total = 0;
      cart.forEach((item, index) => {
        total += item.subtotal;
        html += `
          <div class="cart-item">
            <div class="d-flex justify-content-between align-items-center">
              <div class="flex-grow-1">
                <strong>${item.product_name}</strong><br>
                <small class="text-muted">₱${item.unit_price.toFixed(2)} each</small>
              </div>
              <div class="text-end">
                <div class="quantity-controls mb-2">
                  <button class="btn btn-sm btn-outline-secondary quantity-btn" onclick="updateQuantity(${index}, -1)">
                    <i class="fas fa-minus"></i>
                  </button>
                  <span class="mx-2">${item.quantity}</span>
                  <button class="btn btn-sm btn-outline-secondary quantity-btn" onclick="updateQuantity(${index}, 1)">
                    <i class="fas fa-plus"></i>
                  </button>
                </div>
                <div class="fw-bold">₱${item.subtotal.toFixed(2)}</div>
                <button class="btn btn-sm btn-danger mt-1" onclick="removeFromCart(${index})">
                  <i class="fas fa-trash"></i> Remove
                </button>
              </div>
            </div>
          </div>
        `;
      });

      cartItems.innerHTML = html;
      totalAmount.textContent = '₱' + total.toFixed(2);
      cartSummary.style.display = 'block';
      checkoutForm.style.display = 'block';
    }

    function showPaymentMessage(message, type) {
      const messageElement = document.getElementById('payment-message');
      if (!messageElement) return;
      messageElement.className = `alert alert-${type}`;
      messageElement.textContent = message;
      messageElement.style.display = 'block';
      messageElement.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function submitGuestOrder() {
      const customerName = document.getElementById('customer_name')?.value.trim();
      const cashInput = document.getElementById('cash-input');
      const totalAmount = document.getElementById('total-amount');
      if (!customerName) {
        showPaymentMessage('Please enter your name', 'danger');
        document.getElementById('customer_name')?.focus();
        return;
      }
      if (cart.length === 0) {
        showPaymentMessage('Please add items to your cart', 'danger');
        return;
      }
      const total = parseFloat((totalAmount?.textContent || '0').replace('₱', '')) || 0;
      const cash = parseFloat(cashInput?.value || '0');
      if (isNaN(cash) || cash <= 0) {
        showPaymentMessage('Please enter a valid payment amount', 'danger');
        cashInput?.focus();
        return;
      }
      if (cash < total) {
        const shortage = total - cash;
        showPaymentMessage(`Insufficient amount. Still need ₱${shortage.toFixed(2)}`, 'danger');
        cashInput?.focus();
        return;
      }

      const change = cash - total;
      showPaymentMessage(`Payment received! Change: ₱${change.toFixed(2)}`, 'success');

      setTimeout(() => {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'guest_order.php';
        
        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = 'submit_guest_order';
        
        const nameInput = document.createElement('input');
        nameInput.type = 'hidden';
        nameInput.name = 'customer_name';
        nameInput.value = customerName;
        
        const itemsInput = document.createElement('input');
        itemsInput.type = 'hidden';
        itemsInput.name = 'order_items';
        itemsInput.value = JSON.stringify(cart);
        
        form.appendChild(actionInput);
        form.appendChild(nameInput);
        form.appendChild(itemsInput);
        
        document.body.appendChild(form);
        form.submit();
      }, 1200);
    }

    // Display current date
    document.addEventListener('DOMContentLoaded', function() {
      const dateElement = document.getElementById('current-date');
      if (dateElement) {
        const now = new Date();
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        dateElement.textContent = now.toLocaleDateString('en-US', options);
      }
    });
  </script>
</body>
</html>