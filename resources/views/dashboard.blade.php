@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-[#0f1020] to-[#1a1a2e] py-8 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-white font-['Manrope'] mb-2">Financial Dashboard</h1>
            <p class="text-gray-400">Overview of your financial health</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Income Card -->
            <div class="bg-gradient-to-br from-[#1a1a2e] to-[#0f1020] border border-[#06d6a0]/20 rounded-2xl p-6 shadow-xl backdrop-blur-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-gray-400 text-sm font-medium uppercase tracking-wider">Total Income</p>
                        <h3 class="text-3xl font-bold text-white mt-2">Nu. {{ number_format($totalIncome, 2) }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-[#06d6a0]/20 to-[#04b484]/20 flex items-center justify-center">
                        <i class="fas fa-arrow-up text-[#06d6a0] text-xl"></i>
                    </div>
                </div>
                <div class="pt-4 border-t border-white/5">
                    <p class="text-[#06d6a0] text-sm flex items-center">
                        <i class="fas fa-trending-up mr-2"></i>
                        Positive cash flow
                    </p>
                </div>
            </div>

            <!-- Expense Card -->
            <div class="bg-gradient-to-br from-[#1a1a2e] to-[#0f1020] border border-[#ef476f]/20 rounded-2xl p-6 shadow-xl backdrop-blur-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-gray-400 text-sm font-medium uppercase tracking-wider">Total Expense</p>
                        <h3 class="text-3xl font-bold text-white mt-2">Nu. {{ number_format($totalExpense, 2) }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-[#ef476f]/20 to-[#d43368]/20 flex items-center justify-center">
                        <i class="fas fa-arrow-down text-[#ef476f] text-xl"></i>
                    </div>
                </div>
                <div class="pt-4 border-t border-white/5">
                    <p class="text-[#ef476f] text-sm flex items-center">
                        <i class="fas fa-chart-line mr-2"></i>
                        {{ $totalExpense > 0 ? 'Manage expenses' : 'No expenses recorded' }}
                    </p>
                </div>
            </div>

            <!-- Net Balance Card -->
            <div class="bg-gradient-to-br from-[#1a1a2e] to-[#0f1020] border border-[#4361ee]/20 rounded-2xl p-6 shadow-xl backdrop-blur-sm">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <p class="text-gray-400 text-sm font-medium uppercase tracking-wider">Net Balance</p>
                        <h3 class="text-3xl font-bold text-white mt-2">Nu. {{ number_format($netBalance, 2) }}</h3>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-gradient-to-r from-[#4361ee]/20 to-[#3a0ca3]/20 flex items-center justify-center">
                        <i class="fas fa-balance-scale text-[#4361ee] text-xl"></i>
                    </div>
                </div>
                <div class="pt-4 border-t border-white/5">
                    <p class="{{ $netBalance >= 0 ? 'text-[#06d6a0]' : 'text-[#ef476f]' }} text-sm flex items-center">
                        <i class="fas fa-{{ $netBalance >= 0 ? 'check-circle' : 'exclamation-circle' }} mr-2"></i>
                        {{ $netBalance >= 0 ? 'Healthy balance' : 'Negative balance' }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Main Pie Chart Section -->
        <div class="bg-gradient-to-br from-[#1a1a2e] to-[#0f1020] border border-white/10 rounded-2xl p-6 shadow-xl mb-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-xl font-bold text-white font-['Manrope']">Income vs Expense Distribution</h2>
                    <p class="text-gray-400 text-sm">Visual breakdown of your finances</p>
                </div>
                <div class="flex space-x-4">
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-[#06d6a0] mr-2"></div>
                        <span class="text-gray-400 text-sm">Income</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-3 h-3 rounded-full bg-[#ef476f] mr-2"></div>
                        <span class="text-gray-400 text-sm">Expense</span>
                    </div>
                </div>
            </div>
            
            <div class="flex flex-col lg:flex-row items-center">
                <!-- Pie Chart -->
                <div class="lg:w-2/3">
                    <div class="relative h-80">
                        <canvas id="incomeExpensePieChart"></canvas>
                    </div>
                </div>
                
                <!-- Legend and Stats -->
                <div class="lg:w-1/3 lg:pl-8 mt-8 lg:mt-0">
                    <div class="space-y-6">
                        <!-- Income Stats -->
                        <div class="bg-white/5 rounded-xl p-4 border border-[#06d6a0]/20">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 rounded-full bg-[#06d6a0] mr-2"></div>
                                    <span class="text-white font-medium">Income</span>
                                </div>
                                <span class="text-[#06d6a0] font-bold">Nu. {{ number_format($totalIncome, 2) }}</span>
                            </div>
                            <div class="text-gray-400 text-sm">
                                {{ $totalIncome + $totalExpense > 0 ? number_format(($totalIncome/($totalIncome+$totalExpense))*100, 1) : 0 }}% of total
                            </div>
                        </div>
                        
                        <!-- Expense Stats -->
                        <div class="bg-white/5 rounded-xl p-4 border border-[#ef476f]/20">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 rounded-full bg-[#ef476f] mr-2"></div>
                                    <span class="text-white font-medium">Expense</span>
                                </div>
                                <span class="text-[#ef476f] font-bold">Nu. {{ number_format($totalExpense, 2) }}</span>
                            </div>
                            <div class="text-gray-400 text-sm">
                                {{ $totalIncome + $totalExpense > 0 ? number_format(($totalExpense/($totalIncome+$totalExpense))*100, 1) : 0 }}% of total
                            </div>
                        </div>
                        
                        <!-- Net Ratio -->
                        <div class="bg-gradient-to-r from-[#4361ee]/20 to-[#3a0ca3]/20 rounded-xl p-4 border border-[#4361ee]/20">
                            <div class="text-center">
                                <div class="text-gray-400 text-sm mb-1">Savings Rate</div>
                                <div class="text-white font-bold text-2xl">
                                    {{ $totalIncome > 0 ? number_format((($totalIncome - $totalExpense)/$totalIncome)*100, 1) : 0 }}%
                                </div>
                                <div class="text-gray-400 text-xs mt-1">
                                    {{ $totalIncome > $totalExpense ? 'You\'re saving money' : 'Spending exceeds income' }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-gradient-to-br from-[#1a1a2e] to-[#0f1020] border border-white/10 rounded-2xl p-6 shadow-xl">
            <h2 class="text-xl font-bold text-white font-['Manrope'] mb-6">Quick Actions</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <a href="{{ route('Create Transaction') }}" 
                   class="bg-gradient-to-r from-[#06d6a0] to-[#04b484] text-white rounded-xl p-5 text-center hover:shadow-lg hover:shadow-[#06d6a0]/20 transition-all duration-300 transform hover:-translate-y-1 group">
                    <i class="fas fa-plus-circle text-2xl mb-3 group-hover:scale-110 transition-transform"></i>
                    <p class="font-semibold text-lg">Add Income</p>
                    <p class="text-sm opacity-90 mt-1">Record new income</p>
                </a>
                
                <a href="{{ route('Create Transaction') }}?type=expense" 
                   class="bg-gradient-to-r from-[#ef476f] to-[#d43368] text-white rounded-xl p-5 text-center hover:shadow-lg hover:shadow-[#ef476f]/20 transition-all duration-300 transform hover:-translate-y-1 group">
                    <i class="fas fa-minus-circle text-2xl mb-3 group-hover:scale-110 transition-transform"></i>
                    <p class="font-semibold text-lg">Add Expense</p>
                    <p class="text-sm opacity-90 mt-1">Record new expense</p>
                </a>
                
                <a href="{{ route('transactions.index') }}" 
                   class="bg-gradient-to-r from-[#4361ee] to-[#3a0ca3] text-white rounded-xl p-5 text-center hover:shadow-lg hover:shadow-[#4361ee]/20 transition-all duration-300 transform hover:-translate-y-1 group">
                    <i class="fas fa-exchange-alt text-2xl mb-3 group-hover:scale-110 transition-transform"></i>
                    <p class="font-semibold text-lg">View All Transactions</p>
                    <p class="text-sm opacity-90 mt-1">See transaction history</p>
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Income vs Expense Pie Chart
    const incomeExpensePieCtx = document.getElementById('incomeExpensePieChart').getContext('2d');
    
    // Calculate percentages for better visualization
    const total = {{ $totalIncome }} + {{ $totalExpense }};
    const incomePercent = total > 0 ? ({{ $totalIncome }} / total * 100) : 0;
    const expensePercent = total > 0 ? ({{ $totalExpense }} / total * 100) : 0;
    
    const incomeExpensePieChart = new Chart(incomeExpensePieCtx, {
        type: 'doughnut',
        data: {
            labels: ['Income', 'Expense'],
            datasets: [{
                data: [{{ $totalIncome }}, {{ $totalExpense }}],
                backgroundColor: [
                    '#06d6a0',
                    '#ef476f'
                ],
                borderColor: [
                    '#04b484',
                    '#d43368'
                ],
                borderWidth: 3,
                hoverOffset: 20,
                hoverBorderWidth: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.label || '';
                            if (label) {
                                label += ': ';
                            }
                            const value = context.parsed;
                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                            label += 'Nu. ' + value.toFixed(2) + ` (${percentage}%)`;
                            return label;
                        }
                    },
                    backgroundColor: 'rgba(26, 26, 46, 0.9)',
                    titleColor: '#fff',
                    bodyColor: '#fff',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1
                }
            },
            cutout: '65%',
            animation: {
                animateScale: true,
                animateRotate: true,
                duration: 2000,
                easing: 'easeOutQuart'
            }
        }
    });

    // Add animation to stats cards
    document.addEventListener('DOMContentLoaded', function() {
        const statsCards = document.querySelectorAll('.grid > div');
        statsCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
            card.classList.add('animate__animated', 'animate__fadeInUp');
        });
        
        // Animate chart container
        const chartContainer = document.querySelector('.bg-gradient-to-br');
        chartContainer.classList.add('animate__animated', 'animate__fadeIn');
    });
</script>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap');
    @import url('https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css');
    
    .font-\['Manrope'\] {
        font-family: 'Manrope', sans-serif;
    }
    
    /* Smooth transitions */
    * {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Hover effects */
    .hover\:shadow-lg {
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
    }
    
    /* Gradient backgrounds */
    .bg-gradient-to-br {
        background-image: linear-gradient(to bottom right, var(--tw-gradient-stops));
    }
    
    /* Glass effect */
    .backdrop-blur-sm {
        backdrop-filter: blur(8px);
    }
    
    /* Custom scrollbar */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
        border-radius: 4px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: linear-gradient(to bottom, #4361ee, #3a0ca3);
        border-radius: 4px;
    }
</style>
@endsection