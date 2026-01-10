/**
 * KATYURA ELITE - SEO Configuration & Helper Functions
 * Comprehensive SEO optimization for better search engine visibility
 */

const SEO_CONFIG = {
    siteName: 'KATYURA ELITE',
    siteUrl: 'https://katyuraelite.com', // Update with your actual domain
    defaultTitle: 'KATYURA ELITE - Luxury Crafted for the Exceptional Woman',
    defaultDescription: 'Discover exclusive, handcrafted women\'s couture collections and bespoke designs. KATYURA ELITE - Where celestial elegance meets limitless luxury.',
    defaultKeywords: 'luxury fashion, women\'s couture, designer clothing, bespoke fashion, handcrafted fashion, luxury handbags, bridal couture, evening wear, designer bags, luxury accessories',
    author: 'Yogesh Katyura',
    twitterHandle: '@KatyuraElite', // Update with your Twitter handle
    facebookAppId: '', // Add if you have Facebook App ID
    organizationSchema: {
        "@context": "https://schema.org",
        "@type": "FashionStore",
        "name": "KATYURA ELITE",
        "description": "Luxury women's couture and bespoke fashion design",
        "url": "https://katyuraelite.com",
        "logo": "https://katyuraelite.com/assets/images/logo.png",
        "foundingDate": "2020",
        "founder": {
            "@type": "Person",
            "name": "Yogesh Katyura"
        },
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "IN"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "contactType": "Customer Service",
            "telephone": "+91-9XXXXXXXXX"
        },
        "sameAs": [
            "https://www.instagram.com/katyuraelite",
            "https://www.facebook.com/katyuraelite",
            "https://www.pinterest.com/katyuraelite"
        ]
    }
};

// Page-specific SEO configurations
const PAGE_SEO = {
    'index.html': {
        title: 'KATYURA ELITE - Luxury Women\'s Couture & Designer Fashion',
        description: 'Discover exclusive, handcrafted women\'s couture collections and bespoke designs. KATYURA ELITE - Where celestial elegance meets limitless luxury.',
        keywords: 'luxury fashion, women\'s couture, designer clothing, bespoke fashion, handcrafted fashion, KATYURA ELITE',
        type: 'website'
    },
    'collections.html': {
        title: 'Designer Collections - KATYURA ELITE | Luxury Women\'s Fashion',
        description: 'Explore KATYURA ELITE\'s exclusive couture collections including bridal, evening wear, and resort fashion. Handcrafted luxury for the exceptional woman.',
        keywords: 'designer collections, luxury fashion collections, bridal couture, evening wear, resort fashion, women\'s designer clothing',
        type: 'website'
    },
    'bags.html': {
        title: 'Stylish Bags - KATYURA ELITE | Luxury Designer Handbags',
        description: 'Discover KATYURA ELITE\'s exquisite collection of luxury designer handbags. Timeless elegance meets contemporary style.',
        keywords: 'luxury handbags, designer bags, leather handbags, evening clutches, tote bags, shoulder bags, designer accessories',
        type: 'website'
    },
    'about.html': {
        title: 'About Yogesh Katyura - KATYURA ELITE | Our Story',
        description: 'Learn about Yogesh Katyura and the vision behind KATYURA ELITE. Crafting exceptional couture with passion, artistry, and timeless elegance.',
        keywords: 'Yogesh Katyura, fashion designer, about KATYURA ELITE, luxury fashion designer, couture designer',
        type: 'website'
    },
    'bespoke.html': {
        title: 'Bespoke Services - KATYURA ELITE | Custom Luxury Fashion',
        description: 'Experience personalized luxury with KATYURA ELITE\'s bespoke fashion services. Custom-designed couture tailored exclusively for you.',
        keywords: 'bespoke fashion, custom couture, personalized fashion, tailored clothing, custom designer clothing',
        type: 'website'
    },
    'contact.html': {
        title: 'Contact Us - KATYURA ELITE | Get in Touch',
        description: 'Contact KATYURA ELITE for appointments, inquiries, and bespoke consultations. Connect with us to begin your luxury fashion journey.',
        keywords: 'contact KATYURA ELITE, fashion consultation, bespoke appointment, luxury fashion inquiries',
        type: 'website'
    },
    'account.html': {
        title: 'My Account - KATYURA ELITE | Customer Dashboard',
        description: 'Access your KATYURA ELITE account to manage orders, appointments, and personal information.',
        keywords: 'customer account, my orders, fashion account, user dashboard',
        type: 'website'
    }
};

