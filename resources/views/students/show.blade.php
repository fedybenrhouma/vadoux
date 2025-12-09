@extends('layouts.app')

@section('title', 'Détails de l\'Étudiant')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>👥 {{ $student->name }}</h1>
            <div>
                <a href="{{ route('students.edit', $student) }}" class="btn btn-warning">Modifier</a>
                <a href="{{ route('students.index') }}" class="btn btn-secondary">Retour</a>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">Email :</dt>
                    <dd class="col-sm-9">{{ $student->email }}</dd>

                    <dt class="col-sm-3">Inscription :</dt>
                    <dd class="col-sm-9">{{ $student->created_at->format('d/m/Y H:i') }}</dd>
                </dl>
            </div>
        </div>

        <h3>📖 Historique des Emprunts</h3>
        <div class="card">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th>Livre</th>
                            <th>Date d'Emprunt</th>
                            <th>Date de Retour</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($student->loans as $loan)
                            <tr>
                                <td><strong>{{ $loan->book->title }}</strong></td>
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
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Cet étudiant n'a pas encore emprunté de livre.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
