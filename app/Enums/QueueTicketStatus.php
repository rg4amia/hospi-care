<?php

namespace App\Enums;

enum QueueTicketStatus: string
{
    case EnAttente = 'En attente';
    case Appelle = 'Appelé';
    case EnCours = 'En cours';
    case Termine = 'Terminée';
    case Annule = 'Annulé';
}
