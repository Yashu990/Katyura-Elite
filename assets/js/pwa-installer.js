/**
 * KATYURA ELITE - PWA Installer & Controller
 * Handles service worker registration, install prompts, and PWA features
 */

// PWA Installation Handler
class PWAInstaller {
    constructor() {
        this.deferredPrompt = null;
        this.isInstalled = false;
        this.init();
    }

    init() {
        // Check if app is already installed
        this.checkInstallStatus();

        // Register service worker
        this.registerServiceWorker();

        // Setup install prompt
        this.setupInstallPrompt();

        // Setup app installed handler
        this.setupAppInstalledHandler();

        // Monitor online/offline status
        this.monitorConnectionStatus();

        // Log PWA capabilities
        this.logPWACapabilities();
    }

    // Check if PWA is already installed
    checkInstallStatus() {
        if (window.matchMedia('(display-mode: standalone)').matches) {
            this.isInstalled = true;
            console.log('[PWA] App is running in standalone mode');
            document.body.classList.add('pwa-installed');
        } else if (window.navigator.standalone === true) {
            this.isInstalled = true;
            console.log('[PWA] App is running in iOS standalone mode');
            document.body.classList.add('pwa-installed');
        }
    }

    // Register Service Worker
    async registerServiceWorker() {
        if ('serviceWorker' in navigator) {
            try {
                const registration = await navigator.serviceWorker.register('/sw.js', {
                    scope: '/'
                });

                console.log('[PWA] Service Worker registered successfully:', registration);

                // Check for updates periodically
                setInterval(() => {
                    registration.update();
                }, 60000); // Check every minute

                // Handle service worker updates
                registration.addEventListener('updatefound', () => {
                    const newWorker = registration.installing;
                    console.log('[PWA] New Service Worker found');

                    newWorker.addEventListener('statechange', () => {
                        if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                            // New service worker is installed but waiting
                            this.showUpdateNotification();
                        }
                    });
                });

            } catch (error) {
                console.error('[PWA] Service Worker registration failed:', error);
            }
        } else {
            console.log('[PWA] Service Workers not supported in this browser');
        }
    }

    // Setup install prompt
    setupInstallPrompt() {
        window.addEventListener('beforeinstallprompt', (e) => {
            // Prevent the default install prompt
            e.preventDefault();

            // Store the event for later use
            this.deferredPrompt = e;

            console.log('[PWA] Install prompt available');

            // Show custom install button
            this.showInstallButton();
        });
    }

    // Show custom install button
    showInstallButton() {
        // Create install button if it doesn't exist
        let installButton = document.getElementById('pwa-install-btn');

        if (!installButton && !this.isInstalled) {
            installButton = this.createInstallButton();
            document.body.appendChild(installButton);
        }

        if (installButton) {
            installButton.style.display = 'block';

            installButton.addEventListener('click', () => {
                this.promptInstall();
            });
        }
    }

    // Create install button element
    createInstallButton() {
        const button = document.createElement('button');
        button.id = 'pwa-install-btn';
        button.className = 'pwa-install-button';
        button.innerHTML = `
            <i class="fas fa-download"></i>
            <span>Install App</span>
        `;

        // Add styles
        const style = document.createElement('style');
        style.textContent = `
            .pwa-install-button {
                position: fixed;
                bottom: 80px;
                right: 20px;
                z-index: 9999;
                background: linear-gradient(135deg, #c9a96e, #8B7355);
                color: white;
                border: none;
                padding: 15px 25px;
                border-radius: 50px;
                font-family: 'Montserrat', sans-serif;
                font-size: 14px;
                font-weight: 600;
                cursor: pointer;
                box-shadow: 0 10px 30px rgba(201, 169, 110, 0.4);
                display: none;
                align-items: center;
                gap: 10px;
                transition: all 0.3s ease;
                animation: slideInRight 0.5s ease;
            }
            
            .pwa-install-button:hover {
                transform: translateY(-3px);
                box-shadow: 0 15px 40px rgba(201, 169, 110, 0.5);
            }
            
            .pwa-install-button i {
                font-size: 16px;
            }
            
            @keyframes slideInRight {
                from {
                    transform: translateX(200px);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
            
            .pwa-update-notification {
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 10000;
                background: #fff;
                color: #333;
                padding: 20px 25px;
                border-radius: 10px;
                box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
                max-width: 350px;
                animation: slideInDown 0.5s ease;
            }
            
            @keyframes slideInDown {
                from {
                    transform: translateY(-100px);
                    opacity: 0;
                }
                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }
            
            .pwa-update-notification h4 {
                margin: 0 0 10px 0;
                font-family: 'Cormorant Garamond', serif;
                font-size: 1.3rem;
                color: #c9a96e;
            }
            
            .pwa-update-notification p {
                margin: 0 0 15px 0;
                font-size: 0.9rem;
                line-height: 1.5;
            }
            
            .pwa-update-notification button {
                background: #c9a96e;
                color: white;
                border: none;
                padding: 10px 20px;
                border-radius: 5px;
                cursor: pointer;
                font-weight: 600;
                margin-right: 10px;
            }
            
            @media (max-width: 768px) {
                .pwa-install-button {
                    bottom: 70px;
                    right: 15px;
                    padding: 12px 20px;
                    font-size: 12px;
                }
                
                .pwa-update-notification {
                    top: 10px;
                    right: 10px;
                    left: 10px;
                    max-width: none;
                }
            }
        `;
        document.head.appendChild(style);

        return button;
    }

    // Prompt user to install
    async promptInstall() {
        if (!this.deferredPrompt) {
            console.log('[PWA] Install prompt not available');
            return;
        }

        // Show the install prompt
        this.deferredPrompt.prompt();

        // Wait for the user's response
        const choiceResult = await this.deferredPrompt.userChoice;

        if (choiceResult.outcome === 'accepted') {
            console.log('[PWA] User accepted the install prompt');

            // Hide install button
            const installButton = document.getElementById('pwa-install-btn');
            if (installButton) {
                installButton.style.display = 'none';
            }
        } else {
            console.log('[PWA] User dismissed the install prompt');
        }

        // Clear the deferred prompt
        this.deferredPrompt = null;
    }

    // Setup app installed handler
    setupAppInstalledHandler() {
        window.addEventListener('appinstalled', () => {
            console.log('[PWA] App was installed successfully');
            this.isInstalled = true;

            // Hide install button
            const installButton = document.getElementById('pwa-install-btn');
            if (installButton) {
                installButton.style.display = 'none';
            }

            // Show success message
            this.showInstallSuccessMessage();

            // Track installation (analytics)
            this.trackInstallation();
        });
    }

    // Show installation success message
    showInstallSuccessMessage() {
        const message = document.createElement('div');
        message.className = 'pwa-install-success';
        message.innerHTML = `
            <div style="
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%);
                background: white;
                padding: 30px;
                border-radius: 15px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                text-align: center;
                z-index: 10001;
                max-width: 400px;
            ">
                <div style="font-size: 4rem; margin-bottom: 20px;">🎉</div>
                <h3 style="font-family: 'Cormorant Garamond', serif; color: #c9a96e; margin-bottom: 10px;">
                    Successfully Installed!
                </h3>
                <p style="color: #666; margin-bottom: 20px;">
                    KATYURA ELITE is now installed on your device. You can access it anytime from your home screen.
                </p>
                <button onclick="this.parentElement.parentElement.remove()" style="
                    background: #c9a96e;
                    color: white;
                    border: none;
                    padding: 12px 30px;
                    border-radius: 25px;
                    cursor: pointer;
                    font-weight: 600;
                ">
                    Got it!
                </button>
            </div>
        `;

        document.body.appendChild(message);

        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (message.parentElement) {
                message.remove();
            }
        }, 5000);
    }

    // Show update notification
    showUpdateNotification() {
        const notification = document.createElement('div');
        notification.className = 'pwa-update-notification';
        notification.innerHTML = `
            <h4>🔄 Update Available</h4>
            <p>A new version of KATYURA ELITE is available. Refresh to update.</p>
            <button onclick="window.location.reload()">Update Now</button>
            <button onclick="this.parentElement.remove()" style="background: #ccc; color: #333;">Later</button>
        `;

        document.body.appendChild(notification);
    }

    // Monitor online/offline status
    monitorConnectionStatus() {
        window.addEventListener('online', () => {
            console.log('[PWA] Back online');
            this.showConnectionStatus('online');
        });

        window.addEventListener('offline', () => {
            console.log('[PWA] Gone offline');
            this.showConnectionStatus('offline');
        });
    }

    // Show connection status
    showConnectionStatus(status) {
        const existingToast = document.querySelector('.connection-toast');
        if (existingToast) {
            existingToast.remove();
        }

        const toast = document.createElement('div');
        toast.className = 'connection-toast';
        toast.innerHTML = `
            <div style="
                position: fixed;
                bottom: 20px;
                left: 50%;
                transform: translateX(-50%);
                background: ${status === 'online' ? '#4CAF50' : '#ff4444'};
                color: white;
                padding: 15px 30px;
                border-radius: 50px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
                z-index: 10000;
                font-family: 'Montserrat', sans-serif;
                font-size: 14px;
                font-weight: 600;
                animation: slideInUp 0.5s ease;
            ">
                ${status === 'online' ? '✓ Back Online' : '✗ No Connection'}
            </div>
        `;

        document.body.appendChild(toast);

        // Auto-remove after 3 seconds
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }

    // Track installation (for analytics)
    trackInstallation() {
        // Add your analytics tracking here
        console.log('[PWA] Installation tracked');

        // Example: Google Analytics
        if (typeof gtag !== 'undefined') {
            gtag('event', 'pwa_installed', {
                event_category: 'engagement',
                event_label: 'PWA Installation'
            });
        }
    }

    // Log PWA capabilities
    logPWACapabilities() {
        console.log('[PWA] Capabilities:', {
            serviceWorker: 'serviceWorker' in navigator,
            notifications: 'Notification' in window,
            pushManager: 'PushManager' in window,
            backgroundSync: 'sync' in ServiceWorkerRegistration.prototype,
            periodicBackgroundSync: 'periodicSync' in ServiceWorkerRegistration.prototype
        });
    }
}

// Initialize PWA when DOM is loaded
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        new PWAInstaller();
    });
} else {
    new PWAInstaller();
}

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = PWAInstaller;
}
