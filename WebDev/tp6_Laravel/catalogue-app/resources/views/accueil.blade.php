@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <h2>{{ $titre }}</h2>

    <p>Ecole : {{ $ecole }}</p>

    <p>Formation : {{ $formation }} - {{ $annee }}</p>

    <a href="/produits">Consulter les produits</a>

    </body>

    </html>

@endsection