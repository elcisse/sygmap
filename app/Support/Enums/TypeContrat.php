<?php

namespace App\Support\Enums;

enum TypeContrat: string
{
    case TRAVAUX = 'travaux';
    case FOURNITURES = 'fournitures';
    case SERVICES = 'services';
}
