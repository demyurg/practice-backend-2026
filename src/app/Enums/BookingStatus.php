<?php

namespace App\Enums;

enum BookingStatus: string
{
    case BOOKED = 'booked';
    case CANCELLED = 'cancelled';
}

