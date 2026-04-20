<?php

namespace App\Service;

use App\Entity\Projet;

class ProjectProgressService
{

    // src/Service/ProjectProgressService.php
    public function calculateProgress(Projet $projet): float
    {
        $taches = $projet->getTaches();
        $total = count($taches);

        if ($total === 0) {
            return 0.0;
        }

        $doneCount = 0;
        foreach ($taches as $tache) {
            // Checking against the string 'done' as defined in your Tache entity
            if ((string) $tache->getStatut() === 'done') {
                $doneCount++;
            }
        }

        return ($doneCount / $total) * 100;
    }
}