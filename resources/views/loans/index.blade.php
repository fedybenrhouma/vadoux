@extends('layouts.app')

@section('title', 'Liste des Emprunts')

@section('content')
<div class="row mb-3">
    <div class="col">
        <h1>📖 Gestion des Emprunts</h1>
    </div>
    <div class="col-md-auto">
        <a href="{{ route('loans.create') }}" class="btn btn-primary">+ Nouvel Emprunt</a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Étudiant</th>
                    <th>Livre</th>
                    <th>Date d'Emprunt</th>
                    <th>Date de Retour</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                    <tr>
                        <td><strong>{{ $loan->student->name }}</strong></td>
                        <td>{{ $loan->book->title }}</td>
                        <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                        <td>
                            @if ($loan->return_date)
                                {{ $loan->return_date->format('d/m/Y') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if ($loan->return_date)
                                <span class="badge bg-success">✓ Retourné</span>
                            @else
                                <span class="badge bg-warning">En Cours</span>
                            @endif
                        </td>
                        <td>
                            @if (!$loan->return_date)
                                <form action="{{ route('loans.return', $loan) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Confirmer le retour du livre ?')">Restituer</button>
                                </form>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Aucun emprunt trouvé. <a href="{{ route('loans.create') }}">Créer le premier emprunt</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    {{ $loans->links() }}
</div>
@endsection
