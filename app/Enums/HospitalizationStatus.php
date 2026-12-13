<?php

namespace App\Enums;

enum HospitalizationStatus: string
{
    case EnCours = 'En cours';
    case Terminee = 'Terminée';
    case Annulee = 'Annulée';
}
