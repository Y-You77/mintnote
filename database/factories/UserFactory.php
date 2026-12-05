<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

// 自動テストで使う架空のユーザーを生成する。
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            // テスト専用の固定パスワード（実際の利用者のものではない）。
            'password' => 'password1234',
        ];
    }
}
