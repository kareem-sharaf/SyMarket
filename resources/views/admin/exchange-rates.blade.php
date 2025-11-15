@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-3xl font-bold text-gray-900">Exchange Rates</h2>
            <p class="text-sm text-gray-500 mt-1">Real-time currency exchange rates from UniRate API</p>
        </div>
        <button onclick="refreshRates()" id="refreshBtn"
            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
            </svg>
            <span>Refresh</span>
        </button>
    </div>

    <!-- API Status Alert -->
    <div id="apiStatusAlert" class="mb-4 hidden"></div>

    <!-- Loading Indicator -->
    <div id="loadingIndicator" class="hidden mb-4">
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded">
            <div class="flex items-center space-x-2">
                <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Loading exchange rates...</span>
            </div>
        </div>
    </div>

    <!-- Exchange Rates Table -->
    <div class="bg-white shadow-lg overflow-hidden sm:rounded-lg">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-medium text-gray-900">Currency Exchange Rates</h3>
                <div class="text-sm text-gray-500">
                    <span>Base Currency: </span>
                    <select id="baseCurrency" onchange="loadRates()" class="ml-2 border border-gray-300 rounded px-2 py-1">
                        <option value="USD">USD (US Dollar)</option>
                        <option value="EUR">EUR (Euro)</option>
                        <option value="GBP">GBP (British Pound)</option>
                        <option value="JPY">JPY (Japanese Yen)</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Currency Code</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Currency Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Exchange Rate</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Updated</th>
                    </tr>
                </thead>
                <tbody id="ratesTableBody" class="bg-white divide-y divide-gray-200">
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">Loading exchange rates...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Search/Filter Section -->
    <div class="mt-6 bg-white shadow-lg rounded-lg p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Search Currency</h3>
        <div class="flex space-x-4">
            <input type="text" id="searchCurrency" placeholder="Enter currency code (e.g., EUR, GBP)"
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
            <button onclick="searchCurrency()"
                class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                Search
            </button>
        </div>
        <div id="searchResult" class="mt-4 hidden"></div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    // Load rates on page load
    document.addEventListener('DOMContentLoaded', function() {
        loadRates();
        checkApiStatus();
    });

    function loadRates() {
        const base = document.getElementById('baseCurrency').value;
        const loadingIndicator = document.getElementById('loadingIndicator');
        const tableBody = document.getElementById('ratesTableBody');
        const refreshBtn = document.getElementById('refreshBtn');

        loadingIndicator.classList.remove('hidden');
        refreshBtn.disabled = true;

        axios.get('/api/exchange-rates', {
            params: { base: base }
        })
        .then(response => {
            loadingIndicator.classList.add('hidden');
            refreshBtn.disabled = false;

            if (response.data.success && response.data.data.rates) {
                displayRates(response.data.data.rates, response.data.data.base, response.data.data.timestamp);
                showSuccessAlert('Exchange rates loaded successfully!');
            } else {
                tableBody.innerHTML = '<tr><td colspan="4" class="px-6 py-4 text-center text-red-500">No rates available</td></tr>';
            }
        })
        .catch(error => {
            loadingIndicator.classList.add('hidden');
            refreshBtn.disabled = false;

            console.error('Error loading rates:', error);
            tableBody.innerHTML = '<tr><td colspan="4" class="px-6 py-4 text-center text-red-500">Failed to load exchange rates. Please try again later.</td></tr>';
            showErrorAlert('Failed to connect to UniRate API. Please check your internet connection and API key.');
        });
    }

    function displayRates(rates, base, timestamp) {
        const tableBody = document.getElementById('ratesTableBody');
        const sortedRates = Object.entries(rates).sort((a, b) => a[0].localeCompare(b[0]));

        if (sortedRates.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="4" class="px-6 py-4 text-center text-gray-500">No rates available</td></tr>';
            return;
        }

        let html = '';
        sortedRates.forEach(([code, rate]) => {
            const currencyNames = {
                'USD': 'US Dollar',
                'EUR': 'Euro',
                'GBP': 'British Pound',
                'JPY': 'Japanese Yen',
                'SYP': 'Syrian Pound',
                'SAR': 'Saudi Riyal',
                'AED': 'UAE Dirham',
                'EGP': 'Egyptian Pound',
                'LBP': 'Lebanese Pound',
                'JOD': 'Jordanian Dinar',
            };

            html += `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">${code}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-500">${currencyNames[code] || code}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-semibold text-gray-900">${parseFloat(rate).toFixed(4)}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-500">${formatTimestamp(timestamp)}</div>
                    </td>
                </tr>
            `;
        });

        tableBody.innerHTML = html;
    }

    function searchCurrency() {
        const currencyCode = document.getElementById('searchCurrency').value.toUpperCase().trim();
        const searchResult = document.getElementById('searchResult');

        if (!currencyCode) {
            showErrorAlert('Please enter a currency code');
            return;
        }

        searchResult.classList.remove('hidden');
        searchResult.innerHTML = '<div class="text-blue-600">Searching...</div>';

        axios.get('/api/exchange-rates', {
            params: { base: 'USD', to: currencyCode }
        })
        .then(response => {
            if (response.data.success && response.data.data.rate) {
                const data = response.data.data;
                searchResult.innerHTML = `
                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                        <h4 class="font-semibold text-green-900 mb-2">${currencyCode} Exchange Rate</h4>
                        <div class="text-2xl font-bold text-green-700">${parseFloat(data.rate).toFixed(4)} ${data.base}</div>
                        <div class="text-sm text-green-600 mt-1">Last updated: ${formatTimestamp(data.timestamp)}</div>
                    </div>
                `;
            } else {
                searchResult.innerHTML = '<div class="text-red-600">Currency not found</div>';
            }
        })
        .catch(error => {
            console.error('Error searching currency:', error);
            searchResult.innerHTML = '<div class="text-red-600">Failed to search currency. Please try again.</div>';
        });
    }

    function refreshRates() {
        loadRates();
    }

    function checkApiStatus() {
        @if(!$apiAvailable)
            showErrorAlert('UniRate API is currently unavailable. Exchange rates may not be up to date.');
        @endif
    }

    function showSuccessAlert(message) {
        const alertDiv = document.getElementById('apiStatusAlert');
        alertDiv.className = 'mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded';
        alertDiv.innerHTML = message;
        alertDiv.classList.remove('hidden');

        setTimeout(() => {
            alertDiv.classList.add('hidden');
        }, 5000);
    }

    function showErrorAlert(message) {
        const alertDiv = document.getElementById('apiStatusAlert');
        alertDiv.className = 'mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded';
        alertDiv.innerHTML = message;
        alertDiv.classList.remove('hidden');

        setTimeout(() => {
            alertDiv.classList.add('hidden');
        }, 10000);
    }

    function formatTimestamp(timestamp) {
        if (!timestamp) return 'N/A';
        const date = new Date(timestamp);
        return date.toLocaleString();
    }
</script>
@endpush
@endsection

