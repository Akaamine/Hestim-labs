@extends('layouts.app')

@section('title', 'Produits')

@section('content')

    <h1>Catalogue des produits</h1>

    <table border="1" cellpading="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prix</th>
                <th>Stock</th>
                <th>Catégorie</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($produits as $produit)
                <tr>
                    <td>{{ $produit['id'] }}</td>
                    <td>{{ $produit['nom'] }}</td>
                    <td>
                        @if ($produit['prix'] > 5000)
                            Produit cher ({{ $produit['prix'] }} MAD)
                        @else
                            {{ $produit['prix'] }} MAD
                        @endif
                    </td>
                    <td>
                        @if ($produit['stock'] > 0)
                            Disponible ({{ $produit['stock'] }})
                        @else
                            Rupture de stock
                        @endif
                    </td>
                    <td>{{ $produit['categorie'] }}</td>
                    <td><a href="{{ route('produits.detail', ['id' => $produit['id']]) }}">Voir le détail</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>

@endsection