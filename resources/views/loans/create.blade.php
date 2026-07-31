@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Enregistrer un nouvel emprunt</h2>

    <form action="{{ route('loans.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="book_id" class="form-label">Livre</label>
            <select class="form-control" id="book_id" name="book_id" required>
                <option value="">Sélectionner un livre</option>
                @foreach($books as $book)
                    <option value="{{ $book->id }}">{{ $book->title }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="member_id" class="form-label">Membre</label>
            <select class="form-control" id="member_id" name="member_id" required>
                <option value="">Sélectionner un membre</option>
                @foreach($members as $member)
                    <option value="{{ $member->id }}">{{ $member->first_name }} {{ $member->last_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="loan_date" class="form-label">Date d'emprunt</label>
            <input type="date" class="form-control" id="loan_date" name="loan_date" required>
        </div>

        <div class="mb-3">
            <label for="return_date" class="form-label">Date de retour (optionnelle)</label>
            <input type="date" class="form-control" id="return_date" name="return_date">
        </div>

        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="{{ route('loans.index') }}" class="btn btn-secondary">Retour</a>
    </form>
</div>
@endsection