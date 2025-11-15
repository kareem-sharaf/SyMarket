/**
 * Initialize Laravel Echo for real-time updates
 * تهيئة Laravel Echo للتحديثات الفورية
 */
if (typeof Echo !== 'undefined' && typeof Pusher !== 'undefined') {
    window.Echo = new Echo({
        broadcaster: 'pusher',
        key: import.meta.env.VITE_PUSHER_APP_KEY || process.env.MIX_PUSHER_APP_KEY || '',
        cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER || process.env.MIX_PUSHER_APP_CLUSTER || 'mt1',
        forceTLS: true,
        encrypted: true
    });
}

