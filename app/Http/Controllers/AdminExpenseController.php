<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;

class AdminExpenseController extends Controller
{
    public function index()
    {
        $cats = ExpenseCategory::orderBy('name')->get();
        return view('admin.expenses', [
            'categories' => $cats,
            'names' => $cats->keyBy(fn ($c) => (string) $c->id),
            'expenses' => Expense::orderBy('spent_at', 'desc')->limit(50)->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|string',
            'amount' => 'required|numeric|min:0.01|max:1000000',
            'description' => 'nullable|string|max:200',
            'spent_at' => 'required|date',
        ]);

        $cat = ExpenseCategory::findOrFail($data['category_id']);
        Expense::create([
            'category_id' => (string) $cat->id,
            'amount' => (float) $data['amount'],
            'description' => $data['description'] ?? null,
            'spent_at' => $data['spent_at'],
        ]);

        return back()->with('success', 'Expense added.');
    }

    public function storeCategory(Request $request)
    {
        $data = $request->validate(['name' => 'required|string|max:60']);
        ExpenseCategory::firstOrCreate(['name' => $data['name']]);
        return back()->with('success', 'Category added.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return back()->with('success', 'Expense deleted.');
    }
}
