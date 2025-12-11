@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-[#0f1020] to-[#1a1a2e] py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-2xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8">
            <div class="flex items-center mb-4">
                <a href="{{ url()->previous() }}" class="text-gray-400 hover:text-white mr-3 transition-colors">
                    <i class="fas fa-arrow-left text-lg"></i>
                </a>
                <h1 class="text-3xl font-bold text-white font-['Manrope']">Create Transaction</h1>
            </div>
            <p class="text-gray-400">Record your income or expense</p>
        </div>

        <!-- Transaction Form -->
        <div class="bg-gradient-to-br from-[#1a1a2e] to-[#0f1020] border border-white/10 rounded-2xl p-6 sm:p-8 shadow-xl backdrop-blur-sm">
            <form method="POST" action="{{ route('transactions.store') }}" id="transactionForm">
                @csrf

                <!-- Type Selection -->
                <div class="mb-6">
                    <label class="block text-gray-300 text-sm font-medium mb-3 uppercase tracking-wider">
                        <i class="fas fa-exchange-alt mr-2"></i>Transaction Type
                    </label>
                    <div class="grid grid-cols-2 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="type" value="income" class="hidden peer" 
                                   {{ old('type', request('type') == 'expense' ? '' : 'income') == 'income' ? 'checked' : '' }} required id="type-income">
                            <div class="p-4 border-2 border-white/10 rounded-xl bg-white/5 peer-checked:border-[#06d6a0] peer-checked:bg-[#06d6a0]/10 transition-all duration-300 group">
                                <div class="flex items-center justify-center mb-2">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-[#06d6a0] to-[#04b484] flex items-center justify-center">
                                        <i class="fas fa-arrow-up text-white"></i>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <div class="font-semibold text-white">Income</div>
                                    <div class="text-xs text-gray-400 mt-1">Money received</div>
                                </div>
                            </div>
                        </label>
                        
                        <label class="cursor-pointer">
                            <input type="radio" name="type" value="expense" class="hidden peer"
                                   {{ old('type') == 'expense' ? 'checked' : '' }} required id="type-expense">
                            <div class="p-4 border-2 border-white/10 rounded-xl bg-white/5 peer-checked:border-[#ef476f] peer-checked:bg-[#ef476f]/10 transition-all duration-300 group">
                                <div class="flex items-center justify-center mb-2">
                                    <div class="w-10 h-10 rounded-full bg-gradient-to-r from-[#ef476f] to-[#d43368] flex items-center justify-center">
                                        <i class="fas fa-arrow-down text-white"></i>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <div class="font-semibold text-white">Expense</div>
                                    <div class="text-xs text-gray-400 mt-1">Money spent</div>
                                </div>
                            </div>
                        </label>
                    </div>
                    @error('type')
                        <p class="text-[#ef476f] text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Amount Field -->
                <div class="mb-6">
                    <label for="amount" class="block text-gray-300 text-sm font-medium mb-3 uppercase tracking-wider">
                        <i class="fas fa-dollar-sign mr-2"></i>Amount
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-400 text-lg">Nu.</span>
                        </div>
                        <input type="number" 
                               id="amount" 
                               name="amount" 
                               step="0.01"
                               min="0.01"
                               value="{{ old('amount') }}"
                               placeholder="0.00"
                               class="w-full pl-12 pr-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:border-transparent transition-all duration-300
                                      @error('amount') border-[#ef476f] focus:ring-[#ef476f]/50 @else focus:ring-[#4361ee]/50 @enderror"
                               required>
                    </div>
                    @error('amount')
                        <p class="text-[#ef476f] text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Category Dropdown -->
                <div class="mb-6">
                    <label for="category" class="block text-gray-300 text-sm font-medium mb-3 uppercase tracking-wider">
                        <i class="fas fa-tag mr-2"></i>Category
                    </label>
                    
                    <div class="relative">
                        <select id="category" 
                                name="category"
                                class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:border-transparent transition-all duration-300 appearance-none
                                       @error('category') border-[#ef476f] focus:ring-[#ef476f]/50 @else focus:ring-[#4361ee]/50 @enderror"
                                required>
                            <option value="" disabled {{ old('category') ? '' : 'selected' }}>Select a category</option>
                            
                            <!-- Income Categories -->
                            <optgroup label="💰 Income Categories" class="text-gray-400" id="income-categories">
                                <option value="Salary" {{ old('category') == 'Salary' ? 'selected' : '' }} data-type="income">💰 Salary</option>
                                <option value="Freelance" {{ old('category') == 'Freelance' ? 'selected' : '' }} data-type="income">💼 Freelance</option>
                                <option value="Business" {{ old('category') == 'Business' ? 'selected' : '' }} data-type="income">🏢 Business</option>
                                <option value="Investment" {{ old('category') == 'Investment' ? 'selected' : '' }} data-type="income">📈 Investment</option>
                                <option value="Rental Income" {{ old('category') == 'Rental Income' ? 'selected' : '' }} data-type="income">🏠 Rental Income</option>
                                <option value="Bonus" {{ old('category') == 'Bonus' ? 'selected' : '' }} data-type="income">🎯 Bonus</option>
                                <option value="Commission" {{ old('category') == 'Commission' ? 'selected' : '' }} data-type="income">🤝 Commission</option>
                                <option value="Dividends" {{ old('category') == 'Dividends' ? 'selected' : '' }} data-type="income">📊 Dividends</option>
                                <option value="Interest Income" {{ old('category') == 'Interest Income' ? 'selected' : '' }} data-type="income">💹 Interest Income</option>
                                <option value="Gift" {{ old('category') == 'Gift' ? 'selected' : '' }} data-type="income">🎁 Gift</option>
                                <option value="Refund" {{ old('category') == 'Refund' ? 'selected' : '' }} data-type="income">↩️ Refund</option>
                                <option value="Other Income" {{ old('category') == 'Other Income' ? 'selected' : '' }} data-type="income">📥 Other Income</option>
                            </optgroup>
                            
                            <!-- Expense Categories -->
                            <optgroup label="💸 Expense Categories" class="text-gray-400" id="expense-categories">
                                <option value="Rent/Mortgage" {{ old('category') == 'Rent/Mortgage' ? 'selected' : '' }} data-type="expense">🏠 Rent/Mortgage</option>
                                <option value="Groceries" {{ old('category') == 'Groceries' ? 'selected' : '' }} data-type="expense">🛒 Groceries</option>
                                <option value="Utilities" {{ old('category') == 'Utilities' ? 'selected' : '' }} data-type="expense">💡 Utilities (Electric, Water, Gas)</option>
                                <option value="Transportation" {{ old('category') == 'Transportation' ? 'selected' : '' }} data-type="expense">🚗 Transportation</option>
                                <option value="Dining Out" {{ old('category') == 'Dining Out' ? 'selected' : '' }} data-type="expense">🍽️ Dining Out</option>
                                <option value="Shopping" {{ old('category') == 'Shopping' ? 'selected' : '' }} data-type="expense">🛍️ Shopping</option>
                                <option value="Entertainment" {{ old('category') == 'Entertainment' ? 'selected' : '' }} data-type="expense">🎬 Entertainment</option>
                                <option value="Healthcare" {{ old('category') == 'Healthcare' ? 'selected' : '' }} data-type="expense">🏥 Healthcare</option>
                                <option value="Education" {{ old('category') == 'Education' ? 'selected' : '' }} data-type="expense">📚 Education</option>
                                <option value="Insurance" {{ old('category') == 'Insurance' ? 'selected' : '' }} data-type="expense">🛡️ Insurance</option>
                                <option value="Travel" {{ old('category') == 'Travel' ? 'selected' : '' }} data-type="expense">✈️ Travel</option>
                                <option value="Subscriptions" {{ old('category') == 'Subscriptions' ? 'selected' : '' }} data-type="expense">📱 Subscriptions (Netflix, Spotify)</option>
                                <option value="Savings" {{ old('category') == 'Savings' ? 'selected' : '' }} data-type="expense">💰 Savings</option>
                                <option value="Investments" {{ old('category') == 'Investments' ? 'selected' : '' }} data-type="expense">📈 Investments</option>
                                <option value="Charity" {{ old('category') == 'Charity' ? 'selected' : '' }} data-type="expense">❤️ Charity/Donations</option>
                                <option value="Pets" {{ old('category') == 'Pets' ? 'selected' : '' }} data-type="expense">🐾 Pets</option>
                                <option value="Personal Care" {{ old('category') == 'Personal Care' ? 'selected' : '' }} data-type="expense">💆 Personal Care</option>
                                <option value="Gifts" {{ old('category') == 'Gifts' ? 'selected' : '' }} data-type="expense">🎁 Gifts</option>
                                <option value="Taxes" {{ old('category') == 'Taxes' ? 'selected' : '' }} data-type="expense">💼 Taxes</option>
                                <option value="Other Expense" {{ old('category') == 'Other Expense' ? 'selected' : '' }} data-type="expense">📤 Other Expense</option>
                            </optgroup>
                        </select>
                        
                        <!-- Custom category toggle -->
                        <button type="button" 
                                id="custom-category-toggle" 
                                class="absolute right-10 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-white transition-colors p-1">
                            <i class="fas fa-edit text-sm" title="Custom Category"></i>
                        </button>
                        
                        <!-- Dropdown arrow -->
                        <div class="absolute right-4 top-1/2 transform -translate-y-1/2 pointer-events-none">
                            <i class="fas fa-chevron-down text-gray-400"></i>
                        </div>
                    </div>
                    
                    <!-- Custom category input (hidden by default) -->
                    <div id="custom-category-container" class="mt-3 hidden">
                        <div class="relative">
                            <input type="text" 
                                   id="custom-category" 
                                   name="custom_category"
                                   placeholder="Enter custom category name"
                                   class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:border-transparent transition-all duration-300">
                            <button type="button" 
                                    id="use-custom-category" 
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 px-3 py-1 bg-gradient-to-r from-[#4361ee] to-[#3a0ca3] text-white text-sm rounded-lg hover:opacity-90 transition-opacity">
                                Use
                            </button>
                        </div>
                    </div>
                    
                    @error('category')
                        <p class="text-[#ef476f] text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Description Field -->
                <div class="mb-6">
                    <label for="description" class="block text-gray-300 text-sm font-medium mb-3 uppercase tracking-wider">
                        <i class="fas fa-align-left mr-2"></i>Description
                    </label>
                    <textarea id="description" 
                              name="description"
                              rows="3"
                              placeholder="Add a description for this transaction (optional)"
                              class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:border-transparent transition-all duration-300 resize-none
                                     @error('description') border-[#ef476f] focus:ring-[#ef476f]/50 @else focus:ring-[#4361ee]/50 @enderror">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="text-[#ef476f] text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Date Field -->
                <div class="mb-8">
                    <label for="date" class="block text-gray-300 text-sm font-medium mb-3 uppercase tracking-wider">
                        <i class="fas fa-calendar mr-2"></i>Date
                    </label>
                    <div class="relative">
                        <input type="date" 
                               id="date" 
                               name="date" 
                               value="{{ old('date', date('Y-m-d')) }}"
                               max="{{ date('Y-m-d') }}"
                               class="w-full px-4 py-3 bg-white/5 border border-white/10 rounded-xl text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:border-transparent transition-all duration-300
                                      @error('date') border-[#ef476f] focus:ring-[#ef476f]/50 @else focus:ring-[#4361ee]/50 @enderror"
                               required>
                    </div>
                    @error('date')
                        <p class="text-[#ef476f] text-sm mt-2 flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('transactions.index') }}" 
                       class="flex-1 px-6 py-3 border border-white/10 text-gray-300 hover:text-white hover:bg-white/5 rounded-xl font-medium text-center transition-all duration-300 flex items-center justify-center group">
                        <i class="fas fa-times mr-2 group-hover:rotate-90 transition-transform"></i>
                        Cancel
                    </a>
                    <button type="submit" 
                            class="flex-1 px-6 py-3 bg-gradient-to-r from-[#4361ee] to-[#3a0ca3] text-white rounded-xl font-medium hover:shadow-lg hover:shadow-[#4361ee]/20 transition-all duration-300 transform hover:-translate-y-1 flex items-center justify-center group">
                        <i class="fas fa-plus-circle mr-2 group-hover:scale-110 transition-transform"></i>
                        Add Transaction
                    </button>
                </div>
            </form>
        </div>

        <!-- Quick Category Reference -->
        <div class="mt-8 bg-gradient-to-br from-[#1a1a2e] to-[#0f1020] border border-white/10 rounded-2xl p-6 shadow-xl backdrop-blur-sm">
            <div class="flex items-center mb-6">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-r from-[#4cc9f0]/20 to-[#4895ef]/20 flex items-center justify-center mr-3">
                    <i class="fas fa-tags text-[#4cc9f0]"></i>
                </div>
                <h3 class="text-lg font-bold text-white">Popular Categories</h3>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Income Quick Picks -->
                <div>
                    <div class="flex items-center mb-3">
                        <div class="w-3 h-3 rounded-full bg-[#06d6a0] mr-2"></div>
                        <h4 class="text-white font-medium">Income Quick Picks</h4>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['Salary', 'Freelance', 'Investment', 'Bonus', 'Gift'] as $category)
                        <button type="button" 
                                class="category-quick-pick px-3 py-2 bg-[#06d6a0]/10 border border-[#06d6a0]/20 rounded-lg text-[#06d6a0] hover:bg-[#06d6a0]/20 text-sm transition-colors duration-200"
                                data-category="{{ $category }}"
                                data-type="income">
                            <i class="fas fa-arrow-up mr-1"></i> {{ $category }}
                        </button>
                        @endforeach
                    </div>
                </div>
                
                <!-- Expense Quick Picks -->
                <div>
                    <div class="flex items-center mb-3">
                        <div class="w-3 h-3 rounded-full bg-[#ef476f] mr-2"></div>
                        <h4 class="text-white font-medium">Expense Quick Picks</h4>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach(['Groceries', 'Rent/Mortgage', 'Transportation', 'Dining Out', 'Entertainment'] as $category)
                        <button type="button" 
                                class="category-quick-pick px-3 py-2 bg-[#ef476f]/10 border border-[#ef476f]/20 rounded-lg text-[#ef476f] hover:bg-[#ef476f]/20 text-sm transition-colors duration-200"
                                data-category="{{ $category }}"
                                data-type="expense">
                            <i class="fas fa-arrow-down mr-1"></i> {{ $category }}
                        </button>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // DOM Elements
        const categorySelect = document.getElementById('category');
        const typeIncomeRadio = document.getElementById('type-income');
        const typeExpenseRadio = document.getElementById('type-expense');
        const customCategoryToggle = document.getElementById('custom-category-toggle');
        const customCategoryContainer = document.getElementById('custom-category-container');
        const customCategoryInput = document.getElementById('custom-category');
        const useCustomCategoryBtn = document.getElementById('use-custom-category');
        const quickPickButtons = document.querySelectorAll('.category-quick-pick');
        
        // Function to filter dropdown based on selected type
        function filterCategoryDropdown() {
            const selectedType = document.querySelector('input[name="type"]:checked')?.value;
            const options = categorySelect.querySelectorAll('option[data-type]');
            const optgroups = categorySelect.querySelectorAll('optgroup');
            
            if (selectedType === 'income') {
                // Show income categories first
                optgroups[0].style.display = 'block';
                optgroups[1].style.display = 'none';
                
                // Filter options
                options.forEach(option => {
                    if (option.dataset.type === 'income') {
                        option.style.display = 'block';
                    } else {
                        option.style.display = 'none';
                    }
                });
                
                // Auto-select first income category if none selected
                if (!categorySelect.value) {
                    categorySelect.value = 'Salary';
                }
                
            } else if (selectedType === 'expense') {
                // Show expense categories first
                optgroups[0].style.display = 'none';
                optgroups[1].style.display = 'block';
                
                // Filter options
                options.forEach(option => {
                    if (option.dataset.type === 'expense') {
                        option.style.display = 'block';
                    } else {
                        option.style.display = 'none';
                    }
                });
                
                // Auto-select first expense category if none selected
                if (!categorySelect.value) {
                    categorySelect.value = 'Groceries';
                }
            }
        }
        
        // Update dropdown when transaction type changes
        typeIncomeRadio.addEventListener('change', filterCategoryDropdown);
        typeExpenseRadio.addEventListener('change', filterCategoryDropdown);
        
        // Initial filter
        filterCategoryDropdown();
        
        // Custom category functionality
        customCategoryToggle.addEventListener('click', function() {
            customCategoryContainer.classList.toggle('hidden');
            if (!customCategoryContainer.classList.contains('hidden')) {
                customCategoryInput.focus();
            }
        });
        
        useCustomCategoryBtn.addEventListener('click', function() {
            const customValue = customCategoryInput.value.trim();
            if (customValue) {
                // Find or create "Other" option
                const selectedType = document.querySelector('input[name="type"]:checked')?.value;
                const otherOptionValue = selectedType === 'income' ? 'Other Income' : 'Other Expense';
                
                // Check if custom option already exists
                let customOption = Array.from(categorySelect.options).find(opt => opt.value === customValue);
                
                if (!customOption) {
                    // Create new option
                    customOption = new Option(customValue, customValue);
                    customOption.dataset.type = selectedType;
                    
                    // Add to appropriate optgroup
                    if (selectedType === 'income') {
                        categorySelect.querySelector('#income-categories').appendChild(customOption);
                    } else {
                        categorySelect.querySelector('#expense-categories').appendChild(customOption);
                    }
                }
                
                // Select the custom category
                categorySelect.value = customValue;
                customCategoryContainer.classList.add('hidden');
                customCategoryInput.value = '';
            }
        });
        
        customCategoryInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                useCustomCategoryBtn.click();
            }
        });
        
        // Quick pick category buttons
        quickPickButtons.forEach(button => {
            button.addEventListener('click', function() {
                const category = this.dataset.category;
                const type = this.dataset.type;
                
                // Set transaction type
                if (type === 'income') {
                    typeIncomeRadio.click();
                } else {
                    typeExpenseRadio.click();
                }
                
                // Set category
                categorySelect.value = category;
                
                // Highlight the button
                quickPickButtons.forEach(btn => btn.classList.remove('ring-2', 'ring-white/50'));
                this.classList.add('ring-2', 'ring-white/50');
            });
        });
        
        // Form submission animation
        const form = document.getElementById('transactionForm');
        const submitBtn = form.querySelector('button[type="submit"]');
        
        form.addEventListener('submit', function(e) {
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Processing...';
            submitBtn.disabled = true;
            
            // Re-enable after 3 seconds if still processing (fail-safe)
            setTimeout(() => {
                if (submitBtn.disabled) {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }
            }, 3000);
        });
        
        // Auto-format amount input
        const amountInput = document.getElementById('amount');
        amountInput.addEventListener('input', function(e) {
            let value = this.value.replace(/[^0-9.]/g, '');
            let parts = value.split('.');
            
            if (parts.length > 2) {
                value = parts[0] + '.' + parts.slice(1).join('');
            }
            
            if (parts[1] && parts[1].length > 2) {
                value = parts[0] + '.' + parts[1].substring(0, 2);
            }
            
            this.value = value;
        });
        
        // Add today's date button
        const dateInput = document.getElementById('date');
        const dateContainer = dateInput.parentElement;
        
        const todayButton = document.createElement('button');
        todayButton.type = 'button';
        todayButton.innerHTML = '<i class="fas fa-calendar-day"></i>';
        todayButton.className = 'absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-white transition-colors p-1';
        todayButton.title = 'Set to today';
        todayButton.addEventListener('click', function() {
            dateInput.value = new Date().toISOString().split('T')[0];
        });
        
        dateContainer.appendChild(todayButton);
        
        // Enhance dropdown with icons
        function enhanceDropdownOptions() {
            const options = categorySelect.querySelectorAll('option');
            options.forEach(option => {
                if (option.value && option.dataset.type) {
                    // Add color coding based on type
                    if (option.dataset.type === 'income') {
                        option.style.color = '#06d6a0';
                    } else {
                        option.style.color = '#ef476f';
                    }
                }
            });
        }
        
        enhanceDropdownOptions();
    });
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap');
    
    .font-\['Manrope'\] {
        font-family: 'Manrope', sans-serif;
    }
    
    /* Custom select styling */
    select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-position: right 1rem center;
        background-repeat: no-repeat;
        background-size: 1em;
        padding-right: 2.5rem;
        cursor: pointer;
    }
    
    /* Hide native dropdown arrow */
    select::-ms-expand {
        display: none;
    }
    
    /* Custom dropdown options styling */
    optgroup {
        font-weight: 600;
        padding: 8px 4px;
    }
    
    option {
        padding: 8px 12px;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    
    option:hover {
        background-color: rgba(67, 97, 238, 0.2) !important;
    }
    
    option[data-type="income"] {
        background-color: rgba(6, 214, 160, 0.05);
    }
    
    option[data-type="expense"] {
        background-color: rgba(239, 71, 111, 0.05);
    }
    
    /* Focus styles */
    input:focus, select:focus, textarea:focus {
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
    }
    
    /* Custom scrollbar for dropdown */
    select::-webkit-scrollbar {
        width: 8px;
    }
    
    select::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 4px;
    }
    
    select::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #4361ee, #3a0ca3);
        border-radius: 4px;
    }
    
    /* Smooth transitions */
    * {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Date input styling */
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(0.5);
        cursor: pointer;
        padding: 4px;
        margin-right: -4px;
    }
    
    input[type="date"]::-webkit-calendar-picker-indicator:hover {
        filter: invert(0.8);
    }
    
    /* Hide number input arrows */
    input[type="number"]::-webkit-inner-spin-button,
    input[type="number"]::-webkit-outer-spin-button {
        -webkit-appearance: none;
        margin: 0;
    }
    
    input[type="number"] {
        -moz-appearance: textfield;
    }
    
    /* Quick pick buttons hover effect */
    .category-quick-pick:hover {
        transform: translateY(-1px);
    }
    
    /* Custom category toggle animation */
    #custom-category-toggle:hover {
        transform: scale(1.1);
    }
</style>
@endsection