<?php

namespace App\Enums;

enum TeleconsultationStatus: string
{
    case Planifiee = 'Planifiée';
    case EnCours = 'En cours';
    case Terminee = 'Terminée';
    case Annulee = 'Annulée';
}
