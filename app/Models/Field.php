<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// 分野（例：ネットワーク）を表し、単元や単語との関連を管理する。
class Field extends Model
{
    // 一括登録・更新を許可する項目を指定する。
    protected $fillable = ['name', 'color'];

    public function user(): BelongsTo
    {
        // このレコードを所有するユーザーとの関連を返す。
        return $this->belongsTo(User::class);
    }

    public function units(): HasMany
    {
        // 紐づく単元との関連を返す。
        return $this->hasMany(Unit::class);
    }

    public function words(): HasMany
    {
        // 紐づく単語を取得・操作するための関連を返す。
        return $this->hasMany(Word::class);
    }
}
