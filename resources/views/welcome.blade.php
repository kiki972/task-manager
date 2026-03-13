@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
<div class="text-center">
    <h1 class="display-4 mb-4">Bienvenue sur Task Manager</h1>
    <p class="lead mb-4">Gérez vos projets et tâches facilement avec notre outil collaboratif</p>
    
    @guest
        <div class="mt-4">
            <a href="{{ route('register') }}" class="btn btn-primary btn-lg me-2">
                <i class="bi bi-person-plus"></i> Commencer
            </a>
            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg">
                <i class="bi bi-box-arrow-in-right"></i> Se connecter
            </a>
        </div>
    @endguest

    <div class="row mt-5">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-folder-plus display-1 text-primary"></i>
                    <h3>Créez des projets</h3>
                    <p>Organisez votre travail en créant des projets personnalisés</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-kanban display-1 text-primary"></i>
                    <h3>Gérez vos tâches</h3>
                    <p>Visualisez et organisez vos tâches avec des tableaux Kanban</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <i class="bi bi-people display-1 text-primary"></i>
                    <h3>Collaborez</h3>
                    <p>Assignez des tâches et commentez pour une meilleure collaboration</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection