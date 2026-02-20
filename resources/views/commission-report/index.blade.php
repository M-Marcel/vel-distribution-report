@extends('layouts.app')

@section('title', 'Commission Report')

@section('content')
    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Filters</h2>
        <form method="GET" action="{{ route('commission-report.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label for="distributor" class="block text-sm font-medium text-gray-700">Distributor (ID or Name)</label>
                <input type="text" name="distributor" id="distributor"
                       value="{{ $filters['distributor'] ?? '' }}"
                       placeholder="Search by ID, first or last name"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
            </div>
            <div>
                <label for="date_from" class="block text-sm font-medium text-gray-700">Date From</label>
                <input type="date" name="date_from" id="date_from"
                       value="{{ $filters['date_from'] ?? '' }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
            </div>
            <div>
                <label for="date_to" class="block text-sm font-medium text-gray-700">Date To</label>
                <input type="date" name="date_to" id="date_to"
                       value="{{ $filters['date_to'] ?? '' }}"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
            </div>
            <div>
                <label for="invoice" class="block text-sm font-medium text-gray-700">Invoice Number</label>
                <input type="text" name="invoice" id="invoice"
                       value="{{ $filters['invoice'] ?? '' }}"
                       placeholder="e.g. ABC4170"
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm border px-3 py-2">
            </div>
            <div class="md:col-span-4 flex gap-2">
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Filter
                </button>
                <a href="{{ route('commission-report.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-300 focus:bg-gray-300 active:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition ease-in-out duration-150">
                    Clear
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Invoice</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Purchaser</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Distributor</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Referred Dist.</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order Date</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">%</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Order Total</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Commission</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($report as $row)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">{{ $row->orderId }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $row->invoiceNumber }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $row->purchaserName }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $row->distributorName }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700 text-right">{{ $row->referredDistributorCount }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $row->orderDate }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right {{ $row->percentage > 0 ? 'text-green-600 font-semibold' : 'text-gray-400' }}">{{ $row->percentage }}%</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900 text-right">${{ number_format($row->orderTotal, 2) }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right font-semibold {{ $row->commission > 0 ? 'text-green-600' : 'text-gray-400' }}">${{ number_format($row->commission, 2) }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-center">
                                <button onclick="showOrderItems({{ $row->orderId }}, '{{ $row->invoiceNumber }}')"
                                        class="text-indigo-600 hover:text-indigo-900 font-medium">
                                    View Items
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="px-4 py-8 text-center text-sm text-gray-500">No orders found matching your criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($report->hasPages())
            <div class="px-4 py-3 bg-gray-50 border-t border-gray-200">
                {{ $report->appends(request()->query())->links() }}
            </div>
        @endif
    </div>

    <!-- Order Items Modal -->
    <div id="orderItemsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full mx-4">
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                <h3 id="modalTitle" class="text-lg font-semibold text-gray-900">Order Items</h3>
                <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="px-6 py-4">
                <div id="modalLoading" class="text-center py-8 text-gray-500">Loading...</div>
                <div id="modalContent" class="hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">SKU</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Product</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Unit Price</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Qty</th>
                                <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Line Total</th>
                            </tr>
                        </thead>
                        <tbody id="modalTableBody" class="divide-y divide-gray-200">
                        </tbody>
                    </table>
                </div>
                <div id="modalError" class="hidden text-center py-8 text-red-500">Failed to load order items.</div>
            </div>
            <div class="flex justify-end px-6 py-4 border-t border-gray-200">
                <button onclick="closeModal()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 font-medium text-sm">
                    Close
                </button>
            </div>
        </div>
    </div>

    <script>
        function showOrderItems(orderId, invoiceNumber) {
            const modal = document.getElementById('orderItemsModal');
            const loading = document.getElementById('modalLoading');
            const content = document.getElementById('modalContent');
            const error = document.getElementById('modalError');
            const title = document.getElementById('modalTitle');
            const tbody = document.getElementById('modalTableBody');

            title.textContent = 'Order Items - ' + invoiceNumber;
            loading.classList.remove('hidden');
            content.classList.add('hidden');
            error.classList.add('hidden');
            modal.classList.remove('hidden');

            fetch('/commission-report/order-items/' + orderId)
                .then(response => response.json())
                .then(items => {
                    tbody.innerHTML = '';
                    items.forEach(item => {
                        const row = document.createElement('tr');
                        row.className = 'hover:bg-gray-50';
                        row.innerHTML =
                            '<td class="px-4 py-2 text-sm text-gray-900">' + escapeHtml(item.productSku) + '</td>' +
                            '<td class="px-4 py-2 text-sm text-gray-700">' + escapeHtml(item.productName) + '</td>' +
                            '<td class="px-4 py-2 text-sm text-gray-900 text-right">$' + Number(item.unitPrice).toFixed(2) + '</td>' +
                            '<td class="px-4 py-2 text-sm text-gray-700 text-right">' + item.quantity + '</td>' +
                            '<td class="px-4 py-2 text-sm text-gray-900 text-right font-semibold">$' + Number(item.lineTotal).toFixed(2) + '</td>';
                        tbody.appendChild(row);
                    });
                    loading.classList.add('hidden');
                    content.classList.remove('hidden');
                })
                .catch(() => {
                    loading.classList.add('hidden');
                    error.classList.remove('hidden');
                });
        }

        function closeModal() {
            document.getElementById('orderItemsModal').classList.add('hidden');
        }

        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        document.getElementById('orderItemsModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
    </script>
@endsection
