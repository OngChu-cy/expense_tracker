@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-[#0f1020] to-[#1a1a2e] py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-4xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h1 class="text-3xl font-bold text-white font-['Manrope']">Edit Transaction</h1>
                    <p class="text-gray-400">Update transaction details</p>
                </div>
                <a href="{{ route('transactions.index') }}" 
                   class="px-4 py-2 border border-white/10 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl font-medium transition-all duration-300 flex items-center group">
                    <i class="fas fa-arrow-left mr-2 group-hover:-translate-x-1 transition-transform"></i>
                    Back to Transactions
                </a>
            </div>
        </div>

        <!-- Edit Form -->
        <div class="bg-gradient-to-br from-[#1a1a2e] to-[#0f1020] border border-white/10 rounded-2xl p-8 shadow-xl backdrop-blur-sm">
            <form action="{{ route('transactions.update', $transaction->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- Type -->
                    <div>
                        <label for="type" class="block text-gray-300 text-sm font-medium mb-2">
                            <i class="fas fa-exchange-alt mr-1"></i> Type *
                        </label>
                        <select id="type" 
                                name="type"
                                required
                                class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:border-transparent transition-all duration-300 focus:ring-[#4361ee]/50 appearance-none">
                            <option value="">Select Type</option>
                            <option value="income" {{ old('type', $transaction->type) == 'income' ? 'selected' : '' }}>Income</option>
                            <option value="expense" {{ old('type', $transaction->type) == 'expense' ? 'selected' : '' }}>Expense</option>
                        </select>
                        @error('type')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Category -->
                    <div>
                        <label for="category" class="block text-gray-300 text-sm font-medium mb-2">
                            <i class="fas fa-tag mr-1"></i> Category *
                        </label>
                        <input type="text" 
                               id="category" 
                               name="category" 
                               value="{{ old('category', $transaction->category) }}"
                               required
                               placeholder="e.g., Salary, Groceries, Rent"
                               class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:border-transparent transition-all duration-300 focus:ring-[#4361ee]/50">
                        @error('category')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Amount -->
                    <div>
                        <label for="amount" class="block text-gray-300 text-sm font-medium mb-2">
                            <i class="fas fa-dollar-sign mr-1"></i> Amount *
                        </label>
                        <input type="number" 
                               id="amount" 
                               name="amount" 
                               value="{{ old('amount', $transaction->amount) }}"
                               required
                               step="0.01"
                               min="0.01"
                               placeholder="0.00"
                               class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:border-transparent transition-all duration-300 focus:ring-[#4361ee]/50">
                        @error('amount')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <!-- Date -->
                    <div>
                        <label for="date" class="block text-gray-300 text-sm font-medium mb-2">
                            <i class="fas fa-calendar-alt mr-1"></i> Date *
                        </label>
                        <input type="date" 
                               id="date" 
                               name="date" 
                               value="{{ old('date', $transaction->date->format('Y-m-d')) }}"
                               required
                               class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white focus:outline-none focus:ring-2 focus:border-transparent transition-all duration-300 focus:ring-[#4361ee]/50">
                        @error('date')
                            <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                
                <!-- Description -->
                <div class="mb-8">
                    <label for="description" class="block text-gray-300 text-sm font-medium mb-2">
                        <i class="fas fa-align-left mr-1"></i> Description
                    </label>
                    <textarea id="description" 
                              name="description" 
                              rows="3"
                              placeholder="Optional description or notes..."
                              class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:border-transparent transition-all duration-300 focus:ring-[#4361ee]/50 resize-none">{{ old('description', $transaction->description) }}</textarea>
                    @error('description')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-white/10">
                    <button type="submit" 
                            class="px-6 py-3 bg-gradient-to-r from-[#4361ee] to-[#3a0ca3] text-white rounded-xl font-medium hover:shadow-lg hover:shadow-[#4361ee]/20 transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center group">
                        <i class="fas fa-save mr-2 group-hover:scale-110 transition-transform"></i>
                        Update Transaction
                    </button>
                    
                    <a href="{{ route('transactions.index') }}" 
                       class="px-6 py-3 border border-white/10 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl font-medium text-center transition-all duration-300 flex items-center justify-center group">
                        <i class="fas fa-times mr-2 group-hover:scale-110 transition-transform"></i>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Update amount placeholder based on type
        const typeSelect = document.getElementById('type');
        const amountInput = document.getElementById('amount');
        
        function updateAmountPlaceholder() {
            const type = typeSelect.value;
            const currentAmount = parseFloat(amountInput.value) || 0;
            
            if (type === 'income') {
                amountInput.placeholder = 'Enter positive amount';
                // Ensure amount is positive for income
                if (currentAmount < 0) {
                    amountInput.value = Math.abs(currentAmount);
                }
            } else if (type === 'expense') {
                amountInput.placeholder = 'Enter positive amount';
                // Ensure amount is positive for expense (we'll handle sign in controller)
                if (currentAmount < 0) {
                    amountInput.value = Math.abs(currentAmount);
                }
            }
        }
        
        typeSelect.addEventListener('change', updateAmountPlaceholder);
        updateAmountPlaceholder(); // Initial call
        
        // Today button for date
        const dateInput = document.getElementById('date');
        const todayBtn = document.createElement('button');
        todayBtn.type = 'button';
        todayBtn.innerHTML = '<i class="fas fa-calendar-day mr-1"></i> Today';
        todayBtn.className = 'absolute right-12 top-1/2 transform -translate-y-1/2 px-2 py-1 text-xs bg-white/5 border border-white/10 rounded-lg text-gray-400 hover:text-white transition-colors hidden group-hover:block';
        todayBtn.addEventListener('click', function() {
            dateInput.value = new Date().toISOString().split('T')[0];
        });
        
        const dateParent = dateInput.parentElement;
        dateParent.classList.add('relative', 'group');
        dateParent.appendChild(todayBtn);
        
        // Quick category suggestions
        const categoryInput = document.getElementById('category');
        const categories = ['Salary', 'Freelance', 'Groceries', 'Rent', 'Utilities', 'Transportation', 'Entertainment', 'Healthcare', 'Shopping', 'Education'];
        
        const datalist = document.createElement('datalist');
        datalist.id = 'category-suggestions';
        categories.forEach(category => {
            const option = document.createElement('option');
            option.value = category;
            datalist.appendChild(option);
        });
        
        categoryInput.setAttribute('list', 'category-suggestions');
        document.body.appendChild(datalist);
        
        // Form validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            let valid = true;
            
            // Validate amount
            const amount = parseFloat(amountInput.value);
            if (isNaN(amount) || amount <= 0) {
                alert('Please enter a valid positive amount');
                valid = false;
            }
            
            if (!valid) {
                e.preventDefault();
            }
        });
    });
</script>
@endsection