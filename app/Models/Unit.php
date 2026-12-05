<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// 単元（例：ルーティング）を表し、所属分野との関連を管理する。
class Unit extends Model
{
    // 一括登録・更新を許可する項目を指定する。
    protected $fillable = ['name', 'field_id'];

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

    public function words(): HasMany
    {
        // 紐づく単語を取得・操作するための関連を返す。
        return $this->hasMany(Word::class);
    }
}
