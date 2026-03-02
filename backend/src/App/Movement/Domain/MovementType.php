<?php

namespace App\Movement\Domain;

enum MovementType: string
{
    case ENTRADA = 'entrada';
    case SAIDA = 'saida';
}
