@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <div class="hero-section">
        <div class="container">
            <h1>Witaj w Budżecie Domowym!</h1>
            <p>Prosta i intuicyjna aplikacja do zarządzania swoimi wydatkami</p>
            
            @auth
                <a href="{{ route('expenses.index') }}" class="btn btn-light btn-lg">
                    Przejdź do Moich Wydatków
                </a>
                <a href="{{ route('expenses.create') }}" class="btn btn-outline-light btn-lg">
                    Dodaj Nowy Wydatek
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-light btn-lg">
                    Zaloguj się
                </a>
                <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">
                    Zarejestruj się
                </a>
            @endauth
        </div>
    </div>

    <!-- Security Section for Guests -->
    @if(!Auth::check())
        <div class="container mt-5 mb-5">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="security-card">
                        <div class="security-icon">🔐</div>
                        <h2 class="text-center mb-4" style="color: #0066cc; font-family: 'MS Sans Serif', Arial; font-weight: bold;">Bezpieczeństwo i Prywatność</h2>
                        <div class="security-content">
                            <h4>Zasady Bezpieczeństwa Budżetu Domowego</h4>
                            <ul style="font-size: 14px; line-height: 1.8;">
                                <li><strong>Szyfrowanie Danych:</strong> Wszystkie Twoje dane finansowe są przechowywane w bezpiecznej bazie danych</li>
                                <li><strong>Prywatny Dostęp:</strong> Tylko Ty możesz się zalogować na swoje konto - nikt inny nie ma dostępu do Twoich wydatków</li>
                                <li><strong>Brak Udostępniania:</strong> Nigdy nie udostępniamy Twoich informacji osobistych osobom trzecim</li>
                                <li><strong>Bezpieczne Hasło:</strong> Twoje hasło jest hashowane i przechowywane bezpiecznie</li>
                                <li><strong>HTTPS:</strong> Całą komunikację chronimy za pomocą szyfrowania transportu</li>
                                <li><strong>Kontrola Dostępu:</strong> Każda operacja na Twoim koncie wymaga uwierzytelnienia</li>
                            </ul>
                            <p class="mt-4" style="font-size: 13px; color: #333;">
                                Budżet Domowy jest zaprojektowany z myślą o Twojej prywatności. Twoje dane finansowe pozostają wyłącznie Twoje i są chronione najwyższymi standardami bezpieczeństwa.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Features Section for Authenticated Users -->
        <div class="container mt-5 mb-5">
            <h2 class="text-center mb-5" style="color: #0066cc; font-family: 'MS Sans Serif', Arial; font-weight: bold;">Twoje Narzędzia</h2>
            <div class="row">
                <div class="col-md-6 mb-4">
                    <a href="{{ route('expenses.index') }}" class="feature-card-link">
                        <div class="feature-card">
                            <div class="feature-icon">1</div>
                            <div class="feature-title">Śledzenie wydatków</div>
                            <div class="feature-desc">Rejestruj i zarządzaj wszystkimi swoimi wydatkami w jednym miejscu. Przeglądaj historię, edytuj i usuwaj wpisy.</div>
                        </div>
                    </a>
                </div>
                <div class="col-md-6 mb-4">
                    <a href="{{ route('expenses.index') }}" class="feature-card-link">
                        <div class="feature-card">
                            <div class="feature-icon">2</div>
                            <div class="feature-title">Analiza budżetu</div>
                            <div class="feature-desc">Analizuj swoje wydatki, przeglądaj kategorie wydatków i planuj swój budżet na przyszłość.</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Statistics Section -->
        <div class="container mb-5">
            <h2 class="mb-4" style="color: #0066cc; font-family: 'MS Sans Serif', Arial; font-weight: bold;">Statystyki</h2>
            <div class="row">
                <!-- Current Month Stats -->
                <div class="col-md-4 mb-4">
                    <div class="stat-card">
                        <div class="stat-label">Wydatki w tym miesiącu</div>
                        <div class="stat-value">{{ number_format($currentMonthExpenses, 2, ',', ' ') }} PLN</div>
                        <div class="stat-count">{{ $currentMonthCount }} wpisów</div>
                    </div>
                </div>
                <!-- Average Forecast -->
                <div class="col-md-4 mb-4">
                    <div class="stat-card">
                        <div class="stat-label">Średnia z 3 miesięcy</div>
                        <div class="stat-value">{{ number_format($avgExpenses, 2, ',', ' ') }} PLN</div>
                        <div class="stat-count">Przewidywany budżet</div>
                    </div>
                </div>
                <!-- All Time Total -->
                <div class="col-md-4 mb-4">
                    <div class="stat-card">
                        <div class="stat-label">Całkowite wydatki</div>
                        <div class="stat-value">{{ number_format($totalAmount, 2, ',', ' ') }} PLN</div>
                        <div class="stat-count">Ogółem</div>
                    </div>
                </div>
            </div>

            <!-- Trend Chart -->
            <div class="trend-card">
                <h3 class="trend-title">Trend 3-miesięczny</h3>
                <div class="trend-container">
                    @foreach($threeMonthsTrend as $trend)
                        <div class="trend-item">
                            <div class="trend-bar-container">
                                @php
                                    $maxAmount = max(array_column($threeMonthsTrend, 'amount')) ?: 1;
                                    $barHeight = ($trend['amount'] / $maxAmount) * 100;
                                @endphp
                                <div class="trend-bar" style="height: {{ $barHeight }}%;"></div>
                            </div>
                            <div class="trend-month">{{ $trend['month'] }}</div>
                            <div class="trend-amount">{{ number_format($trend['amount'], 2, ',', ' ') }} PLN</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Recent Expenses Summary -->
        <div class="container mb-5">
            <h2 class="mb-4">Podsumowanie Wydatków</h2>
            
            @if($expenses->count() > 0)
                <div class="card">
                    <div class="card-header">
                        <strong>Twoje ostatnie wpisy</strong>
                    </div>
                    <div class="card-body">
                        <p>Łączna suma wydatków: <strong class="text-danger">{{ number_format($totalAmount, 2, ',', ' ') }} PLN</strong></p>
                        <p>Liczba wpisów: <strong>{{ $expenses->count() }}</strong></p>
                        <a href="{{ route('expenses.index') }}" class="btn btn-primary">Zobacz wszystkie</a>
                    </div>
                </div>
            @else
                <div class="alert alert-info">
                    <h4>Nie masz jeszcze żadnych wydatków!</h4>
                    <p>Zacznij dodawać swoje wydatki, aby śledzić swój budżet.</p>
                    <a href="{{ route('expenses.create') }}" class="btn btn-primary btn-sm">Dodaj pierwszy wydatek</a>
                </div>
            @endif
        </div>
    @endif
@endsection
