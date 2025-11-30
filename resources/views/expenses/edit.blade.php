@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h3 class="mb-0">Edytuj Wydatek</h3>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('expenses.update', $expense) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Tytuł -->
                        <div class="mb-3">
                            <label for="title" class="form-label">Tytuł</label>
                            <input type="text" name="title" id="title"
                                   value="{{ old('title', $expense->title) }}" 
                                   class="form-control @error('title') is-invalid @enderror"
                                   required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Kwota -->
                        <div class="mb-3">
                            <label for="amount" class="form-label">Kwota (PLN)</label>
                            <input type="number" name="amount" id="amount"
                                   step="0.01" min="0.01"
                                   value="{{ old('amount', $expense->amount) }}" 
                                   class="form-control @error('amount') is-invalid @enderror"
                                   required>
                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Kategoria -->
                        <div class="mb-3">
                            <label for="category" class="form-label">Kategoria</label>
                            <select name="category" id="category"
                                    class="form-control @error('category') is-invalid @enderror"
                                    required>
                                <option value="">-- Wybierz kategorię --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $expense->category) === $cat ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Data -->
                        <div class="mb-3">
                            <label for="date" class="form-label">Data</label>
                            <input type="date" name="date" id="date"
                                   value="{{ old('date', $expense->date) }}" 
                                   class="form-control @error('date') is-invalid @enderror"
                                   required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Przyciski -->
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-warning">💾 Aktualizuj wydatek</button>
                            <a href="{{ route('expenses.index') }}" class="btn btn-secondary">Anuluj</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
