<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kursus extends Model
{
    protected $fillable = [
        'nama',
        'pengampu'
    ];

  public function users(){
    
    return $this->belongsToMany(User::class)
                ->withPivot('nilai')
                ->withTimeStamp();
  } 
}
