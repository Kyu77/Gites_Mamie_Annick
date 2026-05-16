<?php

namespace Database\Seeders;

use App\Models\Gite;
use Illuminate\Database\Seeder;

class GiteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Gite::create([
            'nom' => 'Gîte 6/7 pers. proche du Zoo-Parc Beauval, d\'Amboise et des châteaux de la Loire',
            'slug' => 'gite-6-7-pers-proche-zoo-beauval-amboise-chateaux-loire',
            'description' => 'Au cœur des châteaux de la Loire, notre gîte spacieux restauré, tout équipé, permet d\'accueillir 6/7 personnes. Il dispose de 3 chambres avec chacune une salle d\'eau privative et un petit lit sur le palier plutôt réservé pour un enfant.

Bienvenue dans ce logement 3 étoiles pour une escapade relaxante en pleine nature, dans un cadre paisible, entouré de verdure avec un parking sécurisé.

Situé à Vallières-les-Grandes dans le Loir-et-Cher, à 15 km d\'Amboise. Proche Zoo-Parc de Beauval (25 min), Chaumont-sur-Loire (9 km), Chambord, Blois, Cheverny (20-25 km).

Équipements: cuisine ouverte équipée, lave-linge, sèche-linge, Wi-Fi gratuit, jardin clos, plan d\'eau pour pêche, salon de jardin, plancha.

3 chambres (lit 140 chacune) + lit enfant (90), 3 salles de bain privatives. Possibilité 4ème chambre sur demande.

Chèques vacances ANCV acceptés. Ménage départ obligatoire (80€). Linge en option.',
            'prix_nuit' => 150.00,
            'capacite' => 8,
            'lien_abritel' => 'https://www.abritel.fr/p12345678', // Remplacer par le vrai lien si disponible
            'photos' => [
                'galerie-photos-gite.jpg',
                'longere-en-campagne.jpg',
                'gite-havre-de-paix.jpg',
                'enceinte-hebergement.jpg'
            ],
            'is_active' => true,
        ]);

        Gite::create([
            'nom' => 'Gîte 2 pers. proche du Zoo-Parc Beauval, d\'Amboise, Chenonceau, Chambord',
            'slug' => 'gite-2-pers-proche-zoo-beauval-amboise-chenonceau-chambord',
            'description' => 'Situé au cœur des châteaux de la Loire à Vallières-les-Grandes, ce charmant gîte 3 étoiles rénové et conçu pour 2 personnes offre un cadre paisible en pleine nature. Les chèques vacances ANCV sont acceptés.

Aménagé sur deux niveaux :
- Au rez-de-chaussée : cuisine équipée (four, micro-ondes, plaque induction, lave-vaisselle, etc.)
- À l\'étage : chambre lit double (140), salon confortable, salle d\'eau (douche, WC, sèche-cheveux).

Équipements : Wi-Fi gratuit, lave-linge, sèche-linge, parking sécurisé, propriété clôturée, plan d\'eau pêche, terrain pétanque.

Proche Zoo Beauval (25 min), Chenonceau, Chambord, Cheverny, Amboise, Chaumont-sur-Loire. Idéal pour randonnées et visites culturelles.

Option linge lit/toilette. Possibilité louer autres chambres/longère selon disponibilités.',
            'prix_nuit' => 100.00,
            'capacite' => 2,
            'lien_abritel' => 'https://www.abritel.fr/p87654321', // Remplacer par le vrai lien si disponible
            'photos' => [
                'cuisine-equipee-neuf.jpg',
                'entree-petit-gite.jpg',
                'vue-entree-propriete.jpg'
            ],
            'is_active' => true,
        ]);
    }
}
