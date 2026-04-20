<?php

namespace App\DataFixtures;

use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use App\Entity\Projet;
use App\Entity\Tache;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // Inside AppFixtures.php
        $projet = new Projet();
        $projet->setNom('Examen Symfony');
        $projet->setDescription('Développement d’un planificateur');
        $projet->setDate(new \DateTime()); // Changed from setDateCreation to setDate
        $manager->persist($projet);

        $tache1 = new Tache();
        $tache1->setTitre('Tâche Terminée');
        $tache1->setStatut('done');
        $tache1->setLien('http://example.com'); // ADD THIS LINE
        $tache1->setRelation($projet);
        $manager->persist($tache1);

        $tache2 = new Tache();
        $tache2->setTitre('Tâche en cours');
        $tache2->setStatut('todo');
        $tache2->setLien('http://example.com'); // ADD THIS LINE
        $tache2->setRelation($projet);
        $manager->persist($tache2);

        $manager->flush();
    }
}