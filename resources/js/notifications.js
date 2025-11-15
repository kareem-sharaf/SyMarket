/**
 * Real-time Notifications System
 * نظام الإشعارات الفورية
 */

(function() {
    let notificationCount = 0;

    /**
     * Initialize notification system
     * تهيئة نظام الإشعارات
     */
    function initNotifications() {
        // Wait for Echo to be available
        // انتظار Echo ليصبح متاحاً
        if (typeof window.Echo === 'undefined') {
            setTimeout(initNotifications, 1000);
            return;
        }

        const userId = getUserId();
        if (!userId) {
            return;
        }

        // Listen for notifications on user's private channel
        // الاستماع للإشعارات على القناة الخاصة بالمستخدم
        window.Echo.private('user.' + userId)
            .listen('.notification.sent', (e) => {
                console.log('Notification received:', e);
                showToast(e.message, e.type || 'info', e.data);
                updateNotificationBadge();
            });
    }

    /**
     * Get current user ID from page
     * الحصول على معرف المستخدم الحالي من الصفحة
     */
    function getUserId() {
        // Try to get from meta tag or global variable
        // محاولة الحصول من meta tag أو متغير عام
        const metaUserId = document.querySelector('meta[name="user-id"]');
        if (metaUserId) {
            return parseInt(metaUserId.getAttribute('content'));
        }

        // Try from Laravel global
        // محاولة من Laravel global
        if (typeof window.Laravel !== 'undefined' && window.Laravel.userId) {
            return window.Laravel.userId;
        }

        return null;
    }

    /**
     * Show toast notification
     * عرض إشعار Toast
     */
    function showToast(message, type = 'info', data = {}) {
        notificationCount++;
        updateNotificationBadge();

        const variants = {
            alert: 'error',
            success: 'success',
            warning: 'warning',
            info: 'info',
        };

        window.SyMarketUI?.createToast(message, {
            variant: variants[type] || 'info',
        });

        appendNotificationToPanel(message, type, data);
        playNotificationSound();
    }

    /**
     * Get icon for notification type
     * الحصول على أيقونة لنوع الإشعار
     */
    function appendNotificationToPanel(message, type, data) {
        const list = document.getElementById('notifications-list');
        if (!list) {
            return;
        }

        const badgeColor = {
            alert: 'bg-danger-500/10 text-danger-500',
            success: 'bg-success-500/10 text-success-500',
            warning: 'bg-warning-500/10 text-warning-500',
            info: 'bg-primary-500/10 text-primary-500',
        }[type] || 'bg-primary-500/10 text-primary-500';

        if (list.dataset.empty === 'true') {
            list.innerHTML = '';
        }

        const item = document.createElement('div');
        item.className = 'rounded-2xl border border-[var(--card-border)] bg-[var(--card-bg)] px-4 py-3 shadow-sm';
        item.innerHTML = `
            <div class="flex items-start justify-between gap-3">
                <div class="flex-1">
                    <p class="text-sm font-semibold text-[var(--text-primary)]">${message}</p>
                    ${data.symbol ? `<p class="mt-1 text-xs text-[var(--text-secondary)]">${data.symbol} · $${Number(data.current_price || 0).toFixed(2)}</p>` : ''}
                </div>
                <span class="badge ${badgeColor} capitalize">
                    ${type}
                </span>
            </div>
        `;

        list.prepend(item);
        list.dataset.empty = 'false';
    }

    /**
     * Update notification badge count
     * تحديث عدد شارة الإشعارات
     */
    function updateNotificationBadge() {
        const badge = document.getElementById('notification-badge');
        if (badge) {
            if (notificationCount > 0) {
                badge.textContent = notificationCount > 99 ? '99+' : notificationCount;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        }

        const list = document.getElementById('notifications-list');
        if (list && !list.children.length) {
            list.dataset.empty = 'true';
            list.innerHTML = `
                <div
                    class="rounded-xl border border-dashed border-[var(--card-border)] px-4 py-6 text-center text-sm text-[var(--text-secondary)]">
                    No alerts yet — stay tuned!
                </div>
            `;
        }
    }

    function resetNotificationsPanel() {
        const list = document.getElementById('notifications-list');
        if (!list) return;
        list.innerHTML = `
            <div
                class="rounded-xl border border-dashed border-[var(--card-border)] px-4 py-6 text-center text-sm text-[var(--text-secondary)]">
                No alerts yet — stay tuned!
            </div>
        `;
        list.dataset.empty = 'true';
    }

    const markAllButton = document.querySelector('#notifications-panel button');
    if (markAllButton) {
        markAllButton.addEventListener('click', () => {
            window.markNotificationsAsRead?.();
            notificationCount = 0;
            updateNotificationBadge();
            resetNotificationsPanel();
        });
    }

    /**
     * Play notification sound
     * تشغيل صوت الإشعار
     */
    function playNotificationSound() {
        // Optional: Create audio element and play sound
        // اختياري: إنشاء عنصر صوتي وتشغيل الصوت
        try {
            const audio = new Audio('/sounds/notification.mp3');
            audio.volume = 0.3;
            audio.play().catch(() => {
                // Ignore audio errors
                // تجاهل أخطاء الصوت
            });
        } catch (e) {
            // Audio not available
            // الصوت غير متاح
        }
    }

    /**
     * Mark notifications as read
     * تحديد الإشعارات كمقروءة
     */
    window.markNotificationsAsRead = async function() {
        try {
            const response = await fetch('/api/v1/notifications/read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',
                },
            });

            if (response.ok) {
                notificationCount = 0;
                updateNotificationBadge();
            }
        } catch (error) {
            console.error('Error marking notifications as read:', error);
        }
    };

    // Initialize when DOM is ready
    // التهيئة عندما يكون DOM جاهزاً
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initNotifications);
    } else {
        initNotifications();
    }
})();

