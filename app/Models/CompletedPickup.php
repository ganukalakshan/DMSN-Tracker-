<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class CompletedPickup extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'number',
        'email',
        'address',
        'recName',
        'recNumber',
        'recEmail',
        'recAddress',
        'pDate',
        'payment',
        'vehicle',
        'pDescription',
        'pAddress',
        'pSpectial',
        'note',
        'reason',
    ];
}