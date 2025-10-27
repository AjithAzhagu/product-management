<?php
require_once '../includes/functions.php';

$functions = new Functions();

// Redirect to login if not logged in
if(!$functions->isLoggedIn()) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$addresses = $functions->getUserAddresses($user_id);

$success = '';
$error = '';

// Handle form submission
if($_POST) {
    $action = $_POST['action'] ?? '';
    
    if($action == 'add') {
        $data = [
            'address_line1' => $_POST['address_line1'] ?? '',
            'address_line2' => $_POST['address_line2'] ?? '',
            'city' => $_POST['city'] ?? '',
            'state' => $_POST['state'] ?? '',
            'postal_code' => $_POST['postal_code'] ?? '',
            'country' => $_POST['country'] ?? ''
        ];
        
        if(empty($data['address_line1']) || empty($data['city']) || empty($data['state']) || empty($data['postal_code']) || empty($data['country'])) {
            $error = 'Please fill in all required fields';
        } else {
            if($functions->addAddress($user_id, $data)) {
                $success = 'Address added successfully';
                header('Location: addresses.php');
                exit;
            } else {
                $error = 'Failed to add address';
            }
        }
    } elseif($action == 'edit') {
        $id = $_POST['id'] ?? 0;
        $data = [
            'address_line1' => $_POST['address_line1'] ?? '',
            'address_line2' => $_POST['address_line2'] ?? '',
            'city' => $_POST['city'] ?? '',
            'state' => $_POST['state'] ?? '',
            'postal_code' => $_POST['postal_code'] ?? '',
            'country' => $_POST['country'] ?? ''
        ];
        
        if($functions->updateAddress($id, $data)) {
            $success = 'Address updated successfully';
            header('Location: addresses.php');
            exit;
        } else {
            $error = 'Failed to update address';
        }
    } elseif($action == 'delete') {
        $id = $_POST['id'] ?? 0;
        if($functions->deleteAddress($id)) {
            $success = 'Address deleted successfully';
            header('Location: addresses.php');
            exit;
        } else {
            $error = 'Failed to delete address';
        }
    }
}

// Get address for editing
$edit_address = null;
if(isset($_GET['edit'])) {
    $edit_address = $functions->getAddress($_GET['edit']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Addresses - Product Management</title>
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
                            Cart <span class="badge bg-primary cart-count">0</span>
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
                <h1>Manage Addresses</h1>
                <p class="text-muted">Add, edit, or delete your delivery addresses.</p>
            </div>
        </div>

        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-8">
                <!-- Address List -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5>Your Addresses</h5>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                            <i class="fas fa-plus"></i> Add New Address
                        </button>
                    </div>
                    <div class="card-body">
                        <?php if(empty($addresses)): ?>
                            <div class="text-center py-4">
                                <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                                <h5>No addresses found</h5>
                                <p class="text-muted">Add your first delivery address to get started.</p>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                                    Add Address
                                </button>
                            </div>
                        <?php else: ?>
                            <?php foreach($addresses as $address): ?>
                            <div class="border p-3 rounded mb-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="mb-1">
                                            <?php echo htmlspecialchars($address['address_line1']); ?>
                                            <?php if($address['is_default']): ?>
                                                <span class="badge bg-primary">Default</span>
                                            <?php endif; ?>
                                        </h6>
                                        <?php if($address['address_line2']): ?>
                                            <p class="mb-1"><?php echo htmlspecialchars($address['address_line2']); ?></p>
                                        <?php endif; ?>
                                        <p class="mb-1"><?php echo htmlspecialchars($address['city'] . ', ' . $address['state'] . ' ' . $address['postal_code']); ?></p>
                                        <p class="mb-0"><?php echo htmlspecialchars($address['country']); ?></p>
                                    </div>
                                    <div>
                                        <button class="btn btn-sm btn-outline-primary" onclick="editAddress(<?php echo $address['id']; ?>)">
                                            <i class="fas fa-edit"></i> Edit
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteAddress(<?php echo $address['id']; ?>)">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addAddressModal">
                                <i class="fas fa-plus"></i> Add New Address
                            </button>
                            <a href="dashboard.php" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Dashboard
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Address Modal -->
    <div class="modal fade" id="addAddressModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="mb-3">
                            <label for="address_line1" class="form-label">Address Line 1 *</label>
                            <input type="text" class="form-control" id="address_line1" name="address_line1" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="address_line2" class="form-label">Address Line 2</label>
                            <input type="text" class="form-control" id="address_line2" name="address_line2">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="city" class="form-label">City *</label>
                                    <input type="text" class="form-control" id="city" name="city" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="state" class="form-label">State *</label>
                                    <input type="text" class="form-control" id="state" name="state" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="postal_code" class="form-label">Postal Code *</label>
                                    <input type="text" class="form-control" id="postal_code" name="postal_code" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="country" class="form-label">Country *</label>
                                    <input type="text" class="form-control" id="country" name="country" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Add Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Address Modal -->
    <div class="modal fade" id="editAddressModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="editAddressForm">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="edit">
                        <input type="hidden" name="id" id="edit_address_id">
                        
                        <div class="mb-3">
                            <label for="edit_address_line1" class="form-label">Address Line 1 *</label>
                            <input type="text" class="form-control" id="edit_address_line1" name="address_line1" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="edit_address_line2" class="form-label">Address Line 2</label>
                            <input type="text" class="form-control" id="edit_address_line2" name="address_line2">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_city" class="form-label">City *</label>
                                    <input type="text" class="form-control" id="edit_city" name="city" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_state" class="form-label">State *</label>
                                    <input type="text" class="form-control" id="edit_state" name="state" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_postal_code" class="form-label">Postal Code *</label>
                                    <input type="text" class="form-control" id="edit_postal_code" name="postal_code" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="edit_country" class="form-label">Country *</label>
                                    <input type="text" class="form-control" id="edit_country" name="country" required>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteAddressModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Delete Address</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="deleteAddressForm">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="id" id="delete_address_id">
                        <p>Are you sure you want to delete this address? This action cannot be undone.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Delete Address</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/main.js"></script>
    <script>
        function editAddress(addressId) {
            // This would typically fetch address data via AJAX
            // For now, we'll redirect to edit page
            window.location.href = 'addresses.php?edit=' + addressId;
        }
        
        function deleteAddress(addressId) {
            document.getElementById('delete_address_id').value = addressId;
            new bootstrap.Modal(document.getElementById('deleteAddressModal')).show();
        }
        
        <?php if($edit_address): ?>
        // Populate edit form if editing
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('edit_address_id').value = <?php echo $edit_address['id']; ?>;
            document.getElementById('edit_address_line1').value = '<?php echo htmlspecialchars($edit_address['address_line1']); ?>';
            document.getElementById('edit_address_line2').value = '<?php echo htmlspecialchars($edit_address['address_line2']); ?>';
            document.getElementById('edit_city').value = '<?php echo htmlspecialchars($edit_address['city']); ?>';
            document.getElementById('edit_state').value = '<?php echo htmlspecialchars($edit_address['state']); ?>';
            document.getElementById('edit_postal_code').value = '<?php echo htmlspecialchars($edit_address['postal_code']); ?>';
            document.getElementById('edit_country').value = '<?php echo htmlspecialchars($edit_address['country']); ?>';
            new bootstrap.Modal(document.getElementById('editAddressModal')).show();
        });
        <?php endif; ?>
    </script>
</body>
</html>
