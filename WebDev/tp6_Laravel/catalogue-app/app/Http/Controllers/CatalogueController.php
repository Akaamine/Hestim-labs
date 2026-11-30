<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogueController extends Controller
{
    public function accueil() {
        $titre = "Catalogue informatique";
        $ecole = "Hestim";
        $formation = "3III1";
        $annee = "2026/2027";

        return view('accueil', [
            'titre' => $titre,
            'ecole' => $ecole,
            'formation' => $formation,
            'annee' => $annee
        ]);
    }

    public function produits() {
        $produits = [
            [
                'id' => 1,
                'nom' => 'Ordinateur portable',
                'prix' => 8500,
                'stock' => 10,
                'categorie' => 'Informatique',
                'description' => 'Ordinateur portable puissant pour le travail et les jeux.'
            ],
            [
                'id' => 2,
                'nom' => 'Souris sans fil',
                'prix' => 150,
                'stock' => 25,
                'categorie' => 'Accessoires',
                'description' => 'Souris ergonomique sans fil avec une longue durée de vie'
            ],
            [
                'id' => 3,
                'nom' => 'Clavier mécanique',
                'prix' => 450,
                'stock' => 0,
                'categorie' => 'Accessoires',
                'description' => 'Clavier mécanique rétroéclairé pour une expérience de frappe optimale'
            ],
            [
                'id' => 4,
                'nom' => 'Ecran 24 pouces',
                'prix' => 1800,
                'stock' => 8,
                'categorie' => 'Informatique',
                'description' => 'Ecran Full HD de 24 pouces avec des couleurs vives'
            ],
            [
                'id' => 5,
                'nom' => 'Casque audio',
                'prix' => 300,
                'stock' => 15,
                'categorie' => 'Accessoires',
                'description' => 'Casque audio confortable avec un son de haute qualité'
            ],
            [
                'id' => 6,
                'nom' => 'Disque dur externe',
                'prix' => 600,
                'stock' => 5,
                'categorie' => 'Informatique',
                'description' => 'Disque dur externe portable avec une grande capacité de stockage'
            ]
        ];

        return view('produits', ['produits' => $produits]);
    }

    public function detail($id) {
        $produits = [
            1 => [
                'nom' => 'Ordinateur portable',
                'prix' => 8500,
                'stock' => 10,
                'categorie' => 'Informatique',
                'description' => 'Ordinateur portable puissant pour le travail et les jeux.'
            ],
            2 => [
                'nom' => 'Souris sans fil',
                'prix' => 150,
                'stock' => 25,
                'categorie' => 'Accessoires',
                'description' => 'Souris ergonomique sans fil avec une longue durée de vie'
            ],
            3 => [
                'nom' => 'Clavier mécanique',
                'prix' => 450,
                'stock' => 0,
                'categorie' => 'Accessoires',
                'description' => 'Clavier mécanique rétroéclairé pour une expérience de frappe optimale'
            ],
            4 => [
                'nom' => 'Ecran 24 pouces',
                'prix' => 1800,
                'stock' => 8,
                'categorie' => 'Informatique',
                'description' => 'Ecran Full HD de 24 pouces avec des couleurs vives'
            ],
            5 => [
                'nom' => 'Casque audio',
                'prix' => 300,
                'stock' => 15,
                'categorie' => 'Accessoires',
                'description' => 'Casque audio confortable avec un son de haute qualité'
            ],
            6 => [
                'nom' => 'Disque dur externe',
                'prix' => 600,
                'stock' => 5,
                'categorie' => 'Informatique',
                'description' => 'Disque dur externe portable avec une grande capacité de stockage'
            ]
        ];

        if (!isset($produits[$id])) {
            abort(404);
        }

        return view('detail', ['produit' => $produits[$id]]);
    }

    public function apropos() {
        return view('apropos');
    }
}
