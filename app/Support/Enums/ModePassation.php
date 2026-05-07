<?php

namespace App\Support\Enums;

enum ModePassation: string
{
    case APPEL_OFFRES_OUVERT = 'appel_offres_ouvert';
    case APPEL_OFFRES_RESTREINT = 'appel_offres_restreint';
    case ENTENTE_DIRECTE = 'entente_directe';
}
