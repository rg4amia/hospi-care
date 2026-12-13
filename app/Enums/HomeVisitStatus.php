<?php

namespace App\Enums;

enum HomeVisitStatus: string
{
    case Programmee = 'Programmée';
    case Confirmee = 'Confirmée';
    case Effectuee = 'Effectuée';
    case Annulee = 'Annulée';
}
