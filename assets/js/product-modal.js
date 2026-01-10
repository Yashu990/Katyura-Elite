/* ========================================
   PRODUCT MODAL JAVASCRIPT
   Interactive Product Details
   ======================================== */

// Product Data
const productData = {
    'product-ivory-kurta': {
        name: 'Ivory Embroidered Kurta Set with Palazzo',
        category: 'Evening Collection',
        price: 24000,
        originalPrice: 30000,
        discount: 20,
        featured: true,
        image: 'assets/images/product_ivory_kurta.png',
        description: 'Experience timeless elegance with our exquisite ivory embroidered kurta set. Crafted from premium fabrics with intricate hand embroidery, this ensemble epitomizes sophistication and grace. Perfect for evening gatherings and special occasions.',
        features: [
            'Premium quality silk fabric',
            'Intricate hand embroidery with gold thread',
            'Comfortable palazzo pants included',
            'Elegant kurta with detailed neckline',
            'Perfect for evening events and celebrations',
            'Available in standard and custom sizes'
        ],
        details: {
            'Fabric': 'Pure Silk with Embroidery',
            'Work': 'Hand Embroidered with Zari',
            'Includes': 'Kurta + Palazzo + Dupatta',
           'Care': 'Dry Clean Only',
            'Occasion': 'Evening Wear, Festive',
            'Fit': 'Regular Fit'
        }
    },
    'product-pink-lehenga': {
        name: 'Rose Pink Designer Lehenga with Heavy Embroidery',
        category: 'Bridal Collection',
        price: 95000,
        originalPrice: 120000,
        discount: 21,
        new: true,
        image: 'assets/images/product_pink_lehenga.png',
        description: 'Make your special day unforgettable with this stunning rose pink bridal lehenga. Featuring exquisite heavy embroidery and premium craftsmanship, this masterpiece is designed to make you shine on your wedding day.',
        features: [
            'Premium silk lehenga with heavy embroidery',
            'Intricate handwork with sequins and beads',
            'Designer blouse with detailed embellishments',
            'Luxurious dupatta with embroidered border',
            'Perfect for brides and special occasions',
            'Comes with matching accessories'
        ],
        details: {
            'Fabric': 'Silk with Heavy Embroidery',
            'Work': 'Zari, Sequins, Beads',
            'Includes': 'Lehenga + Blouse + Dupatta',
            'Care': 'Dry Clean Only',
            'Occasion': 'Bridal, Wedding',
            'Fit': 'Custom Fit Available'
        }
    },
    'product-hotpink-kurta': {
        name: 'Hot Pink Embellished Short Kurta with Palazzo',
        category: 'Festive Collection',
        price: 14400,
        originalPrice: 18000,
        discount: 15,
        image: 'assets/images/product_hotpink_kurta.png',
        description: 'Add vibrant elegance to your wardrobe with this stunning hot pink kurta set. Perfect for festive occasions, featuring beautiful embellishments and a contemporary silhouette that blends tradition with modern style.',
        features: [
            'Contemporary short kurta design',
            'Beautiful embellishments and embroidery',
            'Flowing palazzo pants for comfort',
            'Vibrant hot pink color',
            'Perfect for festivals and celebrations',
            'Easy to style and maintain'
        ],
        details: {
            'Fabric': 'Georgette with Embellishments',
            'Work': 'Machine and Hand Embroidery',
            'Includes': 'Kurta + Palazzo',
            'Care': 'Gentle Hand Wash or Dry Clean',
            'Occasion': 'Festive, Party Wear',
            'Fit': 'Regular Fit'
        }
    },
    'product-mustard-outfit': {
        name: 'Mustard Velvet Kurta with Intricate Embroidery',
        category: 'Luxury Collection',
        price: 32000,
        new: true,
        image: 'assets/images/product_mustard_outfit.png',
        description: 'Experience luxury with this exquisite mustard velvet kurta. Featuring intricate embroidery and premium velvet fabric, this piece is perfect for those who appreciate fine craftsmanship and timeless elegance.',
        features: [
            'Premium velvet fabric for luxury feel',
            'Intricate gold embroidery work',
            'Rich mustard color perfect for festivities',
            'Comfortable and elegant fit',
            'Ideal for winter weddings',
            'Comes with embroidered dupatta'
        ],
        details: {
            'Fabric': 'Pure Velvet',
            'Work': 'Zari and Thread Embroidery',
            'Includes': 'Kurta + Churidar + Dupatta',
            'Care': 'Dry Clean Only',
            'Occasion': 'Wedding, Luxury Events',
            'Fit': 'Regular Fit'
        }
    },
    'product-green-anarkali': {
        name: 'Emerald Green Embroidered Anarkali Suit',
        category: 'Party Wear',
        price: 28000,
        originalPrice: 35000,
        discount: 20,
        image: 'assets/images/product_green_anarkali.png',
        description: 'Stand out at any party with this stunning emerald green anarkali suit. The rich color combined with beautiful embroidery creates a regal look that\'s perfect for celebrations and special events.',
        features: [
            'Flowy anarkali silhouette',
            'Rich emerald green color',
            'Beautiful gold embroidery',
            'Comfortable for all-day wear',
            'Perfect for parties and celebrations',
            'Includes matching dupatta'
        ],
        details: {
            'Fabric': 'Georgette with Embroidery',
            'Work': 'Thread and Zari Work',
            'Includes': 'Anarkali + Churidar + Dupatta',
            'Care': 'Dry Clean Recommended',
            'Occasion': 'Party, Festive',
            'Fit': 'Flared Fit'
        }
    },
    'product-navy-sharara': {
        name: 'Navy Blue Embroidered Sharara Suit',
        category: 'Wedding Collection',
        price: 24600,
        originalPrice: 30000,
        discount: 18,
        featured: true,
        image: 'assets/images/product_navy_sharara.png',
        description: 'Make a statement at weddings with this elegant navy blue sharara suit. Featuring exquisite embroidery and a flattering silhouette, this ensemble is designed for the modern woman who loves traditional elegance.',
        features: [
            'Navy blue with gold embroidery',
            'Flared sharara pants',
            'Designer kurta with embellishments',
            'Heavy embroidered dupatta',
            'Perfect for wedding functions',
            'Comfortable and stylish'
        ],
        details: {
            'Fabric': 'Silk with Embroidery',
            'Work': 'Gold Zari and Sequin Work',
            'Includes': 'Kurta + Sharara + Dupatta',
            'Care': 'Dry Clean Only',
            'Occasion': 'Wedding, Sangeet',
            'Fit': 'Flared Fit'
        }
    }
};

