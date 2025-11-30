@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow mb-4">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="card-title mb-0">Suma wydatków (ostatnie 30 dni):</h5>
                        <p class="card-text mb-0">
                            <span class="h4 text-danger">{{ number_format($totalAmount, 2, ',', ' ') }} PLN</span>
                        </p>
                    </div>
                    <a href="{{ route('expenses.create') }}" class="btn btn-primary">
                        Dodaj nowy wydatek
                    </a>
                </div>
            </div>

            <!-- Monthly Statistics Section -->
            @if ($monthlyStats->isNotEmpty())
                <div class="mb-4">
                    <h5 class="mb-3" style="color: #0066cc; font-family: 'MS Sans Serif', Arial; font-weight: bold;">Statystyki wydatków po miesiącach</h5>
                    <div class="row">
                        @foreach ($monthlyStats as $stat)
                            <div class="col-md-4 mb-3">
                                <div class="monthly-stat-card">
                                    <div class="stat-month">{{ $stat['display'] }}</div>
                                    <div class="stat-total">{{ number_format($stat['total'], 2, ',', ' ') }} PLN</div>
                                    <div class="stat-info">
                                        <span class="stat-count">{{ $stat['count'] }} wpisów</span>
                                        <span class="stat-categories">{{ count($stat['categories']) }} kategorii</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($expenses->isEmpty())
                <div class="alert alert-info">
                    Nie masz jeszcze żadnych wpisów wydatków. Kliknij przycisk powyżej, aby dodać pierwszy wydatek!
                </div>
            @else
                <div class="card shadow">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>
                                        <a href="{{ route('expenses.index', ['sort_by' => 'title', 'sort_order' => $sortOrder === 'asc' && $sortBy === 'title' ? 'desc' : 'asc']) }}" style="color: inherit; text-decoration: none;">
                                            Tytuł @if($sortBy === 'title') {{ $sortOrder === 'asc' ? '▲' : '▼' }} @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('expenses.index', ['sort_by' => 'amount', 'sort_order' => $sortOrder === 'asc' && $sortBy === 'amount' ? 'desc' : 'asc']) }}" style="color: inherit; text-decoration: none;">
                                            Kwota @if($sortBy === 'amount') {{ $sortOrder === 'asc' ? '▲' : '▼' }} @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('expenses.index', ['sort_by' => 'category', 'sort_order' => $sortOrder === 'asc' && $sortBy === 'category' ? 'desc' : 'asc']) }}" style="color: inherit; text-decoration: none;">
                                            Kategoria @if($sortBy === 'category') {{ $sortOrder === 'asc' ? '▲' : '▼' }} @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('expenses.index', ['sort_by' => 'date', 'sort_order' => $sortOrder === 'asc' && $sortBy === 'date' ? 'desc' : 'asc']) }}" style="color: inherit; text-decoration: none;">
                                            Data @if($sortBy === 'date') {{ $sortOrder === 'asc' ? '▲' : '▼' }} @endif
                                        </a>
                                    </th>
                                    <th>Akcje</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($expenses as $expense)
                                    <tr>
                                        <td>{{ $expense->title }}</td>
                                        <td>
                                            <span class="text-danger fw-bold">{{ number_format($expense->amount, 2, ',', ' ') }} PLN</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">{{ $expense->category }}</span>
                                        </td>
                                        <td>{{ $expense->date }}</td>
                                        <td>
                                            <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-warning">
                                                Edytuj
                                            </a>
                                            <form action="{{ route('expenses.destroy', $expense) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Czy na pewno chcesz usunąć ten wydatek?');">
                                                    Usuń
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection