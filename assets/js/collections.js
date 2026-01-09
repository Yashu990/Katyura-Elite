// ================================================
// KATYURA ELITE - Collections Page JavaScript
// ================================================

// Collection data
const collections = [
    {
        id: 0,
        title: 'Midnight Serenade',
        category: 'evening',
        description: 'A symphony of midnight blue silk with hand-embroidered celestial motifs',
        image: 'assets/images/collection_midnight_serenade_1767864314228.png',
        features: ['Hand-embroidered celestial motifs', 'Italian silk fabric', 'Custom tailoring included', 'One of three pieces']
    },
    {
        id: 1,
        title: 'Ethereal Dream',
        category: 'bridal',
        description: 'Delicate ivory lace with pearl embellishments and a cathedral train',
        image: 'assets/images/collection_ethereal_dream_1767864334605.png',
        features: ['Delicate French lace', 'Hand-sewn pearl details', 'Cathedral length train', 'Complimentary veil included']
    },
    {
        id: 2,
        title: 'Golden Horizon',
        category: 'resort',
        description: 'Flowing chiffon in sunset gold with bohemian elegance',
        image: 'assets/images/collection_golden_horizon_1767864357028.png',
        features: ['Lightweight silk chiffon', 'Bohemian-inspired design', 'Perfect for tropical destinations', 'Includes matching accessories']
    },
    {
        id: 3,
        title: 'Royal Mystique',
        category: 'evening',
        description: 'Deep purple velvet with regal gold embroidery and Swarovski crystals',
        image: 'assets/images/collection_royal_mystique_1767864418709.png',
        features: ['Premium Italian velvet', 'Hand-applied Swarovski crystals', 'Gold thread embroidery', 'Red carpet ready']
    },
    {
        id: 4,
        title: 'Champagne Elegance',
        category: 'bridal',
        description: 'Sophisticated champagne satin with Art Deco beading',
        image: 'assets/images/collection_champagne_elegance_1767864440996.png',
        features: ['Art Deco bead work', 'Luxurious champagne satin', 'Vintage-inspired silhouette', 'Custom sizing available']
    },
    {
        id: 5,
        title: 'Ocean Breeze',
        category: 'resort',
        description: 'Flowing azure linen with hand-painted wave details',
        image: 'assets/images/collection_ocean_breeze_1767864460468.png',
        features: ['Hand-painted details', 'Breathable linen blend', 'Effortless style', 'Beach to dinner versatility']
    },
    {
        id: 6,
        title: 'Crimson Passion',
        category: 'evening',
        description: 'Bold red silk with dramatic mermaid silhouette',
        image: 'assets/images/collection_crimson_passion_1767864478085.png',
        features: ['Show-stopping red hue', 'Mermaid silhouette', 'Architectural design', 'Statement making piece']
    },
    {
        id: 7,
        title: 'Winter Romance',
        category: 'bridal',
        description: 'Ice blue tulle with snowflake crystal embellishments',
        image: 'assets/images/collection_winter_romance_1767864499951.png',
        features: ['Delicate tulle layers', 'Snowflake crystal pattern', 'Winter wonderland theme', 'Perfect for winter weddings']
    },
    {
        id: 8,
        title: 'Coral Sunset',
        category: 'resort',
        description: 'Vibrant coral silk with tropical-inspired prints',
        image: 'assets/images/resort_collection_1767861554630.png',
        features: ['Vibrant tropical colors', 'Silk blend fabric', 'Resort luxury', 'Eye-catching design']
    }
];

// Initialize
document.addEventListener('DOMContentLoaded', () => {
    initFilters();
    initLoadMore();
});

// ============ FILTER FUNCTIONALITY ============
function initFilters() {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const collectionItems = document.querySelectorAll('.collection-item');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const filter = btn.getAttribute('data-filter');

            // Update active button
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            // Filter items
            filterCollections(filter, collectionItems);
        });
    });
}

function filterCollections(filter, items) {
    items.forEach((item, index) => {
        const category = item.getAttribute('data-category');

        if (filter === 'all' || category === filter) {
            // Show item with animation
            item.classList.remove('hidden');
            item.style.animation = `fadeInGrid 0.5s ease-out ${index * 0.1}s both`;
        } else {
            // Hide item
            item.classList.add('hidden');
        }
    });

    // Reinitialize AOS for filtered items
    if (typeof AOS !== 'undefined') {
        AOS.refresh();
    }
}

