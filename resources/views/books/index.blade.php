@extends('layouts.app')

@section('title', 'Liste des Livres')

@section('content')
<div class="row mb-3">
    <div class="col">
        <h1>📚 Catalogue des Livres</h1>
    </div>
    <div class="col-md-auto">
        <a href="{{ route('books.create') }}" class="btn btn-primary">+ Ajouter un Livre</a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Genre</th>
                    <th>Année</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                    <tr>
                        <td><strong>{{ $book->title }}</strong></td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->genre }}</td>
                        <td>{{ $book->publication_year }}</td>
                        <td>
                            @if ($book->is_available)
                                <span class="badge badge-available">✓ Disponible</span>
                            @else
                                <span class="badge badge-borrowed">✗ Emprunté</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning">Modifier</a>
                            <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Aucun livre trouvé. <a href="{{ route('books.create') }}">Ajouter le premier livre</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    {{ $books->links() }}
</div>
@endsection
