<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

// Trasy publiczne
Route::get('/', function () {
    if (Auth::check()) {
        $user = Auth::user();
        $expenses = $user->expenses()->latest()->take(5)->get();
        $totalAmount = $user->expenses()->sum('amount');
        
        // Statystyki miesiąca (bieżący miesiąc)
        $currentMonthExpenses = $user->expenses()
            ->whereYear('date', \Carbon\Carbon::now()->year)
            ->whereMonth('date', \Carbon\Carbon::now()->month)
            ->sum('amount');
        
        // Dane z ostatnich 3 miesięcy dla trendu
        $threeMonthsTrend = [];
        for ($i = 2; $i >= 0; $i--) {
            $date = \Carbon\Carbon::now()->subMonths($i);
            $amount = $user->expenses()
                ->whereYear('date', $date->year)
                ->whereMonth('date', $date->month)
                ->sum('amount');
            $threeMonthsTrend[] = [
                'month' => $date->format('M Y'),
                'amount' => $amount
            ];
        }
        
        // Prognoza wydatków (średnia z 3 miesięcy)
        $avgExpenses = count($threeMonthsTrend) > 0 
            ? array_sum(array_column($threeMonthsTrend, 'amount')) / count($threeMonthsTrend)
            : 0;
        
        // Wydatki w bieżącym miesiącu do teraz
        $currentMonthCount = $user->expenses()
            ->whereYear('date', \Carbon\Carbon::now()->year)
            ->whereMonth('date', \Carbon\Carbon::now()->month)
            ->count();
        
        return view('welcome', compact('expenses', 'totalAmount', 'currentMonthExpenses', 'threeMonthsTrend', 'avgExpenses', 'currentMonthCount'));
    }
    return view('welcome');
})->name('home');

// Routy autentykacji
Route::middleware('guest')->group(function () {
    // Strona logowania
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');
    
    Route::post('/login', function () {
        $credentials = request()->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        
        if (\Auth::attempt($credentials)) {
            request()->session()->regenerate();
            return redirect()->intended('/dashboard');
        }
        
        return back()->withErrors(['email' => 'Podane dane logowania są niepoprawne.']);
    });
    
    // Strona rejestracji
    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');
    
    Route::post('/register', function () {
        $validated = request()->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed'
        ]);
        
        $user = \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => \Hash::make($validated['password'])
        ]);
        
        \Auth::login($user);
        return redirect('/dashboard');
    });
});

// Wylogowanie (dla zalogowanych użytkowników)
Route::post('/logout', function () {
    \Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/');
})->name('logout')->middleware('auth');

// Grupa tras chroniona przez middleware 'auth' (tylko dla zalogowanych)
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Trasy zasobów dla Wydatków (CRUD)
    Route::resource('expenses', App\Http\Controllers\ExpenseController::class);
});