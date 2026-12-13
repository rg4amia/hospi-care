<?php

namespace App\Enums;

enum AppointmentStatus: string
{
    case EnAttente = 'En attente';
    case Confirme = 'Confirmé';
    case Reprogramme = 'Reprogrammé';
    case Annule = 'Annulé';
    case Termine = 'Terminée';
}
