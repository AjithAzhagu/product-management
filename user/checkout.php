<?php
require_once '../includes/functions.php';

$functions = new Functions();

// Redirect to login if not logged in
if(!$functions->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$cart = $functions->getCart($user_id);

// Redirect if cart is empty
if(empty($cart)) {
    header('Location: cart.php');
    exit;
}

$addresses = $functions->getUserAddresses($user_id);
$selected_address_id = $_POST['address_id'] ?? '';

// Calculate totals
$subtotal = 0;
foreach($cart as $item) {
    $subtotal += $item['price'] * $item['quantity'];
}
$tax = $subtotal * 0.1; // 10% tax
$total = $subtotal + $tax;

$success = '';
$error = '';

// Handle checkout
if($_POST && isset($_POST['checkout'])) {
    if(empty($selected_address_id)) {
        $error = 'Please select a delivery address';
    } else {
        $order_id = $functions->createOrder($user_id, $selected_address_id, $cart);
        if($order_id) {
            $success = 'Order placed successfully! Order ID: #' . $order_id;
            header('Location: orders.php?id=' . $order_id);
            exit;
        } else {
            $error = 'Failed to place order. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Product Management</title>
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
                        <a class="nav-link" href="../public/index.php">All Products</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="cart.php">
                            Cart <span class="badge bg-primary cart-count"><?php echo count($cart); ?></span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="wishlist.php">Wishlist</a>
                    </li>
                        <li class="nav-item">
                            <form method="POST" action="logout.php" style="display: inline;">
                                <button type="submit" class="nav-link btn btn-link text-white">Logout</button>
                            </form>
                        </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <h1>Checkout</h1>
                <p class="text-muted">Review your order and complete your purchase.</p>
            </div>
        </div>

        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="row">
                <div class="col-md-8">
                    <!-- Delivery Address -->
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5>Delivery Address</h5>
                            <a href="addresses.php" class="btn btn-sm btn-outline-primary">Manage Addresses</a>
                        </div>
                        <div class="card-body">
                            <?php if(empty($addresses)): ?>
                                <div class="alert alert-warning">
                                    <h6>No addresses found</h6>
                                    <p>Please add a delivery address to continue.</p>
                                    <a href="addresses.php" class="btn btn-primary">Add Address</a>
                                </div>
                            <?php else: ?>
                                <?php foreach($addresses as $address): ?>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="radio" name="address_id" 
                                           id="address_<?php echo $address['id']; ?>" 
                                           value="<?php echo $address['id']; ?>"
                                           <?php echo $selected_address_id == $address['id'] ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="address_<?php echo $address['id']; ?>">
                                        <div class="border p-3 rounded">
                                            <strong><?php echo htmlspecialchars($address['address_line1']); ?></strong>
                                            <?php if($address['address_line2']): ?>
                                                <br><?php echo htmlspecialchars($address['address_line2']); ?>
                                            <?php endif; ?>
                                            <br><?php echo htmlspecialchars($address['city'] . ', ' . $address['state'] . ' ' . $address['postal_code']); ?>
                                            <br><?php echo htmlspecialchars($address['country']); ?>
                                            <?php if($address['is_default']): ?>
                                                <span class="badge bg-primary ms-2">Default</span>
                                            <?php endif; ?>
                                        </div>
                                    </label>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="card">
                        <div class="card-header">
                            <h5>Order Items</h5>
                        </div>
                        <div class="card-body">
                            <?php foreach($cart as $item): ?>
                            <div class="d-flex align-items-center mb-3">
                                <div class="me-3">
                                    <?php if($item['image']): ?>
                                        <img src="../assets/images/products/<?php echo $item['image']; ?>" 
                                             alt="<?php echo htmlspecialchars($item['name']); ?>" 
                                             style="width: 60px; height: 60px; object-fit: cover;" class="rounded">
                                    <?php else: ?>
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                            <i class="fas fa-image text-muted"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-0"><?php echo htmlspecialchars($item['name']); ?></h6>
                                    <small class="text-muted">Quantity: <?php echo $item['quantity']; ?></small>
                                </div>
                                <div>
                                    <strong>₹<?php echo number_format($item['price'] * $item['quantity'], 2); ?></strong>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Order Summary -->
                    <div class="card">
                        <div class="card-header">
                            <h5>Order Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Subtotal:</span>
                                <span>₹<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Tax (10%):</span>
                                <span>₹<?php echo number_format($tax, 2); ?></span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span>Shipping:</span>
                                <span class="text-success">FREE</span>
                            </div>
                            <hr>
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total:</strong>
                                <strong>₹<?php echo number_format($total, 2); ?></strong>
                            </div>
                            
                            <?php if(!empty($addresses)): ?>
                                <button type="submit" name="checkout" class="btn btn-success btn-lg w-100">
                                    <i class="fas fa-credit-card"></i> Place Order
                                </button>
                            <?php else: ?>
                                <div class="alert alert-warning">
                                    <small>Please add a delivery address to continue.</small>
                                </div>
                            <?php endif; ?>
                            
                            <a href="cart.php" class="btn btn-outline-secondary w-100 mt-2">
                                <i class="fas fa-arrow-left"></i> Back to Cart
                            </a>
                        </div>
                    </div>

                    <!-- Payment Info -->
                    <div class="card mt-3">
                        <div class="card-header">
                            <h6>Payment Information</h6>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i>
                                <small>This is a demo. Payment processing is simulated and will always succeed.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
</body>
</html>
