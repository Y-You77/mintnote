<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
class User extends Authenticatable {
 use HasFactory;
 protected $fillable=['name','email','password'];
 protected $hidden=['password','remember_token'];
 protected function casts():array{return ['password'=>'hashed'];}
 public function words():HasMany{return $this->hasMany(Word::class);}
 public function fields():HasMany{return $this->hasMany(Field::class);}
 public function units():HasMany{return $this->hasMany(Unit::class);}
}
