@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-[#0f1020] to-[#1a1a2e] py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="text-3xl font-bold text-white font-['Manrope']">Transactions</h1>
                    <p class="text-gray-400">View and manage your financial transactions</p>
                </div>
                <a href="{{ route('Create Transaction') }}" 
                   class="px-4 py-2 bg-gradient-to-r from-[#4361ee] to-[#3a0ca3] text-white rounded-xl font-medium hover:shadow-lg hover:shadow-[#4361ee]/20 transition-all duration-300 transform hover:-translate-y-1 flex items-center group">
                    <i class="fas fa-plus-circle mr-2 group-hover:scale-110 transition-transform"></i>
                    New Transaction
                </a>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="bg-gradient-to-br from-[#1a1a2e] to-[#0f1020] border border-white/10 rounded-2xl p-6 mb-8 shadow-xl backdrop-blur-sm">
            <h2 class="text-lg font-bold text-white font-['Manrope'] mb-4 flex items-center">
                <i class="fas fa-filter mr-2 text-[#4cc9f0]"></i>
                Filter Transactions
            </h2>
            
            <form method="GET" action="{{ route('transactions.index') }}" id="filterForm">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    <!-- Category Filter -->
                    <div>
                        <label for="category" class="block text-gray-300 text-sm font-medium mb-2">
                            <i class="fas fa-tag mr-1"></i> Category
                        </label>
                        <input type="text" 
                               id="category" 
                               name="category" 
                               value="{{ request('category') }}"
                               placeholder="e.g., Salary, Groceries..."
                               class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:border-transparent transition-all duration-300 focus:ring-[#4361ee]/50">
                    </div>
                    
                    <!-- Date Range -->
                    <div>
                        <label for="date_from" class="block text-gray-300 text-sm font-medium mb-2">
                            <i class="fas fa-calendar-alt mr-1"></i> From Date
                        </label>
                        <input type="date" 
                               id="date_from" 
                               name="date_from" 
                               value="{{ request('date_from') }}"
                               class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:border-transparent transition-all duration-300 focus:ring-[#4361ee]/50">
                    </div>
                    
                    <div>
                        <label for="date_to" class="block text-gray-300 text-sm font-medium mb-2">
                            <i class="fas fa-calendar-alt mr-1"></i> To Date
                        </label>
                        <input type="date" 
                               id="date_to" 
                               name="date_to" 
                               value="{{ request('date_to') }}"
                               class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:border-transparent transition-all duration-300 focus:ring-[#4361ee]/50">
                    </div>
                    
                    <!-- Type Filter -->
                    <div>
                        <label for="type" class="block text-gray-300 text-sm font-medium mb-2">
                            <i class="fas fa-exchange-alt mr-1"></i> Type
                        </label>
                        <select id="type" 
                                name="type"
                                class="w-full px-4 py-2 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:border-transparent transition-all duration-300 focus:ring-[#4361ee]/50 appearance-none">
                            <option value="">All Types</option>
                            <option value="income" {{ request('type') == 'income' ? 'selected' : '' }}>Income</option>
                            <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>Expense</option>
                        </select>
                    </div>
                </div>
                
                <!-- Filter Actions -->
                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-white/10">
                    <button type="submit" 
                            class="px-4 py-2 bg-gradient-to-r from-[#4361ee] to-[#3a0ca3] text-white rounded-xl font-medium hover:shadow-lg hover:shadow-[#4361ee]/20 transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center group">
                        <i class="fas fa-search mr-2 group-hover:scale-110 transition-transform"></i>
                        Apply Filters
                    </button>
                    
                    <a href="{{ route('transactions.index') }}" 
                       class="px-4 py-2 border border-white/10 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl font-medium text-center transition-all duration-300 flex items-center justify-center group">
                        <i class="fas fa-redo mr-2 group-hover:rotate-180 transition-transform"></i>
                        Clear Filters
                    </a>
                    
                    <div class="flex-1"></div>
                    
                    <div class="text-gray-400 text-sm flex items-center">
                        <i class="fas fa-chart-bar mr-2"></i>
                        {{ $transactions->total() }} transactions found
                    </div>
                </div>
            </form>
        </div>

        <!-- Transactions Table -->
        <div class="bg-gradient-to-br from-[#1a1a2e] to-[#0f1020] border border-white/10 rounded-2xl overflow-hidden shadow-xl backdrop-blur-sm">
            <!-- Table Header -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="bg-white/5 border-b border-white/10">
                            <th class="py-4 px-6 text-left">
                                <div class="flex items-center text-gray-300 font-medium uppercase tracking-wider text-sm">
                                    <i class="fas fa-calendar mr-2"></i>
                                    Date
                                </div>
                            </th>
                            <th class="py-4 px-6 text-left">
                                <div class="flex items-center text-gray-300 font-medium uppercase tracking-wider text-sm">
                                    <i class="fas fa-exchange-alt mr-2"></i>
                                    Type
                                </div>
                            </th>
                            <th class="py-4 px-6 text-left">
                                <div class="flex items-center text-gray-300 font-medium uppercase tracking-wider text-sm">
                                    <i class="fas fa-tag mr-2"></i>
                                    Category
                                </div>
                            </th>
                            <th class="py-4 px-6 text-left">
                                <div class="flex items-center text-gray-300 font-medium uppercase tracking-wider text-sm">
                                    <i class="fas fa-dollar-sign mr-2"></i>
                                    Amount
                                </div>
                            </th>
                            <th class="py-4 px-6 text-left">
                                <div class="flex items-center text-gray-300 font-medium uppercase tracking-wider text-sm">
                                    <i class="fas fa-align-left mr-2"></i>
                                    Description
                                </div>
                            </th>
                            <th class="py-4 px-6 text-left">
                                <div class="flex items-center text-gray-300 font-medium uppercase tracking-wider text-sm">
                                    <i class="fas fa-cog mr-2"></i>
                                    Actions
                                </div>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse($transactions as $transaction)
                        <tr class="hover:bg-white/5 transition-colors duration-200">
                            <!-- Date -->
                            <td class="py-4 px-6">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 rounded-lg bg-gradient-to-r from-[#1a1a2e] to-[#0f1020] border border-white/10 flex items-center justify-center mr-3">
                                        <i class="fas fa-calendar text-gray-400"></i>
                                    </div>
                                    <div>
                                        <div class="text-white font-medium">
                                            {{ \Carbon\Carbon::parse($transaction->date)->format('M d, Y') }}
                                        </div>
                                        <div class="text-gray-400 text-xs">
                                            {{ \Carbon\Carbon::parse($transaction->date)->format('D') }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            
                            <!-- Type -->
                            <td class="py-4 px-6">
                                @if($transaction->type == 'income')
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#06d6a0]/10 border border-[#06d6a0]/20">
                                    <i class="fas fa-arrow-up text-[#06d6a0] text-xs mr-1"></i>
                                    <span class="text-[#06d6a0] font-medium">Income</span>
                                </span>
                                @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#ef476f]/10 border border-[#ef476f]/20">
                                    <i class="fas fa-arrow-down text-[#ef476f] text-xs mr-1"></i>
                                    <span class="text-[#ef476f] font-medium">Expense</span>
                                </span>
                                @endif
                            </td>
                            
                            <!-- Category -->
                            <td class="py-4 px-6">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 rounded-lg {{ $transaction->type == 'income' ? 'bg-[#06d6a0]/10' : 'bg-[#ef476f]/10' }} flex items-center justify-center mr-2">
                                        @if($transaction->type == 'income')
                                        <i class="fas fa-money-bill-wave text-[#06d6a0] text-sm"></i>
                                        @else
                                        <i class="fas fa-shopping-cart text-[#ef476f] text-sm"></i>
                                        @endif
                                    </div>
                                    <span class="text-white">{{ $transaction->category }}</span>
                                </div>
                            </td>
                            
                            <!-- Amount -->
                            <td class="py-4 px-6">
                                <div class="text-lg font-bold {{ $transaction->type == 'income' ? 'text-[#06d6a0]' : 'text-[#ef476f]' }}">
                                    @if($transaction->type == 'income')+@else-@endif${{ number_format($transaction->amount, 2) }}
                                </div>
                            </td>
                            
                            <!-- Description -->
                            <td class="py-4 px-6">
                                <div class="text-gray-300 max-w-xs truncate" title="{{ $transaction->description }}">
                                    {{ $transaction->description ?: 'No description' }}
                                </div>
                            </td>
                            
                            <!-- Actions -->
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-2">
                                    <button type="button" 
                                            class="p-2 text-gray-400 hover:text-white hover:bg-white/5 rounded-lg transition-colors duration-200"
                                            title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="{{ route('transactions.edit', $transaction->id) }}"
                                       class="p-2 text-gray-400 hover:text-[#4cc9f0] hover:bg-white/5 rounded-lg transition-colors duration-200"
                                       title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('transactions.destroy', $transaction->id) }}" 
                                          method="POST" 
                                          class="inline"
                                          onsubmit="return confirm('Are you sure you want to delete this transaction?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="p-2 text-gray-400 hover:text-[#ef476f] hover:bg-white/5 rounded-lg transition-colors duration-200"
                                                title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="py-12 px-6 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-20 h-20 rounded-full bg-white/5 border border-white/10 flex items-center justify-center mb-4">
                                        <i class="fas fa-exchange-alt text-gray-400 text-2xl"></i>
                                    </div>
                                    <h3 class="text-xl font-bold text-white mb-2">No Transactions Found</h3>
                                    <p class="text-gray-400 mb-6">Start by adding your first transaction</p>
                                    <a href="{{ route('Create Transaction') }}" 
                                       class="px-6 py-3 bg-gradient-to-r from-[#4361ee] to-[#3a0ca3] text-white rounded-xl font-medium hover:shadow-lg hover:shadow-[#4361ee]/20 transition-all duration-300 transform hover:-translate-y-1 flex items-center group">
                                        <i class="fas fa-plus-circle mr-2 group-hover:scale-110 transition-transform"></i>
                                        Add First Transaction
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($transactions->hasPages())
            <div class="border-t border-white/10 px-6 py-4">
                <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="text-gray-400 text-sm">
                        Showing {{ $transactions->firstItem() }} to {{ $transactions->lastItem() }} of {{ $transactions->total() }} entries
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <!-- Previous Button -->
                        @if($transactions->onFirstPage())
                        <span class="px-3 py-1.5 bg-white/5 border border-white/10 rounded-lg text-gray-500 cursor-not-allowed">
                            <i class="fas fa-chevron-left"></i>
                        </span>
                        @else
                        <a href="{{ $transactions->previousPageUrl() }}" 
                           class="px-3 py-1.5 bg-white/5 border border-white/10 rounded-lg text-gray-300 hover:text-white hover:bg-white/10 transition-colors duration-200">
                            <i class="fas fa-chevron-left"></i>
                        </a>
                        @endif
                        
                        <!-- Page Numbers -->
                        @foreach(range(1, min(5, $transactions->lastPage())) as $page)
                            @if($page == $transactions->currentPage())
                            <span class="px-3 py-1.5 bg-gradient-to-r from-[#4361ee] to-[#3a0ca3] text-white rounded-lg font-medium">
                                {{ $page }}
                            </span>
                            @else
                            <a href="{{ $transactions->url($page) }}" 
                               class="px-3 py-1.5 bg-white/5 border border-white/10 rounded-lg text-gray-300 hover:text-white hover:bg-white/10 transition-colors duration-200">
                                {{ $page }}
                            </a>
                            @endif
                        @endforeach
                        
                        <!-- Next Button -->
                        @if($transactions->hasMorePages())
                        <a href="{{ $transactions->nextPageUrl() }}" 
                           class="px-3 py-1.5 bg-white/5 border border-white/10 rounded-lg text-gray-300 hover:text-white hover:bg-white/10 transition-colors duration-200">
                            <i class="fas fa-chevron-right"></i>
                        </a>
                        @else
                        <span class="px-3 py-1.5 bg-white/5 border border-white/10 rounded-lg text-gray-500 cursor-not-allowed">
                            <i class="fas fa-chevron-right"></i>
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Summary Stats -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Total Income -->
            <div class="bg-gradient-to-br from-[#1a1a2e] to-[#0f1020] border border-[#06d6a0]/20 rounded-2xl p-6 shadow-xl backdrop-blur-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-gray-400 text-sm font-medium uppercase tracking-wider">Filtered Income</p>
                        <h3 class="text-2xl font-bold text-white mt-2">${{ number_format($filteredIncome ?? 0, 2) }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-[#06d6a0]/20 to-[#04b484]/20 flex items-center justify-center">
                        <i class="fas fa-arrow-up text-[#06d6a0] text-xl"></i>
                    </div>
                </div>
                <div class="pt-4 border-t border-white/5">
                    <p class="text-[#06d6a0] text-sm flex items-center">
                        <i class="fas fa-chart-line mr-2"></i>
                        {{ $transactions->where('type', 'income')->count() }} income transactions
                    </p>
                </div>
            </div>

            <!-- Total Expense -->
            <div class="bg-gradient-to-br from-[#1a1a2e] to-[#0f1020] border border-[#ef476f]/20 rounded-2xl p-6 shadow-xl backdrop-blur-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-gray-400 text-sm font-medium uppercase tracking-wider">Filtered Expense</p>
                        <h3 class="text-2xl font-bold text-white mt-2">${{ number_format($filteredExpense ?? 0, 2) }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-[#ef476f]/20 to-[#d43368]/20 flex items-center justify-center">
                        <i class="fas fa-arrow-down text-[#ef476f] text-xl"></i>
                    </div>
                </div>
                <div class="pt-4 border-t border-white/5">
                    <p class="text-[#ef476f] text-sm flex items-center">
                        <i class="fas fa-chart-line mr-2"></i>
                        {{ $transactions->where('type', 'expense')->count() }} expense transactions
                    </p>
                </div>
            </div>

            <!-- Net Balance -->
            <div class="bg-gradient-to-br from-[#1a1a2e] to-[#0f1020] border border-[#4361ee]/20 rounded-2xl p-6 shadow-xl backdrop-blur-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-gray-400 text-sm font-medium uppercase tracking-wider">Filtered Net</p>
                        <h3 class="text-2xl font-bold text-white mt-2">${{ number_format(($filteredIncome ?? 0) - ($filteredExpense ?? 0), 2) }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-[#4361ee]/20 to-[#3a0ca3]/20 flex items-center justify-center">
                        <i class="fas fa-balance-scale text-[#4361ee] text-xl"></i>
                    </div>
                </div>
                <div class="pt-4 border-t border-white/5">
                    <p class="text-gray-400 text-sm flex items-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        Based on current filters
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Filter form enhancements
        const filterForm = document.getElementById('filterForm');
        const categoryInput = document.getElementById('category');
        const dateFromInput = document.getElementById('date_from');
        const dateToInput = document.getElementById('date_to');
        const typeSelect = document.getElementById('type');
        
        // Add clear buttons for inputs
        function addClearButton(inputElement) {
            const clearBtn = document.createElement('button');
            clearBtn.type = 'button';
            clearBtn.innerHTML = '<i class="fas fa-times"></i>';
            clearBtn.className = 'absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-white transition-colors p-1 opacity-0 group-hover:opacity-100';
            clearBtn.addEventListener('click', function() {
                inputElement.value = '';
                inputElement.focus();
            });
            
            const parent = inputElement.parentElement;
            parent.classList.add('relative', 'group');
            parent.appendChild(clearBtn);
        }
        
        // Add clear buttons to filter inputs
        addClearButton(categoryInput);
        
        // Date range validation
        dateFromInput.addEventListener('change', function() {
            if (this.value && dateToInput.value && this.value > dateToInput.value) {
                dateToInput.value = this.value;
            }
        });
        
        dateToInput.addEventListener('change', function() {
            if (this.value && dateFromInput.value && this.value < dateFromInput.value) {
                dateFromInput.value = this.value;
            }
        });
        
        // Quick date range buttons
        const dateRangeContainer = document.createElement('div');
        dateRangeContainer.className = 'flex gap-2 mt-2';
        
        const quickRanges = [
            { label: 'Today', days: 0 },
            { label: 'Last 7 Days', days: 7 },
            { label: 'This Month', days: 30 },
            { label: 'Last Month', days: 60 }
        ];
        
        quickRanges.forEach(range => {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = range.label;
            button.className = 'px-2 py-1 text-xs bg-white/5 border border-white/10 rounded-lg text-gray-400 hover:text-white hover:bg-white/10 transition-colors duration-200';
            button.addEventListener('click', function() {
                const today = new Date();
                const fromDate = new Date();
                fromDate.setDate(today.getDate() - range.days);
                
                dateToInput.value = today.toISOString().split('T')[0];
                dateFromInput.value = fromDate.toISOString().split('T')[0];
            });
            
            dateRangeContainer.appendChild(button);
        });
        
        dateFromInput.parentElement.parentElement.appendChild(dateRangeContainer);
        
        // Add export functionality
        const exportButton = document.createElement('button');
        exportButton.type = 'button';
        exportButton.innerHTML = '<i class="fas fa-file-export mr-2"></i> Export';
        exportButton.className = 'px-4 py-2 border border-white/10 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl font-medium transition-all duration-300 flex items-center group ml-auto';
        exportButton.addEventListener('click', function() {
            // Create export URL with current filters
            const params = new URLSearchParams(window.location.search);
            params.set('export', 'csv');
            window.location.href = '{{ route('transactions.index') }}?' + params.toString();
        });
        
        document.querySelector('.flex-1').parentElement.appendChild(exportButton);
        
        // Row hover effects
        const tableRows = document.querySelectorAll('tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-1px)';
                this.style.boxShadow = '0 4px 12px rgba(0, 0, 0, 0.1)';
            });
            
            row.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = 'none';
            });
        });
        
        // Category autocomplete for filter
        const categories = @json($categories ?? []);
        if (categories.length > 0) {
            const datalist = document.createElement('datalist');
            datalist.id = 'category-list';
            categories.forEach(category => {
                const option = document.createElement('option');
                option.value = category;
                datalist.appendChild(option);
            });
            
            categoryInput.setAttribute('list', 'category-list');
            document.body.appendChild(datalist);
        }
        
        // Loading animation for filter submission
        const submitBtn = filterForm.querySelector('button[type="submit"]');
        filterForm.addEventListener('submit', function() {
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Filtering...';
            submitBtn.disabled = true;
        });
    });
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap');
    
    .font-\['Manrope'\] {
        font-family: 'Manrope', sans-serif;
    }
    
    /* Custom scrollbar for table */
    .overflow-x-auto::-webkit-scrollbar {
        height: 6px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 3px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: linear-gradient(to right, #4361ee, #3a0ca3);
        border-radius: 3px;
    }
    
    /* Table styling */
    table {
        min-width: 1000px;
    }
    
    th, td {
        padding: 1rem 1.5rem;
    }
    
    th {
        background: rgba(255, 255, 255, 0.02);
    }
    
    tbody tr {
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }
    
    tbody tr:last-child {
        border-bottom: none;
    }
    
    /* Smooth transitions */
    * {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Hover effects */
    .hover\:bg-white\/5:hover {
        background: rgba(255, 255, 255, 0.05);
    }
    
    /* Focus styles */
    input:focus, select:focus {
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
    }
    
    /* Badge styles */
    .rounded-full {
        border-radius: 9999px;
    }
    
    /* Pagination active state */
    .bg-gradient-to-r {
        background-image: linear-gradient(to right, var(--tw-gradient-stops));
    }
    
    /* Date input styling */
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(0.5);
        cursor: pointer;
        padding: 4px;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .grid {
            grid-template-columns: 1fr;
        }
        
        table {
            min-width: 800px;
        }
    }
</style>
@endsection