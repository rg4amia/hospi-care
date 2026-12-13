<?php

namespace App\Enums;

enum PrescriptionStatus: string
{
    case Validee = 'Validée';
    case ADélivrer = 'À délivrer';
    case Delivree = 'Délivrée';
}
