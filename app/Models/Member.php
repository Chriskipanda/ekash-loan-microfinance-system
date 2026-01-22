<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'workstation_id',
        'full_name',
        'phone_number',
        'place_of_duty',
        'check_number',
        // Address Information
        'region',
        'district',
        'ward',
        'street',
        // Document Paths
        'nida_path',
        'photo_path',
        'application_form_path',
    ];

    public function workstation()
    {
        return $this->belongsTo(Workstation::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