// ============ LOAD MORE FUNCTIONALITY ============
function initLoadMore() {
    const loadMoreBtn = document.getElementById('load-more-btn');

    if (!loadMoreBtn) return;

    loadMoreBtn.addEventListener('click', () => {
        // Show loading state
        loadMoreBtn.classList.add('loading');
        loadMoreBtn.textContent = 'Loading...';

        // Simulate loading more items (replace with actual API call)
        setTimeout(() => {
            loadMoreBtn.classList.remove('loading');
            loadMoreBtn.textContent = 'Load More Collections';

            showNotification('All collections are currently displayed', 'info');
        }, 1000);
    });
}

// ============ QUICK VIEW MODAL ============
function openQuickView(index) {
    const modal = document.getElementById('quick-view-modal');
    const collection = collections[index];

    if (!modal || !collection) return;

    // Populate modal content
    document.getElementById('quick-view-category').textContent = `${collection.category.charAt(0).toUpperCase() + collection.category.slice(1)} Collection`;
    document.getElementById('quick-view-title').textContent = collection.title;
    document.getElementById('quick-view-description').textContent = collection.description;

    // Set image instead of gradient
    const imgElement = document.getElementById('quick-view-img');
    imgElement.style.backgroundImage = `url('${collection.image}')`;
    imgElement.style.backgroundSize = 'cover';
    imgElement.style.backgroundPosition = 'top center'; // Better for fashion photos

    // Show modal
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';

    // Close on Escape key
    document.addEventListener('keydown', handleEscapeKey);
}

function closeQuickView() {
    const modal = document.getElementById('quick-view-modal');

    if (!modal) return;

    modal.classList.remove('active');
    document.body.style.overflow = '';

    // Remove escape key listener
    document.removeEventListener('keydown', handleEscapeKey);
}

function handleEscapeKey(e) {
    if (e.key === 'Escape') {
        closeQuickView();
    }
}

// ============ CONTACT FOR SPECIFIC PIECE ============
function contactForPiece(pieceName) {
    // Store the piece name in sessionStorage to pass to contact form
    sessionStorage.setItem('inquiryPiece', pieceName);

    // Redirect to bespoke page
    window.location.href = `bespoke.html?piece=${encodeURIComponent(pieceName)}`;
}

// ============ URL PARAMETER HANDLING ============
// Check for category filter from URL
function checkURLFilter() {
    const urlParams = new URLSearchParams(window.location.search);
    const category = urlParams.get('category');

    if (category) {
        const filterBtn = document.querySelector(`[data-filter="${category}"]`);
        if (filterBtn) {
            filterBtn.click();
        }
    }
}

// Run on page load
document.addEventListener('DOMContentLoaded', checkURLFilter);

// ============ SEARCH FUNCTIONALITY (Optional Enhancement) ============
function initSearch() {
    const searchInput = document.getElementById('collection-search');

    if (!searchInput) return;

    searchInput.addEventListener('input', (e) => {
        const searchTerm = e.target.value.toLowerCase();
        const collectionItems = document.querySelectorAll('.collection-item');

        collectionItems.forEach(item => {
            const title = item.querySelector('.collection-title').textContent.toLowerCase();
            const description = item.querySelector('.collection-description').textContent.toLowerCase();

            if (title.includes(searchTerm) || description.includes(searchTerm)) {
                item.classList.remove('hidden');
            } else {
                item.classList.add('hidden');
            }
        });
    });
}

// Initialize search if search input exists
document.addEventListener('DOMContentLoaded', initSearch);

// ============ SMOOTH SCROLL TO COLLECTIONS ============
function scrollToCollections() {
    const collectionsSection = document.querySelector('.collections-section');
    if (collectionsSection) {
        const headerHeight = document.getElementById('header')?.offsetHeight || 0;
        const filterHeight = document.querySelector('.filter-section')?.offsetHeight || 0;
        const targetPosition = collectionsSection.offsetTop - headerHeight - filterHeight - 20;

        window.scrollTo({
            top: targetPosition,
            behavior: 'smooth'
        });
    }
}

// ============ EXPORT FUNCTIONS FOR GLOBAL USE ============
window.openQuickView = openQuickView;
window.closeQuickView = closeQuickView;
window.contactForPiece = contactForPiece;
window.scrollToCollections = scrollToCollections;
