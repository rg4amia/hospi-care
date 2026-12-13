<?php

namespace App\Enums;

enum PatientStatus: string
{
    case Actif = 'Actif';
    case AVerifier = 'À vérifier';
    case Inactif = 'Inactif';
}
