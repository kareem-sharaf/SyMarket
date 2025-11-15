@php
    $convertRoute = $convertRoute ?? route('unirate.convert');
@endphp

<div class="bg-white rounded-lg shadow-lg p-6">
    <h3 class="text-xl font-semibold text-gray-900 mb-4">
        {{ __('messages.unirate_pages.converter.form_heading') }}
    </h3>

    <form id="convertForm">
        @csrf
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ __('messages.unirate_pages.converter.amount_label') }}
                </label>
                <input type="number" id="amount" name="amount" step="0.01" min="0.01" required
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                    placeholder="{{ __('messages.unirate_pages.converter.amount_placeholder') }}">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('messages.unirate_pages.converter.from_label') }}
                    </label>
                    <select id="from" name="from" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @foreach ($currencies as $code => $name)
                            <option value="{{ $code }}" {{ request('from', 'USD') === $code ? 'selected' : '' }}>
                                {{ $code }} - {{ $name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('messages.unirate_pages.converter.to_label') }}
                    </label>
                    <select id="to" name="to" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        @foreach ($currencies as $code => $name)
                            <option value="{{ $code }}" {{ request('to', 'EUR') === $code ? 'selected' : '' }}>
                                {{ $code }} - {{ $name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <button type="button"
                class="w-full bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition-colors font-semibold"
                data-convert-button>
                {{ __('messages.unirate_pages.converter.submit') }}
            </button>
        </div>
    </form>

    <div id="result" class="mt-6 hidden">
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <h4 class="text-lg font-semibold text-green-900 mb-2">
                {{ __('messages.unirate_pages.converter.result_heading') }}
            </h4>
            <div class="space-y-2">
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ __('messages.unirate_pages.converter.result_amount_label') }}:</span>
                    <span class="font-bold" id="resultAmount"></span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">{{ __('messages.unirate_pages.converter.result_rate_label') }}:</span>
                    <span class="font-bold" id="resultRate"></span>
                </div>
                <div class="flex justify-between text-lg font-bold text-green-700 pt-2 border-t border-green-200">
                    <span>{{ __('messages.unirate_pages.converter.result_value_label') }}:</span>
                    <span id="resultValue"></span>
                </div>
            </div>
        </div>
    </div>

    <div id="error" class="mt-6 hidden">
        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
            <p class="text-red-800" id="errorMessage"></p>
        </div>
    </div>
</div>