// Open Product Modal
function openProductModal(productClass) {
    const product = productData[productClass];
    if (!product) return;
    
    const modal = document.getElementById('productModal');
    if (!modal) return;
    
    // Update modal content
    document.getElementById('modalProductImage').src = product.image;
    document.getElementById('modalProductCategory').textContent = product.category;
    document.getElementById('modalProductName').textContent = product.name;
    document.getElementById('modalProductDescription').textContent = product.description;
    document.getElementById('modalPriceCurrent').textContent = `₹${product.price.toLocaleString('en-IN')}`;
    
    // Handle original price and discount
    const priceOriginal = document.getElementById('modalPriceOriginal');
    const discountBadge = document.getElementById('modalDiscountBadge');
    
    if (product.originalPrice) {
        priceOriginal.textContent = `₹${product.originalPrice.toLocaleString('en-IN')}`;
        priceOriginal.style.display = 'inline';
        discountBadge.textContent = `${product.discount}% OFF`;
        discountBadge.style.display = 'inline-block';
    } else {
        priceOriginal.style.display = 'none';
        discountBadge.style.display = 'none';
    }
    
    // Update badges
    const badgesContainer = document.getElementById('modalBadges');
    badgesContainer.innerHTML = '';
    
    if (product.featured) {
        badgesContainer.innerHTML += '<div class="product-modal-badge badge-featured">Featured</div>';
    }
    if (product.new) {
        badgesContainer.innerHTML += '<div class="product-modal-badge badge-new-modal">New Arrival</div>';
    }
    if (product.discount) {
        badgesContainer.innerHTML += `<div class="product-modal-badge badge-discount">${product.discount}% OFF</div>`;
    }
    
    // Update features
    const featuresList = document.getElementById('modalFeaturesList');
    featuresList.innerHTML = product.features.map(feature => 
        `<li>${feature}</li>`
    ).join('');
    
    // Update details
    const detailsContainer = document.getElementById('modalDetails');
    detailsContainer.innerHTML = Object.entries(product.details).map(([label, value]) =>
        `<div class="detail-item">
            <span class="detail-label">${label}:</span>
            <span class="detail-value">${value}</span>
        </div>`
    ).join('');
    
    // Show modal
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
}

// Close Product Modal
function closeProductModal() {
    const modal = document.getElementById('productModal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
    }
}

// Add to Bag
function addToBag() {
    const productName = document.getElementById('modalProductName').textContent;
    const selectedSize = document.querySelector('.size-option.selected');
    
    if (!selectedSize) {
        alert('Please select a size first!');
        return;
    }
    
    showNotification(`${productName} (Size: ${selectedSize.textContent}) added to bag!`, 'success');
}

// Add to Wishlist
function addToWishlist() {
    const productName = document.getElementById('modalProductName').textContent;
    showNotification(`${productName} added to wishlist!`, 'success');
}

// Size Selection
function selectSize(element) {
    document.querySelectorAll('.size-option').forEach(option => {
        option.classList.remove('selected');
    });
    element.classList.add('selected');
}

// Initialize Product Cards Click Handlers
document.addEventListener('DOMContentLoaded', () => {
    // Add click handlers to all product cards
    const productCards = document.querySelectorAll('.carousel-product-card');
    
    productCards.forEach(card => {
        card.addEventListener('click', (e) => {
            // Don't open modal if clicking on action buttons
            if (e.target.closest('.carousel-actions')) {
                return;
            }
            
            // Find the product image class
            const imageDiv = card.querySelector('[class*="product-"]');
            if (imageDiv) {
                const productClass = Array.from(imageDiv.classList).find(cls => cls.startsWith('product-'));
                if (productClass) {
                    openProductModal(productClass);
                }
            }
        });
    });
    
    // Close modal on overlay click
    const modal = document.getElementById('productModal');
    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeProductModal();
            }
        });
    }
    
    // Close modal on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeProductModal();
        }
    });
});

// Export functions for global use
window.openProductModal = openProductModal;
window.closeProductModal = closeProductModal;
window.addToBag = addToBag;
window.addToWishlist = addToWishlist;
window.selectSize = selectSize;
