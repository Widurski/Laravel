@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-12">
            <h1>Moje wydatki</h1>
            <hr>
            
            <div class="mb-3">
                <a href="{{ route('expenses.create') }}" class="btn btn-primary">
                    Dodaj nowy wydatek
                </a>
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if ($expenses = auth()->user()->expenses()->paginate(10))
                @if ($expenses->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Lp.</th>
                                    <th>Nazwa</th>
                                    <th>Kategoria</th>
                                    <th>Kwota</th>
                                    <th>Data</th>
                                    <th>Akcje</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($expenses as $key => $expense)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $expense->title }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ $expense->category }}</span>
                                        </td>
                                        <td>
                                            <strong class="text-danger">
                                                {{ number_format($expense->amount, 2, ',', ' ') }} PLN
                                            </strong>
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($expense->date)->format('d.m.Y') }}</td>
                                        <td>
                                            <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-warning">
                                                Edytuj
                                            </a>
                                            <form action="{{ route('expenses.destroy', $expense) }}" method="POST" style="display:inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Jesteś pewny?')">
                                                    Usuń
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginacja -->
                    {{ $expenses->links() }}

                    <!-- Podsumowanie -->
                    <div class="card mt-4">
                        <div class="card-body">
                            <h5 class="card-title">Podsumowanie</h5>
                            <p class="card-text">
                                <strong>Łączna suma wydatków:</strong> 
                                <span class="text-danger fs-5">
                                    {{ number_format(auth()->user()->expenses()->sum('amount'), 2, ',', ' ') }} PLN
                                </span>
                            </p>
                        </div>
                    </div>
                @else
                    <div class="alert alert-info">
                        <h4>Brak wydatków</h4>
                        <p>Nie dodałeś jeszcze żadnych wydatków. Kliknij przycisk poniżej, aby dodać pierwszy wydatek!</p>
                        <a href="{{ route('expenses.create') }}" class="btn btn-primary">+ Dodaj wydatek</a>
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
