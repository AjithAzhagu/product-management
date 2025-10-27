<?php
require_once '../includes/functions.php';
$functions = new Functions();

$id = $_GET['id'] ?? 0;
$product = $functions->getProduct($id);

if(!$product) {
    header('Location: index.php');
    exit;
}

$isInWishlist = false;
if($functions->isLoggedIn()) {
    $isInWishlist = $functions->isInWishlist($_SESSION['user_id'], $id);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - Product Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="../index.php">Product Store</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">All Products</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <?php if($functions->isLoggedIn()): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="../user/dashboard.php">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../user/cart.php">
                                Cart <span class="badge bg-primary cart-count">0</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="../user/wishlist.php">Wishlist</a>
                        </li>
                        <li class="nav-item">
                            <form method="POST" action="../user/logout.php" style="display: inline;">
                                <button type="submit" class="nav-link btn btn-link text-white">Logout</button>
                            </form>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="../user/login.php">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-6">
                <?php if($product['image']): ?>
                    <img src="../assets/images/products/<?php echo $product['image']; ?>" 
                         class="img-fluid rounded" alt="<?php echo htmlspecialchars($product['name']); ?>">
                <?php else: ?>
                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 400px;">
                        <i class="fas fa-image fa-5x text-muted"></i>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="col-md-6">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <p class="text-muted">Category: <?php echo htmlspecialchars($product['category_name']); ?></p>
                
                <div class="mb-3">
                    <h3 class="text-primary">₹<?php echo number_format($product['price'], 2); ?></h3>
                </div>
                
                <div class="mb-3">
                    <?php if($product['stock_count'] > 0): ?>
                        <span class="badge bg-success fs-6">In Stock (<?php echo $product['stock_count']; ?> available)</span>
                    <?php else: ?>
                        <span class="badge bg-danger fs-6">Out of Stock</span>
                    <?php endif; ?>
                </div>
                
                <div class="mb-4">
                    <h5>Description</h5>
                    <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                </div>
                
                <div class="mb-4">
                    <?php if($product['stock_count'] > 0): ?>
                        <?php if($functions->isLoggedIn()): ?>
                            <form method="POST" action="../user/cart.php" style="display: inline;">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                <button type="submit" class="btn btn-success btn-lg me-2">
                                    <i class="fas fa-shopping-cart"></i> Add to Cart
                                </button>
                            </form>
                            
                            <?php if($isInWishlist): ?>
                                <form method="POST" action="../user/wishlist.php" style="display: inline;">
                                    <input type="hidden" name="action" value="remove">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-lg">
                                        <i class="fas fa-heart"></i> Remove from Wishlist
                                    </button>
                                </form>
                            <?php else: ?>
                                <form method="POST" action="../user/wishlist.php" style="display: inline;">
                                    <input type="hidden" name="action" value="add">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <button type="submit" class="btn btn-outline-danger btn-lg">
                                        <i class="far fa-heart"></i> Add to Wishlist
                                    </button>
                                </form>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="../user/login.php" class="btn btn-success btn-lg me-2">
                                <i class="fas fa-shopping-cart"></i> Login to Add to Cart
                            </a>
                            <a href="../user/login.php" class="btn btn-outline-danger btn-lg">
                                <i class="far fa-heart"></i> Login to Add to Wishlist
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <h5>Out of Stock</h5>
                            <p>This product is currently out of stock. Please check back later.</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="mt-4">
                    <a href="index.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back to Products
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
