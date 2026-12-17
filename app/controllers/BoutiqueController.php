<?php
/** Contrôleur des pages publiques de la boutique. */
class BoutiqueController
{
    public static function enregistrerRoutes(): void
    {
        Flight::route('/', [self::class, 'accueil']);
        Flight::route('/produits', [self::class, 'produits']);
        Flight::route('/categorie/@id:[0-9]+', [self::class, 'categorie']);
        Flight::route('/produit/@id:[0-9]+', [self::class, 'produit']);
    }

    public static function accueil(): void
    {
        $nouveautes = [];
        foreach (liste_categories() as $categorie) {
            $nouveautes[$categorie['id']] = derniers_produits((int) $categorie['id'], 3);
        }

        page('home', ['titre' => 'Accueil', 'nouveautes' => $nouveautes]);
    }

    public static function produits(): void
    {
        page('produits', [
            'titre' => 'Tous les produits',
            'produits' => tous_les_produits(),
            'active' => null,
        ]);
    }

    public static function categorie(string $id): void
    {
        $idCategorie = (int) $id;
        $categorie = trouver_categorie($idCategorie);
        if (!$categorie) {
            Flight::notFound();
            return;
        }

        page('produits', [
            'titre' => $categorie['nom'],
            'produits' => produits_par_categorie($idCategorie),
            'active' => $idCategorie,
        ]);
    }

    public static function produit(string $id): void
    {
        $idProduit = (int) $id;
        $produit = fiche_produit($idProduit);
        if (!$produit) {
            Flight::notFound();
            return;
        }

        page('fiche', [
            'titre' => $produit['nom'],
            'produit' => $produit,
            'autres' => produits_similaires($idProduit, (int) $produit['categorie_id'], 3),
        ]);
    }
}
