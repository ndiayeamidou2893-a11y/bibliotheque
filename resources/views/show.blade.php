@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h2>Détails de l'Auteur</h2>

        <div class="card">
            <div class="card-body">
                <p><strong>ID :</strong> {{ $author->id }}</p>
                <p><strong>Prénom :</strong> {{ $author->first_name }}</p>
                <p><strong>Nom :</strong> {{ $author->last_name }}</p>
                <p><strong>Nationalité :</strong> {{ $author->nationality ?? 'Non renseignée' }}</p>

                <a href="{{ route('authors.index') }}" class="btn btn-secondary">Retour à la liste</a>
                <a href="{{ route('authors.edit', $author->id) }}" class="btn btn-warning">Modifier</a>
            </div>
        </div>
    </div>
</div>
@endsection