<!DOCTYPE html>
<html>
<head>
    <title>Transaction Report</title>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body {
            font-family: 'DejaVu Sans', 'Helvetica', Arial, sans-serif;
            color: #333;
            line-height: 1.4;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #4361ee;
            padding-bottom: 20px;
        }
        
        .header h1 {
            color: #0f1020;
            font-size: 24px;
            margin-bottom: 5px;
        }
        
        .header p {
            color: #666;
            font-size: 14px;
        }
        
        .user-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .user-info p {
            margin: 5px 0;
            font-size: 14px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 12px;
        }
        
        th {
            background-color: #4361ee;
            color: white;
            text-align: left;
            padding: 12px 8px;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.5px;
        }
        
        td {
            padding: 10px 8px;
            border-bottom: 1px solid #e0e0e0;
            font-size: 12px;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        tr:hover {
            background-color: #f5f5f5;
        }
        
        .income {
            color: #06d6a0;
            font-weight: bold;
        }
        
        .expense {
            color: #ef476f;
            font-weight: bold;
        }
        
        .summary {
            margin-top: 30px;
            padding: 20px;
            background: linear-gradient(135deg, #1a1a2e 0%, #0f1020 100%);
            border-radius: 10px;
            color: white;
        }
        
        .summary h3 {
            margin-top: 0;
            margin-bottom: 15px;
            font-size: 18px;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .total-income {
            color: #06d6a0;
        }
        
        .total-expense {
            color: #ef476f;
        }
        
        .net-balance {
            color: #4361ee;
            font-weight: bold;
            font-size: 16px;
        }
        
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .logo h2 {
            color: #4361ee;
            font-size: 22px;
            margin: 0;
        }
        
        .logo p {
            color: #666;
            font-size: 12px;
            margin: 5px 0 0 0;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
        }
        
        .badge-income {
            background-color: #06d6a0;
            color: white;
        }
        
        .badge-expense {
            background-color: #ef476f;
            color: white;
        }
    </style>
</head>
<body>
    <div class="logo">
        <h2>FinanceTracker</h2>
        <p>Transaction Report</p>
    </div>
    
    <div class="header">
        <h1>Transaction Report</h1>
        <p>Generated on: {{ $generated_at->format('F d, Y \a\t h:i A') }}</p>
    </div>
    
    <div class="user-info">
        <p><strong>User:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Report Period:</strong> All Transactions</p>
    </div>
    
    @php
        $totalIncome = $transactions->where('type', 'income')->sum('amount');
        $totalExpense = $transactions->where('type', 'expense')->sum('amount');
        $netBalance = $totalIncome - $totalExpense;
        $transactionCount = $transactions->count();
    @endphp
    
    <table>
        <thead>
            <tr>
                <th>Date</th>
                <th>Type</th>
                <th>Category</th>
                <th>Amount (Nu.)</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $t)
            <tr>
                <td>{{ \Carbon\Carbon::parse($t->date)->format('M d, Y') }}</td>
                <td>
                    @if($t->type == 'income')
                    <span class="badge badge-income">Income</span>
                    @else
                    <span class="badge badge-expense">Expense</span>
                    @endif
                </td>
                <td>{{ $t->category }}</td>
                <td class="{{ $t->type == 'income' ? 'income' : 'expense' }}">
                    @if($t->type == 'income')
                    +Nu. {{ number_format($t->amount, 2) }}
                    @else
                    -Nu. {{ number_format($t->amount, 2) }}
                    @endif
                </td>
                <td>{{ $t->description ?: '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align: center; padding: 20px; color: #666;">
                    No transactions found
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="summary">
        <h3>Financial Summary</h3>
        
        <div class="summary-row">
            <span>Total Income:</span>
            <span class="total-income">Nu. {{ number_format($totalIncome, 2) }}</span>
        </div>
        
        <div class="summary-row">
            <span>Total Expense:</span>
            <span class="total-expense">Nu. {{ number_format($totalExpense, 2) }}</span>
        </div>
        
        <div class="summary-row" style="margin-top: 15px; padding-top: 15px; border-top: 1px solid rgba(255,255,255,0.1);">
            <span><strong>Net Balance:</strong></span>
            <span class="net-balance">Nu. {{ number_format($netBalance, 2) }}</span>
        </div>
        
        <div class="summary-row">
            <span>Transaction Count:</span>
            <span>{{ $transactionCount }} transactions</span>
        </div>
        
        <div class="summary-row">
            <span>Savings Rate:</span>
            <span>{{ $totalIncome > 0 ? number_format((($totalIncome - $totalExpense)/$totalIncome)*100, 1) : 0 }}%</span>
        </div>
    </div>
    
    <div class="footer">
        <p>Generated by FinanceTracker • {{ config('app.url') }}</p>
        <p>This is an automatically generated report. For any questions, contact support.</p>
        <p>Page 1 of 1 • Document ID: {{ strtoupper(uniqid()) }}</p>
    </div>
</body>
</html>