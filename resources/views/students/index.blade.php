@extends('layouts.app')

@section('title', 'Liste des Étudiants')

@section('content')
<div class="row mb-3">
    <div class="col">
        <h1>👥 Gestion des Étudiants</h1>
    </div>
    <div class="col-md-auto">
        <a href="{{ route('students.create') }}" class="btn btn-primary">+ Ajouter un Étudiant</a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-striped table-hover mb-0">
            <thead class="table-dark">
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Date d'Inscription</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td><strong>{{ $student->name }}</strong></td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->created_at->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info">Voir Détails</a>
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning">Modifier</a>
                            <form action="{{ route('students.destroy', $student) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">
                            Aucun étudiant trouvé. <a href="{{ route('students.create') }}">Ajouter le premier étudiant</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Pagination -->
<div class="d-flex justify-content-center mt-4">
    {{ $students->links() }}
</div>
@endsection
