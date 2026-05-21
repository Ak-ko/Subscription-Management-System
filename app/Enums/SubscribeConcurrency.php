<?php

namespace App\Enums;

enum SubscribeConcurrency: string
{
    case Monthly = 'monthly';
    case Yearly = 'yearly';
    case Onetime = 'onetime';
}
