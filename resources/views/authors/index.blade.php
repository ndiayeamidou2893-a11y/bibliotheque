@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Liste des Auteurs</h2>
        <p class="text-muted mb-0">Gérez l'ensemble des auteurs enregistrés dans la bibliothèque.</p>
    </div>
    <a href="{{ route('authors.create') }}" class="btn btn-primary">+ Nouvel Auteur</a>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-dark">
                    <tr>
                        <th class="py-3 ps-3">#ID</th>
                        <th class="py-3">PRÉNOM</th>
                        <th class="py-3">NOM</th>
                        <th class="py-3">NATIONALITÉ</th>
                        <th class="py-3 text-end pe-3">ACTIONS</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($authors as $author)
                        <tr>
                            <td class="ps-3 fw-bold">#{{ $author->id }}</td>
                            <td>{{ $author->first_name }}</td>
                            <td>{{ $author->last_name }}</td>
                            <td>
                                <span class="badge bg-secondary">{{ $author->nationality ?? 'Non spécifiée' }}</span>
                            </td>
                            <td class="text-end pe-3">
                                <!-- Bouton Modifier -->
                                <a href="{{ route('authors.edit', $author->id) }}" class="btn btn-sm btn-outline-warning me-1">Modifier</a>
                                
                                <!-- Formulaire de Suppression -->
                                <form action="{{ route('authors.destroy', $author->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet auteur ?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <p class="mb-2">Aucun auteur trouvé.</p>
                                <a href="{{ route('authors.create') }}" class="btn btn-sm btn-primary">Ajouter le premier auteur</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection