@extends('layouts.app')

@section('title', 'Nouvel Emprunt')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1>📖 Enregistrer un Nouvel Emprunt</h1>

        <div class="card mt-4">
            <div class="card-body">
                <form action="{{ route('loans.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="student_id" class="form-label">Étudiant <span class="text-danger">*</span></label>
                        <select class="form-select @error('student_id') is-invalid @enderror" 
                                id="student_id" name="student_id" required>
                            <option value="">-- Sélectionner un étudiant --</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }} ({{ $student->email }})
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="book_id" class="form-label">Livre Disponible <span class="text-danger">*</span></label>
                        <select class="form-select @error('book_id') is-invalid @enderror" 
                                id="book_id" name="book_id" required>
                            <option value="">-- Sélectionner un livre --</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                    {{ $book->title }} ({{ $book->author }})
                                </option>
                            @endforeach
                        </select>
                        @error('book_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="alert alert-info" role="alert">
                        <strong>ℹ️ Info :</strong> Seuls les livres disponibles sont affichés. La disponibilité sera mise à jour automatiquement lors de l'enregistrement de l'emprunt.
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">✓ Enregistrer l'Emprunt</button>
                        <a href="{{ route('loans.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
