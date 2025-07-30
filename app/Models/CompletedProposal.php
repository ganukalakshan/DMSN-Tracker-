<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompletedProposal extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'number', 'email', 'district', 'address', 'reason'];
}