@extends('layouts.app')

@section('title', 'Détail du produit')

@section('content')
    <h2>{{ $produit['nom'] }}</h2>

    <p>Prix : {{ $produit['prix'] }} MAD</p>

    <p>Stock : {{ $produit['stock'] }}</p>

    <p>Catégorie : {{ $produit['categorie'] }}</p>

    <p>Description : {{ $produit['description'] }}</p>

    <a href="{{ route('produits.index') }}">Retour au catalogue</a>
@endsection