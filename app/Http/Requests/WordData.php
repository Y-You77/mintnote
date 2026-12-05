<?php

namespace App\Http\Requests;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

// 単語の作成と更新で共通利用する入力値検証。
class WordData
{
    // 許可した項目だけを返すため、意図しない列の書き換えも防ぐ。
    public static function validated(Request $request): array
    {
        $userId = $request->user()->id;

        // 文字数・習熟度・分類の所有者を検証して、保存可能な項目を取り出す。
        $data = Validator::make($request->all(), [
            'term' => ['required', 'string', 'max:200'],
            'meaning' => ['nullable', 'string', 'max:10000'],
            'example' => ['nullable', 'string', 'max:5000'],
            'memo' => ['nullable', 'string', 'max:5000'],
            'mastery' => ['nullable', 'integer', Rule::in([1, 2, 3])],
            'field_id' => ['nullable', 'integer', Rule::exists('fields', 'id')->where('user_id', $userId)],
            'unit_id' => ['nullable', 'integer', Rule::exists('units', 'id')->where('user_id', $userId)],
        ])->validate();

        // 単元が指定された場合は、選択した分野に属することも確認する。
        if (!empty($data['unit_id'])) {
            $unit = $request->user()->units()->find($data['unit_id']);
            if (!$unit || (int) $unit->field_id !== (int)($data['field_id'] ?? 0)) {
                throw ValidationException::withMessages(['unit_id' => '選択した単元が分野と一致しません。']);
            }
        }
        $data['term'] = trim($data['term']);
        if ($data['term'] === '') {
            throw ValidationException::withMessages(['term' => '単語を入力してください。']);
        }

        // 任意入力の前後の空白を除き、未入力の値はnullにそろえる。
        foreach (['meaning', 'example', 'memo'] as $attr) {
            $data[$attr] = isset($data[$attr]) && trim($data[$attr]) !== '' ? trim($data[$attr]) : null;
        }
        $data['field_id'] = $data['field_id'] ?? null;
        $data['unit_id'] = $data['unit_id'] ?? null;

        // 習熟度が未指定なら初期値の1を使う。
        $data['mastery'] = (int)($data['mastery'] ?? 1);
        return $data;
    }
}
