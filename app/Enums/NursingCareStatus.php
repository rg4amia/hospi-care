<?php

namespace App\Enums;

enum NursingCareStatus: string
{
    case Planifiee = 'Planifiée';
    case EnCours = 'En cours';
    case Terminee = 'Terminée';
    case Annulee = 'Annulée';
}
