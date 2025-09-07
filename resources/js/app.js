import './bootstrap';
import Alpine from 'alpinejs';
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Alpine = Alpine;

// -------------------------------
// Laravel Echo Configuration
// -------------------------------
window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true,
    encrypted: true,
    // optionally: authEndpoint: '/broadcasting/auth' if private channels
});

// Start Alpine.js
Alpine.start();

// -------------------------------
// Real-time Notification Listener
// -------------------------------
if (window.Echo && window.Laravel && Laravel.userId) {
    window.Echo.private(`App.Models.User.${Laravel.userId}`)
        .notification((notification) => {
            console.log('New notification:', notification);

            // You can also trigger an Alpine event or update a badge here
            document.dispatchEvent(new CustomEvent('new-notification', {
                detail: notification
            }));
        });
}
