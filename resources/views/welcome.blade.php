@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<div class="jumbotron bg-light p-5 rounded-lg m-0 mb-4">
    <h1 class="display-4">📚 Biblio-Tech</h1>
    <p class="lead">Système de Gestion de Bibliothèque Universitaire</p>
    <hr class="my-4">
    <p>Bienvenue dans l'application de gestion de bibliothèque. Gérez facilement les livres, les étudiants et les emprunts.</p>
</div>

<div class="row mt-5">
    <div class="col-md-4">
        <div class="card h-100 text-center">
            <div class="card-body">
                <h5 class="card-title">📚 Livres</h5>
                <p class="card-text">Gérez le catalogue de livres</p>
                <a href="{{ route('books.index') }}" class="btn btn-primary">Aller aux Livres</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 text-center">
            <div class="card-body">
                <h5 class="card-title">👥 Étudiants</h5>
                <p class="card-text">Gérez les adhérents de la bibliothèque</p>
                <a href="{{ route('students.index') }}" class="btn btn-primary">Aller aux Étudiants</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 text-center">
            <div class="card-body">
                <h5 class="card-title">📖 Emprunts</h5>
                <p class="card-text">Suivez les emprunts et les retours</p>
                <a href="{{ route('loans.index') }}" class="btn btn-primary">Aller aux Emprunts</a>
            </div>
        </div>
    </div>
</div>
@endsection
