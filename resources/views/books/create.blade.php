@extends('layouts.app')

@section('title', 'Ajouter un Livre')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1>📚 Ajouter un Nouveau Livre</h1>

        <div class="card mt-4">
            <div class="card-body">
                <form action="{{ route('books.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="title" class="form-label">Titre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title') }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="author" class="form-label">Auteur <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('author') is-invalid @enderror" 
                               id="author" name="author" value="{{ old('author') }}" required>
                        @error('author')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="genre" class="form-label">Genre <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('genre') is-invalid @enderror" 
                               id="genre" name="genre" value="{{ old('genre') }}" required>
                        @error('genre')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="publication_year" class="form-label">Année de Publication <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('publication_year') is-invalid @enderror" 
                               id="publication_year" name="publication_year" value="{{ old('publication_year') }}" 
                               min="1000" max="{{ date('Y') }}" required>
                        @error('publication_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">✓ Ajouter le Livre</button>
                        <a href="{{ route('books.index') }}" class="btn btn-secondary">Annuler</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
