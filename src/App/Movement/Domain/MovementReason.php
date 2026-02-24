<?php

namespace App\Movement\Domain;

enum MovementReason: string
{
    case VENDA = 'venda';
    case REAJUSTE = 'reajuste';
    case REPOSICAO = 'reposicao';
}
