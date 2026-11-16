<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Field extends Model {
 protected $fillable=['name','color'];
 public function user():BelongsTo{return $this->belongsTo(User::class);}
 public function units():HasMany{return $this->hasMany(Unit::class);}
 public function words():HasMany{return $this->hasMany(Word::class);}
}
