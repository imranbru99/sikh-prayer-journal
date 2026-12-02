<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArdasPage extends Model
{
    protected $table = 'ardas_pages';

    protected $fillable = ['page_title', 'offered_on', 'included_name', 'private', 'at_gurdwara', 'minutes', 'words'];

    protected $casts = ['offered_on' => 'date', 'private' => 'boolean', 'at_gurdwara' => 'boolean'];
}
