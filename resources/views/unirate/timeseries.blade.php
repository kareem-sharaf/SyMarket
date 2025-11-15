@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-900">{{ __('messages.unirate_pages.timeseries.title') }}</h2>
        <p class="text-sm text-gray-500 mt-1">{{ __('messages.unirate_pages.timeseries.subtitle') }}</p>
    </div>

    @if(isset($error))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <strong>{{ __('messages.unirate_pages.common.error_prefix') }}:</strong> {{ $error }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <form method="GET" action="{{ route('unirate.timeseries') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ __('messages.unirate_pages.timeseries.start_label') }}
                </label>
                <input type="date" 
                       name="start_date" 
                       value="{{ $startDate ?? date('Y-m-d', strtotime('-30 days')) }}"
                       max="{{ date('Y-m-d') }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ __('messages.unirate_pages.timeseries.end_label') }}
                </label>
                <input type="date" 
                       name="end_date" 
                       value="{{ $endDate ?? date('Y-m-d') }}"
                       max="{{ date('Y-m-d') }}"
                       required
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ __('messages.unirate_pages.timeseries.base_label') }}
                </label>
                <select name="base" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @foreach($currencies as $code => $name)
                        <option value="{{ $code }}" {{ ($base ?? 'USD') === $code ? 'selected' : '' }}>
                            {{ $code }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    {{ __('messages.unirate_pages.timeseries.target_label') }}
                </label>
                <select name="to" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    @foreach($currencies as $code => $name)
                        <option value="{{ $code }}" {{ ($to ?? 'EUR') === $code ? 'selected' : '' }}>
                            {{ $code }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                    {{ __('messages.unirate_pages.timeseries.submit') }}
                </button>
            </div>
        </form>
    </div>

    @if(isset($data) && !empty($data))
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
                {{ __('messages.unirate_pages.timeseries.chart_title', ['base' => $base, 'target' => $to]) }}
                <span class="text-sm text-gray-500 font-normal">
                    {{ __('messages.unirate_pages.timeseries.chart_period', ['start' => $startDate, 'end' => $endDate]) }}
                </span>
            </h3>
            <canvas id="timeSeriesChart" height="100"></canvas>
        </div>

        <div class="bg-white rounded-lg shadow-lg mt-6 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-900">{{ __('messages.unirate_pages.timeseries.details_heading') }}</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.unirate_pages.timeseries.table_headers.date') }}</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                {{ __('messages.unirate_pages.timeseries.table_headers.price') }}</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach(($data['rates'] ?? $data) as $date => $rate)
                            @if(is_numeric($rate))
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $date }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-semibold text-gray-900">{{ number_format($rate, 4) }}</div>
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
            {{ __('messages.unirate_pages.timeseries.empty') }}
        </div>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
@if(isset($data) && !empty($data))
    const chartData = @json($data);
    const dates = Object.keys(chartData.rates || chartData);
    const rates = Object.values(chartData.rates || chartData).filter(v => typeof v === 'number');
    
    const ctx = document.getElementById('timeSeriesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: dates.slice(0, rates.length),
            datasets: [{
                label: '{{ $base }} → {{ $to }}',
                data: rates,
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                y: {
                    beginAtZero: false,
                    title: {
                        display: true,
                        text: '{{ __('messages.unirate_pages.timeseries.y_axis') }}'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: '{{ __('messages.unirate_pages.timeseries.x_axis') }}'
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top',
                },
                tooltip: {
                    mode: 'index',
                    intersect: false,
                }
            }
        }
    });
@endif
</script>
@endpush
@endsection

