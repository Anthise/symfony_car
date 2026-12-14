<?php

namespace App\DataFixtures;

use App\Entity\Annnonces;
use App\Entity\Image;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_BE');

        $voitures = [
            'Porsche' => ['911'],
            'Volkswagen' => ['Golf', 'Polo', 'Passat'],
            'Toyota' => ['Yaris', 'Corolla', 'Prius'],
            'Renault' => ['Clio', 'Megane', 'Captur'],
            'Peugeot' => ['208', '308', '3008'],
            'Ford' => ['Fiesta', 'Focus', 'Mustang'],
            'Honda' => ['Civic', 'Jazz', 'CR-V'],
            'Tesla' => ['Model 3', 'Model S', 'Model Y'],
            'Mazda' => ['MX-5', 'CX-5', 'CX-30'],
            'Nissan' => ['Juke', 'Micra', 'Qashqai'],
        ];

        for ($i = 0; $i < 30; $i++) {

            $annonce = new Annnonces();

            $marque = $faker->randomElement(array_keys($voitures));
            $modele = $faker->randomElement($voitures[$marque]);

            $annonce->setMarque($marque);
            $annonce->setModele($modele);

            $annonce->setKilometrage(
                $faker->numberBetween(5000, 200000)
            );

            $annonce->setPrix(
                $faker->numberBetween(5000, 100000)
            );

            $annonce->setNombreProprietaires(
                $faker->numberBetween(1, 4)
            );

            $annonce->setCylindree(
                $faker->numberBetween(1000, 4000)
            );

            $annonce->setPuissance(
                $faker->numberBetween(75, 500)
            );

            $annonce->setCarburant(
                $faker->randomElement([
                    'Essence',
                    'Diesel',
                    'Hybride'
                ])
            );

            $annonce->setAnneMiseEnCirculation(
                $faker->numberBetween(2010, 2026)
            );

            $annonce->setDescription(
                $faker->paragraph(4)
            );

            $brand = strtolower($marque);
            $model = strtolower(str_replace(' ', '-', $modele));

            $annonce->setImage(
                'https://dobbygl.github.io/allbrands-api/v1/images/'
                . $brand . '/'
                . $model . '/medium.webp'
            );

            $annonce->setTransmission(
                $faker->randomElement([
                    'Manuelle',
                    'Automatique'
                ])
            );

            $annonce->setOptions(
                implode("\n", $faker->randomElements([
                    'Climatisation automatique',
                    'Sièges chauffants',
                    'GPS',
                    'Caméra de recul',
                    'Bluetooth',
                    'Régulateur de vitesse',
                    'Toit ouvrant',
                    'Jantes en aluminium'
                ], 4))
            );

            $manager->persist($annonce);

            for ($j = 0; $j < 4; $j++) {

                $image = new Image();

                $image->setUrl(
                    'https://picsum.photos/seed/'
                    . $i . '-' . $j . '/800/500'
                );

                $image->setAnnonce($annonce);

                $manager->persist($image);
            }
        }

        $manager->flush();
    }
}