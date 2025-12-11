<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // Dashboard
    public function dashboard()
    {
        $userId = auth()->id();

        $totalIncome = Transaction::where('user_id', $userId)->where('type', 'income')->sum('amount');
        $totalExpense = Transaction::where('user_id', $userId)->where('type', 'expense')->sum('amount');
        $netBalance = $totalIncome - $totalExpense;

        $summary = Transaction::selectRaw('YEAR(date) as year, MONTH(date) as month, type, SUM(amount) as total')
            ->where('user_id', $userId)
            ->groupBy('year', 'month', 'type')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        $labels = [];
        $income = [];
        $expense = [];
        foreach ($summary as $row) {
            $label = $row->year . '-' . str_pad($row->month, 2, '0', STR_PAD_LEFT);
            if (!in_array($label, $labels)) $labels[] = $label;
            if ($row->type == 'income') $income[$label] = $row->total;
            if ($row->type == 'expense') $expense[$label] = $row->total;
        }

        $incomeData = [];
        $expenseData = [];
        foreach ($labels as $label) {
            $incomeData[] = $income[$label] ?? 0;
            $expenseData[] = $expense[$label] ?? 0;
        }

        // Add currency symbol
        $currencySymbol = 'Nu';

        return view('dashboard', compact(
            'totalIncome', 
            'totalExpense', 
            'netBalance', 
            'labels', 
            'incomeData', 
            'expenseData',
            'currencySymbol'
        ));
    }

    // Transaction listing
    public function index(Request $request)
    {
        $query = Transaction::where('user_id', auth()->id());
        
        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', 'like', '%' . $request->input('category') . '%');
        }
        
        // Filter by date FROM
        if ($request->filled('date_from')) {
            $query->where('date', '>=', $request->input('date_from'));
        }
        
        // Filter by date TO
        if ($request->filled('date_to')) {
            $query->where('date', '<=', $request->input('date_to'));
        }
        
        $transactions = $query->latest()->paginate(10);
        
        // Add currency symbol
        $currencySymbol = 'Nu';
        
        return view('transactions.index', compact('transactions', 'currencySymbol'));
    }

    public function create()
    {
        $currencySymbol = 'Nu';
        return view('transactions.create', compact('currencySymbol'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
            'date' => 'required|date',
        ]);
        $validated['user_id'] = auth()->id();

        Transaction::create($validated);
        return redirect()->route('transactions.index')->with('success', 'Transaction added!');
    }

    // EDIT - Show edit form
    public function edit($id)
    {
        $transaction = Transaction::where('user_id', auth()->id())->findOrFail($id);
        $currencySymbol = 'Nu';
        return view('transactions.edit', compact('transaction', 'currencySymbol'));
    }

    // UPDATE - Process edit form
    public function update(Request $request, $id)
    {
        $transaction = Transaction::where('user_id', auth()->id())->findOrFail($id);
        
        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
            'date' => 'required|date',
        ]);
        
        $transaction->update($validated);
        
        return redirect()->route('transactions.index')->with('success', 'Transaction updated!');
    }

    // DELETE - Remove transaction
    public function destroy($id)
    {
        $transaction = Transaction::where('user_id', auth()->id())->findOrFail($id);
        $transaction->delete();
        
        return redirect()->route('transactions.index')->with('success', 'Transaction deleted!');
    }

    // API ENDPOINTS for AJAX operations (if using AJAX)
    public function apiIndex()
    {
        $transactions = Transaction::where('user_id', auth()->id())
            ->orderBy('date', 'desc')
            ->get();
            
        return response()->json($transactions);
    }

    public function apiUpdate(Request $request, $id)
    {
        $transaction = Transaction::where('user_id', auth()->id())->findOrFail($id);
        
        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0.01',
            'description' => 'nullable|string|max:255',
            'date' => 'required|date',
        ]);
        
        $transaction->update($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Transaction updated',
            'transaction' => $transaction
        ]);
    }

    public function apiDestroy($id)
    {
        $transaction = Transaction::where('user_id', auth()->id())->findOrFail($id);
        $transaction->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Transaction deleted'
        ]);
    }

public function exportPdf(Request $request)
{
    $query = Transaction::where('user_id', auth()->id());
    
    // Apply the same filters as the index page
    if ($request->filled('category')) {
        $query->where('category', 'like', '%' . $request->input('category') . '%');
    }
    
    if ($request->filled('date_from')) {
        $query->where('date', '>=', $request->input('date_from'));
    }
    
    if ($request->filled('date_to')) {
        $query->where('date', '<=', $request->input('date_to'));
    }
    
    if ($request->filled('type')) {
        $query->where('type', $request->input('type'));
    }
    
    $transactions = $query->orderBy('date', 'desc')->get();

    // Add currency symbol for PDF
    $currencySymbol = 'Nu.';

    $pdf = Pdf::loadView('transactions.pdf', [
        'transactions' => $transactions,
        'user' => auth()->user(),
        'generated_at' => now(),
        'currencySymbol' => $currencySymbol
    ]);
    
    // Create a descriptive filename
    $filename = 'transactions-';
    
    if ($request->filled('date_from') && $request->filled('date_to')) {
        $filename .= $request->input('date_from') . '-to-' . $request->input('date_to') . '-';
    } elseif ($request->filled('date_from')) {
        $filename .= 'from-' . $request->input('date_from') . '-';
    } elseif ($request->filled('date_to')) {
        $filename .= 'to-' . $request->input('date_to') . '-';
    }
    
    if ($request->filled('category')) {
        $filename .= strtolower($request->input('category')) . '-';
    }
    
    if ($request->filled('type')) {
        $filename .= $request->input('type') . '-';
    }
    
    $filename .= now()->format('Y-m-d') . '.pdf';
    
    return $pdf->download($filename);
}
}