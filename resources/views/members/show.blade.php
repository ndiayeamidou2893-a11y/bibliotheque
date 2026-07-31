@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Détails du membre : {{ $member->first_name }} {{ $member->last_name }}</h2>

    <div class="card mb-4 mt-3">
        <div class="card-body">
            <p><strong>Prénom :</strong> {{ $member->first_name }}</p>
            <p><strong>Nom :</strong> {{ $member->last_name }}</p>
            <p><strong>Email :</strong> {{ $member->email }}</p>
            <p><strong>Téléphone :</strong> {{ $member->phone ?? 'Non renseigné' }}</p>
        </div>
    </div>

    <h4>Emprunts de ce membre</h4>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Livre</th>
                <th>Date d'emprunt</th>
                <th>Date de retour</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            @forelse($member->loans ?? [] as $loan)
                <tr>
                    <td>{{ $loan->book->title ?? 'Livre inconnu' }}</td>
                    <td>{{ $loan->loan_date }}</td>
                    <td>{{ $loan->return_date ?? 'En cours' }}</td>
                    <td>{{ $loan->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">Ce membre n'a aucun emprunt pour le moment.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <a href="{{ route('members.index') }}" class="btn btn-secondary">Retour à la liste</a>
</div>
@endsection