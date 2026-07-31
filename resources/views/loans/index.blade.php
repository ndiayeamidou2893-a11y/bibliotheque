@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Liste des Emprunts</h2>
        <a href="{{ route('loans.create') }}" class="btn btn-primary">+ Nouvel Emprunt</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Livre</th>
                <th>Membre</th>
                <th>Date d'emprunt</th>
                <th>Date de retour</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($loans as $loan)
                <tr>
                    <td>{{ $loan->id }}</td>
                    <td>{{ $loan->book->title ?? '' }}</td>
                    <td>{{ $loan->member->first_name ?? '' }} {{ $loan->member->last_name ?? '' }}</td>
                    <td>{{ $loan->loan_date }}</td>
                    <td>{{ $loan->return_date ?? 'Non retourné' }}</td>
                    <td>{{ $loan->status }}</td>
                    <td>
                        <a href="{{ route('loans.edit', $loan->id) }}" class="btn btn-sm btn-warning">Modifier</a>
                        <form action="{{ route('loans.destroy', $loan->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Aucun emprunt trouvé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection