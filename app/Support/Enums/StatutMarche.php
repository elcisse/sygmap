<?php

namespace App\Support\Enums;

enum StatutMarche: string
{
    case BROUILLON = 'brouillon';
    case EN_COURS = 'en_cours';
    case ATTRIBUE = 'attribue';
    case CLOTURE = 'cloture';
}
