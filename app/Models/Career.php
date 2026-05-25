<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    protected $fillable = [ "name"];

    public function User(){
        return $this->hasmany(User::class);
    }
}