/**
 * Generate SEO meta tags HTML for a specific page
 * @param {string} pageName - The HTML file name (e.g., 'index.html')
 * @returns {string} HTML meta tags
 */
function generateSEOMetaTags(pageName) {
    const pageConfig = PAGE_SEO[pageName] || {
        title: SEO_CONFIG.defaultTitle,
        description: SEO_CONFIG.defaultDescription,
        keywords: SEO_CONFIG.defaultKeywords,
        type: 'website'
    };

    const fullUrl = `${SEO_CONFIG.siteUrl}/${pageName}`;
    const imageUrl = `${SEO_CONFIG.siteUrl}/assets/images/og-image.jpg`; // Default OG image

    return `
    <!-- Primary Meta Tags -->
    <title>${pageConfig.title}</title>
    <meta name="title" content="${pageConfig.title}">
    <meta name="description" content="${pageConfig.description}">
    <meta name="keywords" content="${pageConfig.keywords}">
    <meta name="author" content="${SEO_CONFIG.author}">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="revisit-after" content="7 days">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="${fullUrl}">
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="${pageConfig.type}">
    <meta property="og:url" content="${fullUrl}">
    <meta property="og:title" content="${pageConfig.title}">
    <meta property="og:description" content="${pageConfig.description}">
    <meta property="og:image" content="${imageUrl}">
    <meta property="og:site_name" content="${SEO_CONFIG.siteName}">
    <meta property="og:locale" content="en_US">
    ${SEO_CONFIG.facebookAppId ? `<meta property="fb:app_id" content="${SEO_CONFIG.facebookAppId}">` : ''}
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="${fullUrl}">
    <meta property="twitter:title" content="${pageConfig.title}">
    <meta property="twitter:description" content="${pageConfig.description}">
    <meta property="twitter:image" content="${imageUrl}">
    ${SEO_CONFIG.twitterHandle ? `<meta name="twitter:site" content="${SEO_CONFIG.twitterHandle}">` : ''}
    ${SEO_CONFIG.twitterHandle ? `<meta name="twitter:creator" content="${SEO_CONFIG.twitterHandle}">` : ''}
    
    <!-- Additional SEO Tags -->
    <meta name="theme-color" content="#c9a96e">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    
    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link rel="dns-prefetch" href="https://unpkg.com">
    <link rel="dns-prefetch" href="https://cdn.jsdelivr.net">
    <link rel="dns-prefetch" href="https://cdnjs.cloudflare.com">
    `;
}

/**
 * Generate JSON-LD structured data
 * @param {string} type - Schema type (Organization, Product, WebPage, etc.)
 * @param {object} data - Data for the schema
 * @returns {string} JSON-LD script tag
 */
function generateStructuredData(type, data = {}) {
    let schema;

    switch (type) {
        case 'Organization':
            schema = SEO_CONFIG.organizationSchema;
            break;
        case 'WebPage':
            schema = {
                "@context": "https://schema.org",
                "@type": "WebPage",
                ...data
            };
            break;
        case 'Product':
            schema = {
                "@context": "https://schema.org",
                "@type": "Product",
                ...data
            };
            break;
        case 'BreadcrumbList':
            schema = {
                "@context": "https://schema.org",
                "@type": "BreadcrumbList",
                ...data
            };
            break;
        default:
            schema = data;
    }

    return `<script type="application/ld+json">${JSON.stringify(schema, null, 2)}</script>`;
}

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { SEO_CONFIG, PAGE_SEO, generateSEOMetaTags, generateStructuredData };
}
