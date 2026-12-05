<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// 学習する単語・意味・習熟度と、所有ユーザー／分類の関連を管理する。
class Word extends Model
{
    // 一括登録・更新を許可する項目を指定する。
    protected $fillable = ['term', 'meaning', 'example', 'memo', 'mastery', 'field_id', 'unit_id'];

    protected function casts(): array
    {
        // 習熟度を整数として扱う。
        return ['mastery' => 'integer'];
    }

    public function user(): BelongsTo
    {
        // このレコードを所有するユーザーとの関連を返す。
        return $this->belongsTo(User::class);
    }

    public function field(): BelongsTo
    {
        // 所属する分野との関連を返す。
        return $this->belongsTo(Field::class);
    }

    public function unit(): BelongsTo
    {
        // 所属する単元との関連を返す。
        return $this->belongsTo(Unit::class);
    }

    public function getHasMeaningAttribute(): bool
    {
        // 空白を取り除いて、意味が入力済みか判定する。
        return trim((string) $this->meaning) !== '';
    }
}
