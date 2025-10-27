// Add to Cart Function (Form-based, no longer needed)
// This function is kept for compatibility but forms handle the submission
function addToCart(productId, quantity = 1) {
    // Forms now handle cart operations directly
    console.log('Cart operations are now handled by forms');
}

// Add to Wishlist Function (Form-based, no longer needed)
function addToWishlist(productId) {
    // Forms now handle wishlist operations directly
    console.log('Wishlist operations are now handled by forms');
}

// Remove from Wishlist Function (Form-based, no longer needed)
function removeFromWishlist(productId) {
    // Forms now handle wishlist operations directly
    console.log('Wishlist operations are now handled by forms');
}

// Update Cart Quantity (Form-based, no longer needed)
function updateCartQuantity(productId, quantity) {
    // Forms now handle cart operations directly
    console.log('Cart operations are now handled by forms');
}

// Remove from Cart (Form-based, no longer needed)
function removeFromCart(productId) {
    // Forms now handle cart operations directly
    console.log('Cart operations are now handled by forms');
}

// Show Alert Function
function showAlert(message, type) {
    // Remove existing alerts
    const existingAlerts = document.querySelectorAll('.alert');
    existingAlerts.forEach(alert => alert.remove());
    
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show`;
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    // Insert at the top of the container
    const container = document.querySelector('.container');
    if(container) {
        container.insertBefore(alertDiv, container.firstChild);
    } else {
        document.body.insertBefore(alertDiv, document.body.firstChild);
    }
    
    // Auto remove after 5 seconds
    setTimeout(() => {
        if(alertDiv.parentNode) {
            alertDiv.remove();
        }
    }, 5000);
}

// Update Cart Count (No longer needed with form-based approach)
function updateCartCount() {
    // Cart count is now handled by server-side rendering
    console.log('Cart count is now handled by server-side rendering');
}

// Search Function
function searchProducts() {
    const searchTerm = document.getElementById('searchInput').value;
    const categoryId = document.getElementById('categorySelect').value;
    const sortBy = document.getElementById('sortSelect').value;
    
    let url = 'public/index.php?';
    const params = [];
    
    if(searchTerm) params.push(`search=${encodeURIComponent(searchTerm)}`);
    if(categoryId) params.push(`category=${categoryId}`);
    if(sortBy) params.push(`sort=${sortBy}`);
    
    if(params.length > 0) {
        url += params.join('&');
    }
    
    window.location.href = url;
}

// View Order Details (No longer needed with form-based approach)
function viewOrderDetails(orderId) {
    // Order details are now handled by server-side rendering
    console.log('Order details are now handled by server-side rendering');
}

// Form Validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if(!form) return false;
    
    const requiredFields = form.querySelectorAll('[required]');
    let isValid = true;
    
    requiredFields.forEach(field => {
        if(!field.value.trim()) {
            field.classList.add('is-invalid');
            isValid = false;
        } else {
            field.classList.remove('is-invalid');
        }
    });
    
    return isValid;
}

// Image Preview
function previewImage(input, previewId) {
    const preview = document.getElementById(previewId);
    if(input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Confirm Delete
function confirmDelete(message = 'Are you sure you want to delete this item?') {
    return confirm(message);
}

// Format Currency
function formatCurrency(amount) {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(amount);
}

// Format Date
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

// Loading State
function setLoadingState(element, isLoading) {
    if(isLoading) {
        element.disabled = true;
        element.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
    } else {
        element.disabled = false;
        element.innerHTML = element.getAttribute('data-original-text') || 'Submit';
    }
}

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    // Update cart count on page load
    updateCartCount();
    
    // Add loading states to forms
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitBtn = form.querySelector('button[type="submit"]');
            if(submitBtn) {
                submitBtn.setAttribute('data-original-text', submitBtn.innerHTML);
                setLoadingState(submitBtn, true);
            }
        });
    });
    
    // Add fade-in animation to cards
    const cards = document.querySelectorAll('.card');
    cards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.1}s`;
        card.classList.add('fade-in');
    });
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
    alerts.forEach(alert => {
        setTimeout(() => {
            if(alert.parentNode) {
                alert.remove();
            }
        }, 5000);
    });
    
    // Add smooth scrolling to anchor links
    const anchorLinks = document.querySelectorAll('a[href^="#"]');
    anchorLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if(target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Add tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Add popovers
    const popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });
});

// Utility Functions
const Utils = {
    // Debounce function
    debounce: function(func, wait, immediate) {
        let timeout;
        return function executedFunction() {
            const context = this;
            const args = arguments;
            const later = function() {
                timeout = null;
                if (!immediate) func.apply(context, args);
            };
            const callNow = immediate && !timeout;
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
            if (callNow) func.apply(context, args);
        };
    },
    
    // Throttle function
    throttle: function(func, limit) {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    },
    
    // Get URL parameters
    getUrlParams: function() {
        const params = {};
        const urlSearchParams = new URLSearchParams(window.location.search);
        for (const [key, value] of urlSearchParams) {
            params[key] = value;
        }
        return params;
    },
    
    // Set URL parameter
    setUrlParam: function(key, value) {
        const url = new URL(window.location);
        url.searchParams.set(key, value);
        window.history.pushState({}, '', url);
    }
};

// Export functions for global use
window.addToCart = addToCart;
window.addToWishlist = addToWishlist;
window.removeFromWishlist = removeFromWishlist;
window.updateCartQuantity = updateCartQuantity;
window.removeFromCart = removeFromCart;
window.showAlert = showAlert;
window.updateCartCount = updateCartCount;
window.searchProducts = searchProducts;
window.viewOrderDetails = viewOrderDetails;
window.validateForm = validateForm;
window.previewImage = previewImage;
window.confirmDelete = confirmDelete;
window.formatCurrency = formatCurrency;
window.formatDate = formatDate;
window.setLoadingState = setLoadingState;
window.Utils = Utils;
