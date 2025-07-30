<?php

// app/Models/CompletedContact.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompletedContact extends Model
{
    use HasFactory;

    protected $table = 'completed_contacts'; // Specify the table name
    protected $fillable = ['name', 'email', 'number', 'city', 'message', 'reason', 'completed_at'];
}