@push('scripts')
    @php
        $converterMessages = [
            'amount_required' => __('messages.unirate_pages.converter.messages.validation.amount'),
            'from_required' => __('messages.unirate_pages.converter.messages.validation.from'),
            'to_required' => __('messages.unirate_pages.converter.messages.validation.to'),
            'field_amount' => __('messages.unirate_pages.converter.messages.validation.field_amount'),
            'field_from' => __('messages.unirate_pages.converter.messages.validation.field_from'),
            'field_to' => __('messages.unirate_pages.converter.messages.validation.field_to'),
            'validation_generic' => __('messages.unirate_pages.converter.messages.validation.generic'),
            'generic' => __('messages.unirate_pages.converter.messages.generic'),
            'network' => __('messages.unirate_pages.converter.messages.network'),
            'rate_label' => __('messages.unirate_pages.converter.rate_label'),
            'just_now' => __('messages.unirate_pages.converter.just_now'),
        ];
    @endphp
    <script>
        const convertRoute = @json($convertRoute);
        const converterMessages = @json($converterMessages);

        const convertForm = document.getElementById('convertForm');
        const amountInput = document.getElementById('amount');
        const fromSelect = document.getElementById('from');
        const toSelect = document.getElementById('to');
        const convertButton = document.querySelector('[data-convert-button]');
        const resultDiv = document.getElementById('result');
        const errorDiv = document.getElementById('error');
        const errorMessageEl = document.getElementById('errorMessage');
        const resultAmountEl = document.getElementById('resultAmount');
        const resultRateEl = document.getElementById('resultRate');
        const resultValueEl = document.getElementById('resultValue');
        const localeJustNow = converterMessages.just_now || 'Just now';
        let convertTimeout = null;
        let isConverting = false;

        const scheduleConversion = () => {
            if (!amountInput) {
                return;
            }
            clearTimeout(convertTimeout);
            convertTimeout = setTimeout(() => convertCurrency(), 400);
        };

        function setLoading(state) {
            if (!convertButton) {
                return;
            }
            if (state) {
                convertButton.classList.add('pointer-events-none', 'opacity-60');
            } else {
                convertButton.classList.remove('pointer-events-none', 'opacity-60');
            }
        }

        function showError(message) {
            if (!errorDiv) {
                return;
            }
            if (message) {
                errorMessageEl.textContent = message;
                errorDiv.classList.remove('hidden');
            } else {
                errorMessageEl.textContent = '';
                errorDiv.classList.add('hidden');
            }
        }

        function hideResult() {
            if (resultDiv) {
                resultDiv.classList.add('hidden');
            }
        }

        function showResult(amount, from, to, rate, value) {
            if (!resultDiv) {
                return;
            }
            resultAmountEl.textContent = `${number_format(amount, 2)} ${from}`;
            resultRateEl.textContent = number_format(rate, 4);
            resultValueEl.textContent = `${number_format(value, 2)} ${to}`;
            resultDiv.classList.remove('hidden');
        }

        async function convertCurrency() {
            if (isConverting) {
                return;
            }

            const amount = parseFloat(amountInput?.value || '');
            const from = (fromSelect?.value || '').trim().toUpperCase();
            const to = (toSelect?.value || '').trim().toUpperCase();

            if (!amount || amount <= 0) {
                showError(converterMessages.amount_required);
                hideResult();
                return;
            }

            if (!from || from.length !== 3) {
                showError(converterMessages.from_required);
                hideResult();
                return;
            }

            if (!to || to.length !== 3) {
                showError(converterMessages.to_required);
                hideResult();
                return;
            }

            showError('');
            isConverting = true;
            setLoading(true);

            const formData = new FormData();
            formData.append('amount', amount);
            formData.append('from', from);
            formData.append('to', to);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

            try {
                const response = await fetch(convertRoute, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                const data = await response.json();

                if (!response.ok) {
                    const errors = data.errors || {};
                    const messages = [];
                    if (errors.from) {
                        messages.push(`${converterMessages.field_from}: ${errors.from[0]}`);
                    }
                    if (errors.to) {
                        messages.push(`${converterMessages.field_to}: ${errors.to[0]}`);
                    }
                    if (errors.amount) {
                        messages.push(`${converterMessages.field_amount}: ${errors.amount[0]}`);
                    }
                    showError(messages.join(' | ') || data.message || converterMessages.validation_generic);
                    hideResult();
                    return;
                }

                if (data.success) {
                    const result = data.data || {};
                    const rate = parseFloat(result.rate ?? result.exchange_rate ?? 0);
                    const value = parseFloat(result.result ?? result.converted_amount ?? 0);
                    showResult(amount, from, to, rate, value);
                } else {
                    showError(data.error || data.message || converterMessages.generic);
                    hideResult();
                }
            } catch (error) {
                showError(converterMessages.network);
                hideResult();
            } finally {
                isConverting = false;
                setLoading(false);
            }
        }

        if (convertForm) {
            convertForm.addEventListener('submit', function(event) {
                event.preventDefault();
                convertCurrency();
            });
        }

        convertButton?.addEventListener('click', convertCurrency);
        amountInput?.addEventListener('input', scheduleConversion);
        amountInput?.addEventListener('change', scheduleConversion);
        fromSelect?.addEventListener('change', convertCurrency);
        toSelect?.addEventListener('change', convertCurrency);

        if (amountInput && amountInput.value) {
            convertCurrency();
        }

        function number_format(number, decimals) {
            const parsed = parseFloat(number);
            if (Number.isNaN(parsed)) {
                return (0).toFixed(decimals);
            }
            return parsed.toFixed(decimals);
        }
    </script>
@endpush
