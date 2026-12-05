<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

// ログインユーザーを表す。各データはこのモデルのリレーションで本人に絞る。
class User extends Authenticatable
{
    use HasFactory;
    // 一括登録・更新を許可する項目を指定する。
    protected $fillable = ['name', 'email', 'password'];
    // 配列やJSONに変換するときに認証情報を隠す。
    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        // パスワードを保存するときにハッシュ化する。
        return ['password' => 'hashed'];
    }

    public function words(): HasMany
    {
        // 紐づく単語を取得・操作するための関連を返す。
        return $this->hasMany(Word::class);
    }

    public function fields(): HasMany
    {
        // ユーザーが登録した分野との関連を返す。
        return $this->hasMany(Field::class);
    }

    public function units(): HasMany
    {
        // 紐づく単元との関連を返す。
        return $this->hasMany(Unit::class);
    }
}
