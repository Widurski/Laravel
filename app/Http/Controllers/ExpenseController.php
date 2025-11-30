<?php
declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ExpenseController extends Controller
{
    /**
     * Wyświetla listę wydatków dla zalogowanego użytkownika.
     * Użytkownik widzi tylko swoje wpisy.
     */
    public function index(Request $request): View
    {
        // Pobierz parametry sortowania
        $sortBy = $request->get('sort_by', 'date');
        $sortOrder = $request->get('sort_order', 'desc');
        
        // Pobierz wszystkie wydatki, które należą do aktualnie zalogowanego użytkownika
        $query = Expense::where('user_id', Auth::id());
        
        // Zastosuj sortowanie
        if (in_array($sortBy, ['title', 'amount', 'category', 'date'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->latest();
        }
        
        $expenses = $query->get();
        
        // Oblicz sumę TYLKO z ostatnich 30 dni
        $thirtyDaysAgo = \Carbon\Carbon::now()->subDays(30);
        $totalAmount = $expenses->where('date', '>=', $thirtyDaysAgo)->sum('amount');

        // Statystyki po miesiącach
        $monthlyStats = $expenses->groupBy(function ($expense) {
            return $expense->date->format('Y-m');
        })->map(function ($group, $month) {
            $total = $group->sum('amount');
            $count = $group->count();
            $categories = $group->groupBy('category')->map->count();
            return [
                'month' => $month,
                'display' => \Carbon\Carbon::createFromFormat('Y-m', $month)->format('F Y'),
                'total' => $total,
                'count' => $count,
                'categories' => $categories,
            ];
        })->sortBy('month', SORT_REGULAR, true); // Sortuj malejąco (najnowsze pierwsze)

        return view('expenses.index', [
            'expenses' => $expenses,
            'totalAmount' => $totalAmount,
            'monthlyStats' => $monthlyStats,
            'sortBy' => $sortBy,
            'sortOrder' => $sortOrder,
        ]);
    }

    /**
     * Pokazuje formularz do tworzenia nowego wydatku.
     */
    public function create(): View
    {
        $categories = ['Jedzenie', 'Paliwo', 'Mieszkanie', 'Rachunki', 'Rozrywka', 'Inne'];
        return view('expenses.create', compact('categories'));
    }

    /**
     * Zapisuje nowy wydatek w bazie danych.
     */
    public function store(Request $request): RedirectResponse
    {
        // 1. Walidacja
        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0.01',
            'category' => 'required|string|max:50',
            'date' => 'required|date',
        ]);
        
        // 2. Automatyczne przypisanie user_id
        $validated['user_id'] = Auth::id();
        Expense::create($validated);

        return redirect()->route('expenses.index')->with('success', 'Wydatek został dodany!');
    }

    /**
     * Wyświetla formularz do edycji istniejącego wydatku.
     * Zabezpieczenie: Sprawdza, czy wydatek należy do zalogowanego użytkownika.
     */
    public function edit(Expense $expense): View
    {
        if ($expense->user_id !== Auth::id()) {
            abort(403, 'Nie masz uprawnień do edycji tego wydatku.');
        }

        $categories = ['Jedzenie', 'Paliwo', 'Mieszkanie', 'Rachunki', 'Rozrywka', 'Inne'];
        return view('expenses.edit', compact('expense', 'categories'));
    }

    /**
     * Aktualizuje wydatek w bazie danych.
     */
    public function update(Request $request, Expense $expense): RedirectResponse
    {
        if ($expense->user_id !== Auth::id()) {
            abort(403, 'Nie masz uprawnień do edycji tego wydatku.');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:100',
            'amount' => 'required|numeric|min:0.01',
            'category' => 'required|string|max:50',
            'date' => 'required|date',
        ]);

        $expense->update($validated);

        return redirect()->route('expenses.index')->with('success', 'Wydatek został zaktualizowany.');
    }

    /**
     * Usuwa wydatek z bazy danych.
     */
    public function destroy(Expense $expense): RedirectResponse
    {
        if ($expense->user_id !== Auth::id()) {
            abort(403, 'Nie masz uprawnień do usunięcia tego wydatku.');
        }

        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Wydatek został usunięty.');
    }
}
