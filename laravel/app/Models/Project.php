<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Project extends Model
{
    //
    protected $fillable = [
        'title',
        'description',
        'user_id',
        'image',
    ];
    public function users(){
        return $this->belongsToMany(User::class);
    }
    public function owner(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
