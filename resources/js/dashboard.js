// Auto-refresh dashboard data every 2 minutes
(function() {
    const metrics = window.SyMarketMetrics || {};
    let refreshInterval = null;
    const REFRESH_INTERVAL = 120000; // 2 minutes in milliseconds
    let isLoading = false;
    let chartsInitialized = false;

    function setLoadingState(loading) {
        isLoading = loading;
        // Try multiple selectors to find the refresh button
        const refreshBtn = document.querySelector('button[onclick*="refreshDashboard"]')
            || document.querySelector('button:has(svg[stroke*="currentColor"])')
            || document.querySelector('button.bg-blue-600');

        if (refreshBtn) {
            refreshBtn.disabled = loading;
            const btnContent = refreshBtn.innerHTML || '';
            if (loading) {
                // Store original content if not already stored
                if (!refreshBtn.dataset.originalHtml) {
                    refreshBtn.dataset.originalHtml = btnContent;
                }
                refreshBtn.innerHTML = `
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Loading...</span>
                `;
            } else {
                // Restore original content if available
                if (refreshBtn.dataset.originalHtml) {
                    refreshBtn.innerHTML = refreshBtn.dataset.originalHtml;
                } else {
                    refreshBtn.innerHTML = `
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                        <span>Refresh</span>
                    `;
                }
            }
        }

        // Show loading overlay on containers
        const containers = ['currencies', 'stocks', 'cryptos', 'news'];
        containers.forEach(type => {
            const container = document.getElementById(`${type}-container`);
            if (container) {
                if (loading) {
                    container.classList.add('opacity-40');
                    container.setAttribute('aria-busy', 'true');
                } else {
                    container.classList.remove('opacity-40');
                    container.removeAttribute('aria-busy');
                }
            }
        });

        const skeleton = document.getElementById('dashboard-skeleton');
        const content = document.getElementById('dashboard-content');
        if (skeleton && content) {
            if (loading) {
                skeleton.classList.remove('hidden');
                content.classList.add('opacity-20', 'pointer-events-none');
            } else {
                skeleton.classList.add('hidden');
                content.classList.remove('opacity-20', 'pointer-events-none');
            }
        }
    }

    function updatePrices() {
        if (isLoading) return;

        setLoadingState(true);

        fetch('/api/v1/dashboard-data')
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(result => {
                // Handle both old and new API response formats
                const data = result.data || result;

                updateSection('currencies', data.currencies || []);
                updateSection('stocks', data.stocks || []);
                updateSection('cryptos', data.cryptos || []);
                updateNews(data.news || []);

                // Show last update time
                const now = new Date();
                const timeString = now.toLocaleTimeString();
                const lastUpdateEl = document.getElementById('last-update');
                if (lastUpdateEl) {
                    lastUpdateEl.textContent = `Last updated: ${timeString}`;
                    lastUpdateEl.classList.remove('text-red-600');
                    lastUpdateEl.classList.add('text-gray-500');
                }
            })
            .catch(error => {
                console.error('Error updating prices:', error);
                const lastUpdateEl = document.getElementById('last-update');
                if (lastUpdateEl) {
                    lastUpdateEl.textContent = 'Error loading data';
                    lastUpdateEl.classList.remove('text-gray-500');
                    lastUpdateEl.classList.add('text-red-600');
                }
            })
            .finally(() => {
                setLoadingState(false);
            });
    }

    function updateSection(type, items) {
        const container = document.getElementById(`${type}-container`);
        if (!container || !items || items.length === 0) return;

        // If items array doesn't match existing cards, recreate the section
        if (items.length !== container.children.length) {
            // This handles dynamic updates where card count might change
            // For now, we'll just update existing cards
        }

        items.forEach((item, index) => {
            const card = container.children[index];
            if (!card) return;

            // Update price (currencies use 'rate', others use 'price')
            const priceEl = card.querySelector(`.${type}-price`);
            if (priceEl) {
                const oldPrice = parseFloat(priceEl.textContent.replace(/[^0-9.]/g, ''));
                const newPrice = type === 'currencies' ? (item.rate || 0) : (item.price || 0);

                priceEl.textContent = formatPrice(newPrice, type);

                // Animate price change
                if (oldPrice && oldPrice !== newPrice) {
                    priceEl.classList.add('price-changed');
                    setTimeout(() => priceEl.classList.remove('price-changed'), 1000);
                }
            }

            // Update change percent
            const changeEl = card.querySelector(`.${type}-change`);
            if (changeEl) {
                const changePercent = item.change_percent || 0;
                changeEl.textContent = `${changePercent >= 0 ? '+' : ''}${changePercent.toFixed(2)}%`;
                changeEl.className = `text-lg font-semibold ${type}-change ${changePercent >= 0 ? 'text-green-600' : 'text-red-600'}`;

                // Update arrow icon
                const arrow = card.querySelector(`.${type}-arrow`);
                if (arrow) {
                    const arrowColor = changePercent >= 0 ? 'text-green-600' : 'text-red-600';
                    arrow.innerHTML = changePercent >= 0
                        ? `<svg class="w-5 h-5 ${arrowColor}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>`
                        : `<svg class="w-5 h-5 ${arrowColor}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>`;
                }
            }
        });
    }

    function updateNews(news) {
        const container = document.getElementById('news-container');
        if (!container) return;

        if (!news.length) {
            container.innerHTML = `
                <div class="rounded-2xl border border-dashed border-[var(--card-border)] p-10 text-center text-sm text-[var(--text-secondary)]">
                    No news stories yet. Check back soon.
                </div>
            `;
            return;
        }

        container.innerHTML = news.map(item => `
            <article class="card card-hover flex flex-col overflow-hidden">
                ${item.image_url ? `
                    <div class="h-36 w-full overflow-hidden">
                        <img src="${escapeHtml(item.image_url)}" alt="${escapeHtml(item.title)}"
                            class="h-full w-full object-cover transition duration-500 hover:scale-105" />
                    </div>` : ''
                }
                <div class="flex flex-1 flex-col p-5">
                    <div class="flex items-center gap-2 text-xs text-[var(--text-secondary)]">
                        <span class="badge bg-primary-500/10 text-primary-500">${escapeHtml(item.source || 'Unknown')}</span>
                        <span>${formatDate(item.published_at)}</span>
                    </div>
                    <h4 class="mt-3 text-lg font-semibold text-[var(--text-primary)] line-clamp-2">
                        ${escapeHtml(item.title)}
                    </h4>
                    ${item.content ? `<p class="mt-2 text-sm text-[var(--text-secondary)] line-clamp-3">${escapeHtml(item.content.substring(0, 160))}...</p>` : ''}
                    <div class="mt-auto flex items-center justify-between pt-4">
                        <a href="/dashboard/news/${item.id ?? ''}" class="text-sm font-semibold text-primary-500 hover:text-primary-600">Read more</a>
                        <button type="button"
                            class="inline-flex items-center gap-2 rounded-xl border border-primary-200 px-3 py-1 text-xs font-semibold text-primary-500 hover:bg-primary-500/10">
                            ⭐ Favorite
                        </button>
                    </div>
                </div>
            </article>
        `).join('');
    }

    function formatPrice(value, type) {
        const numValue = Number(value) || 0;
        if (type === 'currencies') {
            return numValue.toLocaleString('en-US', { minimumFractionDigits: 4, maximumFractionDigits: 4 });
        }
        return `$${numValue.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    }

    function formatDate(dateString) {
        if (!dateString) return 'Just now';
        try {
            const date = new Date(dateString);
            const now = new Date();
            const diffMs = now - date;
            const diffMins = Math.floor(diffMs / 60000);

            if (diffMins < 1) return 'Just now';
            if (diffMins < 60) return `${diffMins} minute${diffMins > 1 ? 's' : ''} ago`;
            const diffHours = Math.floor(diffMins / 60);
            if (diffHours < 24) return `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
            const diffDays = Math.floor(diffHours / 24);
            return `${diffDays} day${diffDays > 1 ? 's' : ''} ago`;
        } catch (e) {
            return 'Just now';
        }
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text || '';
        return div.innerHTML;
    }

    // Start auto-refresh
    function startAutoRefresh() {
        if (refreshInterval) {
            clearInterval(refreshInterval);
        }
        refreshInterval = setInterval(updatePrices, REFRESH_INTERVAL);
        // Initial load after 1 second
        setTimeout(updatePrices, 1000);
    }

    // Stop auto-refresh
    function stopAutoRefresh() {
        if (refreshInterval) {
            clearInterval(refreshInterval);
            refreshInterval = null;
        }
    }

    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', startAutoRefresh);
    } else {
        startAutoRefresh();
    }

    // Expose for manual refresh button
    window.refreshDashboard = updatePrices;
    window.stopAutoRefresh = stopAutoRefresh;
    window.startAutoRefresh = startAutoRefresh;

    // Navigation helper for detail pages
    window.navigateToSection = function(section) {
        const routes = {
            'currencies': '/dashboard/currencies',
            'stocks': '/dashboard/stocks',
            'cryptos': '/dashboard/cryptos',
            'news': '/dashboard/news',
        };

        if (routes[section]) {
            window.location.href = routes[section];
        }
    };

    // Partial reload for detail pages (if on detail page)
    if (window.location.pathname.includes('/dashboard/') && !window.location.pathname.includes('/analytics')) {
        // Stop auto-refresh on detail pages as they have their own refresh logic
        stopAutoRefresh();
    }

    // Initialize Echo if available (check after a delay to ensure scripts are loaded)
    setTimeout(function() {
        if (typeof window.Echo !== 'undefined' && window.Echo) {
            // Real-time updates via WebSocket
            window.Echo.channel('price-updates')
                .listen('.price.updated', (e) => {
                    console.log('Price updated:', e);
                    const { type, data } = e;

                    // Update the specific section
                    if (type === 'currency') {
                        updateCurrencyCard(data);
                    } else if (type === 'stock') {
                        updateStockCard(data);
                    } else if (type === 'crypto') {
                        updateCryptoCard(data);
                    }
                });
        } else {
            console.log('Echo not available. WebSocket updates disabled. Configure Pusher to enable.');
        }
    }, 1000);

    function updateCurrencyCard(data) {
        const container = document.getElementById('currencies-container');
        if (!container) return;

        const card = Array.from(container.children).find(c => {
            const symbol = c.querySelector('.text-3xl.font-bold')?.textContent.trim();
            return symbol === data.symbol;
        });

        if (card) {
            const priceEl = card.querySelector('.currencies-price');
            if (priceEl) {
                priceEl.textContent = `$${parseFloat(data.rate).toFixed(2)}`;
                priceEl.classList.add('price-changed');
                setTimeout(() => priceEl.classList.remove('price-changed'), 1000);
            }
        }
    }

    function updateStockCard(data) {
        const container = document.getElementById('stocks-container');
        if (!container) return;

        const card = Array.from(container.children).find(c => {
            const symbol = c.querySelector('.text-3xl.font-bold')?.textContent.trim();
            return symbol === data.symbol;
        });

        if (card) {
            const priceEl = card.querySelector('.stocks-price');
            if (priceEl) {
                priceEl.textContent = `$${parseFloat(data.price).toFixed(2)}`;
                priceEl.classList.add('price-changed');
                setTimeout(() => priceEl.classList.remove('price-changed'), 1000);
            }
        }
    }

    function updateCryptoCard(data) {
        const container = document.getElementById('cryptos-container');
        if (!container) return;

        const card = Array.from(container.children).find(c => {
            const symbol = c.querySelector('.text-3xl.font-bold')?.textContent.trim();
            return symbol === data.symbol;
        });

        if (card) {
            const priceEl = card.querySelector('.cryptos-price');
            if (priceEl) {
                priceEl.textContent = `$${parseFloat(data.price).toFixed(2)}`;
                priceEl.classList.add('price-changed');
                setTimeout(() => priceEl.classList.remove('price-changed'), 1000);
            }
        }
    }

    // Dashboard customization
    window.openCustomizeModal = function() {
        const modal = document.getElementById('customizeModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    };

    window.closeCustomizeModal = function() {
        const modal = document.getElementById('customizeModal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    };

    window.savePreferences = async function(event) {
        event.preventDefault();

        const form = event.target;
        const formData = new FormData(form);
        const cards = formData.getAll('dashboard_cards[]');

        const preferences = {
            currencies: cards.includes('currencies'),
            stocks: cards.includes('stocks'),
            cryptos: cards.includes('cryptos'),
            news: cards.includes('news'),
        };

        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            if (!csrfToken) {
                throw new Error('CSRF token not found');
            }

            const response = await fetch('/preferences', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ dashboard_cards: preferences })
            });

            const data = await response.json();

            if (response.ok && data.success) {
                window.closeCustomizeModal();
                window.SyMarketUI?.createToast('Preferences saved. Reloading dashboard…', { variant: 'success' });
                setTimeout(() => window.location.reload(), 900);
            } else {
                window.SyMarketUI?.createToast(data.message || 'Failed to save preferences', { variant: 'error' });
            }
        } catch (error) {
            console.error('Error saving preferences:', error);
            window.SyMarketUI?.createToast('Error saving preferences. Please try again.', { variant: 'error' });
        }

        return false;
    };

    function initCharts() {
        if (chartsInitialized) return;
        if (typeof window.Chart === 'undefined') {
            setTimeout(initCharts, 400);
            return;
        }

        const breadthCtx = document.getElementById('breadth-chart');
        const allocationCtx = document.getElementById('allocation-chart');
        if (!breadthCtx || !allocationCtx) {
            return;
        }

        const gainers = metrics.topGainersCount ?? 0;
        const losers = metrics.topLosersCount ?? 0;

        new window.Chart(breadthCtx, {
            type: 'doughnut',
            data: {
                labels: ['Advancers', 'Decliners'],
                datasets: [
                    {
                        data: [gainers, losers],
                        backgroundColor: ['#00b777', '#f97373'],
                        borderWidth: 0,
                    },
                ],
            },
            options: {
                responsive: true,
                cutout: '60%',
                plugins: {
                    legend: {
                        display: false,
                    },
                },
            },
        });

        const allocation = metrics.allocation || { stocks: 0, cryptos: 0, currencies: 0 };

        new window.Chart(allocationCtx, {
            type: 'bar',
            data: {
                labels: ['Stocks', 'Cryptos', 'Currencies'],
                datasets: [
                    {
                        label: 'Tracked assets',
                        data: [allocation.stocks ?? 0, allocation.cryptos ?? 0, allocation.currencies ?? 0],
                        backgroundColor: ['#0b83f0', '#f4a259', '#00b777'],
                        borderRadius: 14,
                        maxBarThickness: 36,
                    },
                ],
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false,
                    },
                },
                scales: {
                    x: {
                        grid: {
                            display: false,
                        },
                    },
                    y: {
                        grid: {
                            color: 'rgba(148,163,184,0.15)',
                        },
                        ticks: {
                            precision: 0,
                        },
                    },
                },
            },
        });

        chartsInitialized = true;
    }

    initCharts();
})();
