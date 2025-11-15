(function () {
    const dashboard = document.getElementById('stocks-dashboard');
    if (!dashboard) {
        return;
    }

    const config = (window.SyMarket && window.SyMarket.stocks) || {};

    const elements = {
        searchInput: document.getElementById('stock-search'),
        sortBy: document.getElementById('stock-sort-by'),
        sortDir: document.getElementById('stock-sort-dir'),
        refreshBtn: document.getElementById('stock-refresh-btn'),
        statsTotal: document.getElementById('total-stocks-count'),
        statsPositive: document.getElementById('positive-stocks-count'),
        statsNegative: document.getElementById('negative-stocks-count'),
        cardsContainer: document.getElementById('stock-cards-container'),
        table: document.getElementById('stocks-table'),
        tableBody: document.querySelector('#stocks-table tbody'),
        tableFooterVisible: document.getElementById('stocks-visible-count'),
        tableFooterTotal: document.getElementById('stocks-total-count'),
        errorBanner: document.getElementById('stocks-error-banner'),
        errorMessage: document.getElementById('stocks-error-message'),
        lastRefresh: document.getElementById('stocks-last-refresh'),
        detailPanel: document.getElementById('stock-detail-panel'),
        chartWrapper: document.getElementById('stock-chart-wrapper'),
        chartMode: document.getElementById('stock-chart-mode'),
        chartInterval: document.getElementById('stock-chart-interval'),
        chartRefresh: document.getElementById('stock-chart-refresh'),
        chartCanvas: document.getElementById('stock-price-chart'),
        chartLoading: document.getElementById('stock-chart-loading'),
        chartHelper: document.getElementById('stock-chart-helper'),
        portfolioBody: document.getElementById('stock-portfolio-body'),
        portfolioTotal: document.getElementById('portfolio-total-value'),
    };

    const state = {
        search: elements.searchInput ? elements.searchInput.value.trim() : '',
        sortBy: elements.sortBy ? elements.sortBy.value : 'symbol',
        sortDir: elements.sortDir ? elements.sortDir.value : 'asc',
        selectedSymbol: config.initialSymbol || '',
        loading: false,
        refreshTimer: null,
        chartInstance: null,
        chartMode: elements.chartMode ? elements.chartMode.value : 'intraday',
        chartInterval: elements.chartInterval ? elements.chartInterval.value : '5min',
        stocks: [],
        totals: {
            total: 0,
            positive: 0,
            negative: 0,
        },
    };

    const format = {
        number(value, options = {}) {
            if (value === null || value === undefined || Number.isNaN(Number(value))) {
                return '—';
            }
            return Number(value).toLocaleString('en-US', options);
        },
        currency(value, options = {}) {
            if (value === null || value === undefined || Number.isNaN(Number(value))) {
                return '—';
            }
            return Number(value).toLocaleString('en-US', {
                style: 'currency',
                currency: 'USD',
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
                ...options,
            });
        },
        percent(value, options = {}) {
            if (value === null || value === undefined || Number.isNaN(Number(value))) {
                return '—';
            }
            const sign = Number(value) > 0 ? '+' : '';
            return `${sign}${Number(value).toFixed(options.decimals ?? 2)}%`;
        },
    };

    const api = {
        build(urlTemplate, symbol, params = {}) {
            let url = urlTemplate;
            if (symbol) {
                url = url.replace('__SYMBOL__', encodeURIComponent(symbol));
            }

            const query = new URLSearchParams(params);
            if (query.toString()) {
                url += (url.includes('?') ? '&' : '?') + query.toString();
            }

            return url;
        },
        async get(url, options = {}) {
            const response = await fetch(url, {
                headers: {
                    Accept: 'application/json',
                },
                ...options,
            });

            if (!response.ok) {
                const errorPayload = await response.json().catch(() => ({}));
                const error = new Error(errorPayload.error || response.statusText || 'Request failed');
                error.status = response.status;
                throw error;
            }

            return response.json();
        },
        stocksIndex(params = {}) {
            return this.get(
                api.build(config.api.index, null, {
                    search: state.search,
                    sort_by: state.sortBy,
                    sort_dir: state.sortDir,
                    ...params,
                })
            );
        },
        stockDetail(symbol) {
            return this.get(api.build(config.api.show, symbol));
        },
        stockIntraday(symbol, interval) {
            return this.get(api.build(config.api.intraday, symbol, { interval }));
        },
        stockDaily(symbol) {
            return this.get(api.build(config.api.daily, symbol));
        },
        portfolio() {
            return this.get(config.api.portfolio);
        },
    };

    function setLoading(isLoading) {
        state.loading = isLoading;

        if (elements.refreshBtn) {
            elements.refreshBtn.disabled = isLoading;
            if (isLoading) {
                elements.refreshBtn.dataset.originalText = elements.refreshBtn.innerHTML;
                elements.refreshBtn.innerHTML =
                    '<svg class="w-4 h-4 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">' +
                    '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>' +
                    '</svg>' +
                    '<span> Loading…</span>';
            } else if (elements.refreshBtn.dataset.originalText) {
                elements.refreshBtn.innerHTML = elements.refreshBtn.dataset.originalText;
            }
        }
    }

    function showError(message) {
        if (!elements.errorBanner || !elements.errorMessage) {
            return;
        }
        elements.errorMessage.textContent = message;
        elements.errorBanner.classList.remove('hidden');
    }

    function hideError() {
        if (!elements.errorBanner) {
            return;
        }
        elements.errorBanner.classList.add('hidden');
    }

    function updateLastRefresh() {
        if (!elements.lastRefresh) {
            return;
        }
        const now = new Date();
        elements.lastRefresh.textContent = `Last updated: ${now.toLocaleTimeString()}`;
    }

    function calculateTotals(list) {
        const totals = {
            total: list.length,
            positive: 0,
            negative: 0,
        };

        list.forEach((item) => {
            if (item.change_percent === null || item.change_percent === undefined) {
                return;
            }
            if (item.change_percent > 0) {
                totals.positive += 1;
            } else if (item.change_percent < 0) {
                totals.negative += 1;
            }
        });

        return totals;
    }

    function renderStats(totals) {
        if (elements.statsTotal) {
            elements.statsTotal.textContent = totals.total;
        }
        if (elements.statsPositive) {
            elements.statsPositive.textContent = totals.positive;
        }
        if (elements.statsNegative) {
            elements.statsNegative.textContent = totals.negative;
        }
    }

    function renderTopMovers(list) {
        if (!elements.cardsContainer) {
            return;
        }

        const sorted = [...list].filter((item) => item.change_percent !== null && item.change_percent !== undefined);

        const gainers = sorted
            .filter((item) => item.change_percent >= 0)
            .sort((a, b) => Number(b.change_percent) - Number(a.change_percent))
            .slice(0, 3);

        const losers = sorted
            .filter((item) => item.change_percent < 0)
            .sort((a, b) => Number(a.change_percent) - Number(b.change_percent))
            .slice(0, 3);

        const movers = [...gainers, ...losers];

        if (!movers.length) {
            elements.cardsContainer.innerHTML = `
                <div class="col-span-full bg-white rounded-lg border border-dashed border-gray-200 p-10 text-center text-gray-500">
                    No movers yet. Fetch the latest quotes to populate this section.
                </div>
            `;
            return;
        }

        elements.cardsContainer.innerHTML = movers
            .map((stock) => {
                const changePercent = Number(stock.change_percent || 0);
                const isPositive = changePercent >= 0;

                return `
                    <div class="bg-white rounded-lg shadow border border-gray-100 p-5 transition hover:shadow-lg cursor-pointer stock-card"
                        data-symbol="${stock.symbol}">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-xs uppercase tracking-wide text-gray-400">Ticker</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">${stock.symbol}</p>
                                <p class="text-sm text-gray-500 mt-1">${stock.name || '—'}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-lg font-semibold text-gray-900">${format.currency(stock.price)}</p>
                                <div class="flex items-center justify-end gap-1 mt-1">
                                    <span class="${isPositive ? 'text-green-500' : 'text-red-500'}">
                                        ${
                                            isPositive
                                                ? '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>'
                                                : '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>'
                                        }
                                    </span>
                                    <span class="text-sm font-semibold ${
                                        isPositive ? 'text-green-600' : 'text-red-600'
                                    }">${format.percent(changePercent)}</span>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-3 text-xs text-gray-500">
                            <div>
                                <p class="font-medium text-gray-400 uppercase">Volume</p>
                                <p class="text-sm text-gray-900">${
                                    stock.volume ? format.number(stock.volume) : '—'
                                }</p>
                            </div>
                            <div>
                                <p class="font-medium text-gray-400 uppercase">Market Cap</p>
                                <p class="text-sm text-gray-900">${
                                    stock.market_cap ? format.currency(stock.market_cap / 1_000_000_000, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + 'B' : '—'
                                }</p>
                            </div>
                        </div>
                    </div>
                `;
            })
            .join('');

        Array.from(elements.cardsContainer.querySelectorAll('.stock-card')).forEach((card) => {
            card.addEventListener('click', () => {
                const symbol = card.getAttribute('data-symbol');
                if (symbol) {
                    selectStock(symbol);
                }
            });
        });
    }

    function renderStocksTable(list) {
        if (!elements.tableBody) {
            return;
        }

        if (!list.length) {
            elements.tableBody.innerHTML = `
                <tr>
                    <td colspan="8" class="px-5 py-10 text-center text-gray-500">
                        No stock data available. Refresh to load the latest quotes.
                    </td>
                </tr>
            `;
            return;
        }

        elements.tableBody.innerHTML = list
            .map((stock) => {
                const changePercent = stock.change_percent ?? null;
                const change = stock.change ?? null;
                const isPositive = changePercent !== null && changePercent > 0;
                const isNegative = changePercent !== null && changePercent < 0;
                const selected =
                    state.selectedSymbol &&
                    stock.symbol &&
                    state.selectedSymbol.toUpperCase() === String(stock.symbol).toUpperCase();

                const changeClass = isPositive ? 'text-green-600' : isNegative ? 'text-red-600' : 'text-gray-500';
                const icon =
                    changePercent === null
                        ? ''
                        : isPositive
                        ? '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" /></svg>'
                        : isNegative
                        ? '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>'
                        : '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 12h16" /></svg>';

                return `
                    <tr data-symbol="${stock.symbol || ''}" class="stock-row ${
                    selected ? 'bg-green-50/60' : 'hover:bg-gray-50'
                } cursor-pointer transition-colors">
                        <td class="px-5 py-3 font-semibold text-gray-900 uppercase tracking-wide">${stock.symbol || '—'}</td>
                        <td class="px-5 py-3 text-gray-500">${stock.name || '—'}</td>
                        <td class="px-5 py-3 text-right font-semibold text-gray-900 stocks-price" data-value="${
                            stock.price ?? ''
                        }">${format.currency(stock.price)}</td>
                        <td class="px-5 py-3 text-right ${changeClass}">
                            ${
                                change !== null && change !== undefined
                                    ? `${change > 0 ? '+' : ''}${Number(change).toFixed(2)}`
                                    : '—'
                            }
                        </td>
                        <td class="px-5 py-3 text-right ${changeClass}">
                            ${
                                changePercent !== null && changePercent !== undefined
                                    ? `<span class="inline-flex items-center justify-end gap-1">${icon}${format.percent(
                                          changePercent
                                      )}</span>`
                                    : '—'
                            }
                        </td>
                        <td class="px-5 py-3 text-right">${stock.volume ? format.number(stock.volume) : '—'}</td>
                        <td class="px-5 py-3 text-right">${
                            stock.market_cap
                                ? format.currency(stock.market_cap / 1_000_000_000, {
                                      minimumFractionDigits: 2,
                                      maximumFractionDigits: 2,
                                  }) + 'B'
                                : '—'
                        }</td>
                        <td class="px-5 py-3 text-right text-xs text-gray-400">${
                            stock.updated_at ? new Date(stock.updated_at).toLocaleString() : '—'
                        }</td>
                    </tr>
                `;
            })
            .join('');

        if (elements.tableFooterVisible) {
            elements.tableFooterVisible.textContent = list.length;
        }
        if (elements.tableFooterTotal) {
            elements.tableFooterTotal.textContent = state.totals.total;
        }

        Array.from(elements.tableBody.querySelectorAll('.stock-row')).forEach((row) => {
            row.addEventListener('click', () => {
                const symbol = row.getAttribute('data-symbol');
                if (symbol) {
                    selectStock(symbol);
                }
            });
        });
    }

    function setSelectedRow(symbol) {
        if (!elements.tableBody) {
            return;
        }
        Array.from(elements.tableBody.querySelectorAll('.stock-row')).forEach((row) => {
            const rowSymbol = row.getAttribute('data-symbol');
            if (rowSymbol && rowSymbol.toUpperCase() === symbol.toUpperCase()) {
                row.classList.add('bg-green-50/60');
            } else {
                row.classList.remove('bg-green-50/60');
            }
        });
    }

    function updateDetailPanel(stock) {
        if (!elements.detailPanel) {
            return;
        }

        elements.detailPanel.dataset.symbol = stock.symbol || '';
        const setText = (id, value) => {
            const el = document.getElementById(id);
            if (el) {
                el.textContent = value;
            }
        };

        setText('stock-detail-symbol', stock.symbol || 'Select a stock');
        setText('stock-detail-name', stock.name || 'Click a row in the watchlist to load fundamentals.');
        setText('stock-detail-price', format.currency(stock.price));

        const changeEl = document.getElementById('stock-detail-change');
        if (changeEl) {
            changeEl.textContent =
                stock.change_percent !== null && stock.change_percent !== undefined
                    ? `${stock.change > 0 ? '+' : ''}${Number(stock.change || 0).toFixed(2)} (${format.percent(
                          stock.change_percent
                      )})`
                    : '—';
            changeEl.classList.remove('text-green-600', 'text-red-600');
            if (stock.change_percent !== null && stock.change_percent !== undefined) {
                if (Number(stock.change_percent) >= 0) {
                    changeEl.classList.add('text-green-600');
                } else {
                    changeEl.classList.add('text-red-600');
                }
            } else {
                changeEl.classList.add('text-gray-500');
            }
        }

        const updatedEl = document.getElementById('stock-detail-updated');
        if (updatedEl) {
            updatedEl.textContent = stock.updated_at
                ? `Updated ${new Date(stock.updated_at).toLocaleString()}`
                : 'Awaiting first update';
        }

        setText('stock-detail-open', format.currency(stock.open));
        setText('stock-detail-previous-close', format.currency(stock.previous_close));
        setText(
            'stock-detail-range',
            stock.low !== null && stock.high !== null ? `${format.currency(stock.low)} – ${format.currency(stock.high)}` : '—'
        );
        setText('stock-detail-volume', stock.volume ? format.number(stock.volume) : '—');
        setText(
            'stock-detail-market-cap',
            stock.market_cap
                ? format.currency(stock.market_cap / 1_000_000_000, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + 'B'
                : '—'
        );
        setText('stock-detail-pe', stock.pe_ratio !== null ? Number(stock.pe_ratio).toFixed(2) : '—');
        setText('stock-detail-peg', stock.peg_ratio !== null ? Number(stock.peg_ratio).toFixed(2) : '—');
        setText(
            'stock-detail-dividend',
            stock.dividend_yield !== null ? `${(Number(stock.dividend_yield) * 100).toFixed(2)}%` : '—'
        );
        setText(
            'stock-detail-profit-margin',
            stock.profit_margin !== null ? `${(Number(stock.profit_margin) * 100).toFixed(2)}%` : '—'
        );
        setText('stock-detail-eps', stock.eps !== null ? Number(stock.eps).toFixed(2) : '—');
        setText('stock-detail-beta', stock.beta !== null ? Number(stock.beta).toFixed(2) : '—');
        setText('stock-detail-sector', stock.sector || '—');
        setText('stock-detail-industry', stock.industry || '—');
        setText(
            'stock-detail-target-price',
            stock.analyst_target_price !== null ? format.currency(stock.analyst_target_price) : '—'
        );

        const calendar = document.getElementById('stock-detail-calendar');
        if (calendar) {
            calendar.innerHTML =
                stock.latest_quarter || stock.fiscal_year_end
                    ? `Latest quarter: <span class="font-medium text-gray-700">${stock.latest_quarter || '—'}</span><br>
                       Fiscal year end: <span class="font-medium text-gray-700">${stock.fiscal_year_end || '—'}</span>`
                    : 'Earnings calendar data will appear here once the overview endpoint provides it.';
        }
    }

    function setChartLoading(loading) {
        if (!elements.chartLoading) {
            return;
        }
        elements.chartLoading.classList.toggle('hidden', !loading);
    }

    function ensureChart() {
        if (!elements.chartCanvas) {
            return null;
        }
        if (state.chartInstance) {
            return state.chartInstance;
        }
        if (typeof Chart === 'undefined') {
            console.warn('Chart.js not loaded; skipping chart rendering.');
            return null;
        }
        state.chartInstance = new Chart(elements.chartCanvas.getContext('2d'), {
            type: 'line',
            data: {
                labels: [],
                datasets: [
                    {
                        label: 'Price',
                        data: [],
                        borderColor: '#16a34a',
                        backgroundColor: 'rgba(34, 197, 94, 0.1)',
                        tension: 0.25,
                        pointRadius: 0,
                        fill: true,
                    },
                ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        display: true,
                        ticks: {
                            maxTicksLimit: 8,
                        },
                    },
                    y: {
                        display: true,
                        ticks: {
                            callback: (value) => format.currency(value),
                        },
                    },
                },
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: (context) => `Price: ${format.currency(context.parsed.y)}`,
                        },
                    },
                },
            },
        });

        return state.chartInstance;
    }

    async function loadChart(symbol) {
        if (!symbol || !elements.chartWrapper) {
            return;
        }

        if (elements.chartWrapper) {
            elements.chartWrapper.dataset.symbol = symbol;
        }
        if (elements.chartHelper) {
            elements.chartHelper.textContent = 'Building chart data…';
        }

        const chart = ensureChart();
        if (!chart) {
            return;
        }

        try {
            setChartLoading(true);

            let payload;
            if (state.chartMode === 'daily') {
                payload = await api.stockDaily(symbol);
            } else {
                payload = await api.stockIntraday(symbol, state.chartInterval);
            }

            const points = (payload.data && payload.data.points) || [];
            if (!points.length) {
                throw new Error('No data returned for chart.');
            }

            const labels = points.map((point) => point.timestamp || point.date);
            const values = points.map((point) => Number(point.close ?? point.price ?? point.open));

            chart.data.labels = labels;
            chart.data.datasets[0].data = values;
            chart.update();

            if (elements.chartHelper) {
                const meta = payload.data.meta || {};
                const refreshed = meta.last_refreshed || new Date().toISOString();
                elements.chartHelper.textContent =
                    state.chartMode === 'daily'
                        ? `Showing ${points.length} daily candles. Last refreshed ${new Date(refreshed).toLocaleString()}`
                        : `Showing ${points.length} bars (${state.chartInterval}). Last refreshed ${new Date(
                              refreshed
                          ).toLocaleString()}`;
            }
        } catch (error) {
            console.error('Failed to load chart', error);
            if (elements.chartHelper) {
                elements.chartHelper.textContent = error.message || 'Unable to load chart data right now.';
            }
        } finally {
            setChartLoading(false);
        }
    }

    async function selectStock(symbol, { skipChart = false } = {}) {
        state.selectedSymbol = symbol;
        setSelectedRow(symbol);

        try {
            const response = await api.stockDetail(symbol);
            if (!response.success) {
                throw new Error(response.error || 'Unable to load stock details.');
            }
            updateDetailPanel(response.data);
        } catch (error) {
            console.error('Failed to load stock detail', error);
            showError(error.message || 'Unable to load stock details.');
        }

        if (!skipChart) {
            loadChart(symbol);
        }
    }

    async function refreshPortfolio() {
        if (!elements.portfolioBody) {
            return;
        }
        try {
            const response = await api.portfolio();
            if (!response.success) {
                throw new Error(response.error || 'Unable to load portfolio.');
            }

            const positions = response.data.positions || [];
            if (!positions.length) {
                elements.portfolioBody.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500 text-sm">
                            No positions configured. Update <code>stocks.virtual_portfolio</code> config to populate the demo portfolio.
                        </td>
                    </tr>
                `;
            } else {
                elements.portfolioBody.innerHTML = positions
                    .map((position) => {
                        const changePercent = position.change_percent ?? null;
                        const changeClass =
                            changePercent === null
                                ? 'text-gray-500'
                                : Number(changePercent) >= 0
                                ? 'text-green-600'
                                : 'text-red-600';
                        return `
                            <tr data-symbol="${position.symbol}">
                                <td class="px-4 py-3 text-sm font-semibold text-gray-900">${position.symbol}</td>
                                <td class="px-4 py-3 text-sm text-gray-500">${position.name || '—'}</td>
                                <td class="px-4 py-3 text-sm text-right text-gray-700">${format.number(position.shares, {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2,
                                })}</td>
                                <td class="px-4 py-3 text-sm text-right text-gray-900">${format.currency(position.price)}</td>
                                <td class="px-4 py-3 text-sm text-right font-semibold text-gray-900">${format.currency(
                                    position.value
                                )}</td>
                                <td class="px-4 py-3 text-sm text-right text-gray-500">${format.number(position.weight, {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2,
                                })}%</td>
                                <td class="px-4 py-3 text-sm text-right ${changeClass}">
                                    ${
                                        changePercent !== null
                                            ? format.percent(changePercent)
                                            : '—'
                                    }
                                </td>
                            </tr>
                        `;
                    })
                    .join('');
            }

            if (elements.portfolioTotal) {
                elements.portfolioTotal.textContent = response.data.total_value
                    ? `Total value: ${format.currency(response.data.total_value)}`
                    : 'Total value: —';
            }
        } catch (error) {
            console.error('Failed to refresh portfolio', error);
        }
    }

    async function refreshData({ silent = false } = {}) {
        if (state.loading) {
            return;
        }

        try {
            if (!silent) {
                setLoading(true);
            }
            hideError();

            const response = await api.stocksIndex();
            if (!response.success) {
                throw new Error(response.error || 'Unable to retrieve stocks.');
            }

            const list = Array.isArray(response.data) ? response.data : [];
            state.stocks = list;
            state.totals = calculateTotals(list);

            renderStats(state.totals);
            renderTopMovers(list);
            renderStocksTable(list);
            updateLastRefresh();

            if (!state.selectedSymbol && list.length) {
                const firstSymbol = list[0].symbol;
                if (firstSymbol) {
                    state.selectedSymbol = firstSymbol;
                    await selectStock(firstSymbol, { skipChart: true });
                }
            } else if (state.selectedSymbol) {
                setSelectedRow(state.selectedSymbol);
            }

            await refreshPortfolio();
        } catch (error) {
            console.error('Stocks refresh failed', error);
            showError(error.message || 'Failed to refresh stocks.');
        } finally {
            if (!silent) {
                setLoading(false);
            }
        }
    }

    function startAutoRefresh() {
        const minutes = Math.max(Number(config.refreshIntervalMinutes) || 5, 5);
        const interval = minutes * 60 * 1000;

        if (state.refreshTimer) {
            clearInterval(state.refreshTimer);
        }

        state.refreshTimer = setInterval(() => refreshData({ silent: true }), interval);
    }

    function handleSearchInput(event) {
        state.search = event.target.value.trim();
        debounceRefresh();
    }

    function handleSortChange() {
        state.sortBy = elements.sortBy.value;
        state.sortDir = elements.sortDir.value;
        refreshData();
    }

    function handleRefreshClick() {
        refreshData();
    }

    function handleChartModeChange() {
        state.chartMode = elements.chartMode.value;
        if (state.chartMode === 'daily') {
            elements.chartInterval.disabled = true;
        } else {
            elements.chartInterval.disabled = false;
        }
        if (state.selectedSymbol) {
            loadChart(state.selectedSymbol);
        }
    }

    function handleChartIntervalChange() {
        state.chartInterval = elements.chartInterval.value;
        if (state.selectedSymbol && state.chartMode !== 'daily') {
            loadChart(state.selectedSymbol);
        }
    }

    function handleChartRefresh() {
        if (state.selectedSymbol) {
            loadChart(state.selectedSymbol);
        }
    }

    let searchDebounce;
    function debounceRefresh() {
        if (searchDebounce) {
            clearTimeout(searchDebounce);
        }
        searchDebounce = setTimeout(() => refreshData(), 400);
    }

    function init() {
        if (elements.searchInput) {
            elements.searchInput.addEventListener('input', handleSearchInput);
        }
        if (elements.sortBy) {
            elements.sortBy.addEventListener('change', handleSortChange);
        }
        if (elements.sortDir) {
            elements.sortDir.addEventListener('change', handleSortChange);
        }
        if (elements.refreshBtn) {
            elements.refreshBtn.addEventListener('click', handleRefreshClick);
        }
        if (elements.chartMode) {
            elements.chartMode.addEventListener('change', handleChartModeChange);
        }
        if (elements.chartInterval) {
            elements.chartInterval.addEventListener('change', handleChartIntervalChange);
        }
        if (elements.chartRefresh) {
            elements.chartRefresh.addEventListener('click', handleChartRefresh);
        }

        refreshData().then(() => {
            if (state.selectedSymbol) {
                selectStock(state.selectedSymbol);
            }
            startAutoRefresh();
        });
    }

    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            if (state.refreshTimer) {
                clearInterval(state.refreshTimer);
            }
        } else {
            startAutoRefresh();
            refreshData({ silent: true });
        }
    });

    init();
})();


