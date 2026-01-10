/**
 * KATYURA ELITE - Service Worker
 * PWA Service Worker for offline functionality and performance optimization
 * Version: 1.0.0
 */

const CACHE_VERSION = 'katyura-elite-v1.0.0';
const CACHE_NAME = `katyura-elite-cache-${CACHE_VERSION}`;
const OFFLINE_CACHE = 'katyura-elite-offline-v1';

// Files to cache immediately on install
const STATIC_ASSETS = [
    '/',
    '/index.html',
    '/collections.html',
    '/bags.html',
    '/about.html',
    '/bespoke.html',
    '/contact.html',
    '/offline.html',

    // CSS Files
    '/assets/css/style.css',
    '/assets/css/enhancements.css',
    '/assets/css/product-carousel.css',
    '/assets/css/product-images.css',
    '/assets/css/product-modal.css',
    '/assets/css/images.css',
    '/assets/css/collections.css',

    // JavaScript Files
    '/assets/js/main.js',
    '/assets/js/product-modal.js',
    '/assets/js/seo-config.js',

    // Images - Logo and key assets
    '/assets/images/logo.png',
    '/assets/images/bags_hero_model.png',
    '/assets/images/hero_astra_noir_1767861498511.png',
    '/assets/images/bridal_collection_1767861535559.png',
    '/assets/images/evening_collection_1767861517394.png',
    '/assets/images/resort_collection_1767861554630.png',

    // Icons
    '/assets/images/icons/icon-192x192.png',
    '/assets/images/icons/icon-512x512.png',

    // Manifest
    '/manifest.json'
];

// External resources to cache
const EXTERNAL_RESOURCES = [
    'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Montserrat:wght@200;300;400;500;600;700&display=swap',
    'https://unpkg.com/aos@2.3.1/dist/aos.css',
    'https://unpkg.com/aos@2.3.1/dist/aos.js',
    'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css',
    'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'
];

// Install Event - Cache static assets
self.addEventListener('install', (event) => {
    console.log('[Service Worker] Installing Service Worker...', event);

    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => {
                console.log('[Service Worker] Caching static assets');
                return cache.addAll(STATIC_ASSETS);
            })
            .then(() => {
                // Try to cache external resources (don't fail if unavailable)
                return caches.open(CACHE_NAME).then((cache) => {
                    return Promise.all(
                        EXTERNAL_RESOURCES.map((url) => {
                            return cache.add(url).catch((err) => {
                                console.log('[Service Worker] Failed to cache:', url);
                            });
                        })
                    );
                });
            })
            .then(() => {
                console.log('[Service Worker] All assets cached successfully');
                return self.skipWaiting(); // Activate immediately
            })
            .catch((err) => {
                console.error('[Service Worker] Cache installation failed:', err);
            })
    );
});

// Activate Event - Clean up old caches
self.addEventListener('activate', (event) => {
    console.log('[Service Worker] Activating Service Worker...', event);

    event.waitUntil(
        caches.keys()
            .then((cacheNames) => {
                return Promise.all(
                    cacheNames.map((cacheName) => {
                        if (cacheName !== CACHE_NAME && cacheName !== OFFLINE_CACHE) {
                            console.log('[Service Worker] Deleting old cache:', cacheName);
                            return caches.delete(cacheName);
                        }
                    })
                );
            })
            .then(() => {
                console.log('[Service Worker] Service Worker activated');
                return self.clients.claim(); // Take control immediately
            })
    );
});

// Fetch Event - Serve from cache with network fallback
self.addEventListener('fetch', (event) => {
    const { request } = event;
    const url = new URL(request.url);

    // Skip cross-origin requests
    if (url.origin !== location.origin && !EXTERNAL_RESOURCES.includes(request.url)) {
        return;
    }

    event.respondWith(
        caches.match(request)
            .then((cachedResponse) => {
                if (cachedResponse) {
                    // Return cached version and update cache in background
                    console.log('[Service Worker] Serving from cache:', request.url);

                    // Update cache in background
                    fetch(request)
                        .then((response) => {
                            if (response && response.status === 200) {
                                caches.open(CACHE_NAME).then((cache) => {
                                    cache.put(request, response);
                                });
                            }
                        })
                        .catch(() => {
                            // Network request failed, but we have cache
                        });

                    return cachedResponse;
                }

                // Not in cache, fetch from network
                return fetch(request)
                    .then((response) => {
                        // Check if valid response
                        if (!response || response.status !== 200 || response.type === 'error') {
                            return response;
                        }

                        // Clone the response
                        const responseToCache = response.clone();

                        // Cache the fetched resource
                        caches.open(CACHE_NAME)
                            .then((cache) => {
                                cache.put(request, responseToCache);
                            });

                        console.log('[Service Worker] Fetched and cached:', request.url);
                        return response;
                    })
                    .catch((error) => {
                        console.error('[Service Worker] Fetch failed:', error);

                        // Return offline page for navigation requests
                        if (request.destination === 'document') {
                            return caches.match('/offline.html');
                        }

                        // Return placeholder for images
                        if (request.destination === 'image') {
                            return caches.match('/assets/images/logo.png');
                        }

                        return new Response('Offline - Resource not available', {
                            status: 503,
                            statusText: 'Service Unavailable',
                            headers: new Headers({
                                'Content-Type': 'text/plain'
                            })
                        });
                    });
            })
    );
});

// Background Sync - For offline form submissions (future enhancement)
self.addEventListener('sync', (event) => {
    console.log('[Service Worker] Background sync:', event.tag);

    if (event.tag === 'sync-forms') {
        event.waitUntil(
            // Sync logic here
            Promise.resolve()
        );
    }
});

// Push Notifications (future enhancement)
self.addEventListener('push', (event) => {
    console.log('[Service Worker] Push notification received:', event);

    const options = {
        body: event.data ? event.data.text() : 'New update from KATYURA ELITE',
        icon: '/assets/images/icons/icon-192x192.png',
        badge: '/assets/images/icons/icon-72x72.png',
        vibrate: [200, 100, 200],
        data: {
            dateOfArrival: Date.now(),
            primaryKey: 1
        },
        actions: [
            {
                action: 'explore',
                title: 'View Now',
                icon: '/assets/images/icons/icon-96x96.png'
            },
            {
                action: 'close',
                title: 'Close',
                icon: '/assets/images/icons/icon-96x96.png'
            }
        ]
    };

    event.waitUntil(
        self.registration.showNotification('KATYURA ELITE', options)
    );
});

// Notification Click Handler
self.addEventListener('notificationclick', (event) => {
    console.log('[Service Worker] Notification clicked:', event);

    event.notification.close();

    if (event.action === 'explore') {
        event.waitUntil(
            clients.openWindow('/')
        );
    }
});

// Message Handler - Communication with main thread
self.addEventListener('message', (event) => {
    console.log('[Service Worker] Message received:', event.data);

    if (event.data && event.data.type === 'SKIP_WAITING') {
        self.skipWaiting();
    }

    if (event.data && event.data.type === 'CACHE_URLS') {
        event.waitUntil(
            caches.open(CACHE_NAME)
                .then((cache) => cache.addAll(event.data.urls))
        );
    }
});

console.log('[Service Worker] Service Worker loaded successfully');
