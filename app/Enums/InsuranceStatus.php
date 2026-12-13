<?php

namespace App\Enums;

enum InsuranceStatus: string
{
    case EnAttente = 'En attente';
    case Validee = 'Validée';
    case Refusee = 'Refusée';
    case Expiree = 'Expirée';
}
