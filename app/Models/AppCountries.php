<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class AppCountries extends Model
{
    use HasFactory;

    protected $table = 'public.app_countries';
    protected $fillable = [
        'is_public',
        'name',
        'dial_code',
        'code'
    ];
}
