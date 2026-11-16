<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Word extends Model {
 protected $fillable=['term','meaning','example','memo','mastery','field_id','unit_id'];
 protected function casts():array{return ['mastery'=>'integer'];}
 public function user():BelongsTo{return $this->belongsTo(User::class);}
 public function field():BelongsTo{return $this->belongsTo(Field::class);}
 public function unit():BelongsTo{return $this->belongsTo(Unit::class);}
 public function getHasMeaningAttribute():bool{return trim((string)$this->meaning)!=='';}
}
