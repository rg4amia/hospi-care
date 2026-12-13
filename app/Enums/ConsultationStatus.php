<?php

namespace App\Enums;

enum ConsultationStatus: string
{
    case EnCours = 'En cours';
    case Terminee = 'Terminée';
    case Annulee = 'Annulée';
}
