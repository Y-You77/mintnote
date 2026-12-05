<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UnitController extends Controller
{
    // POST /units: 選択した分野に単元を追加する。
    public function store(Request $request): RedirectResponse
    {
        // フォームから受け取った値を、以下のルールで検証する。
        $data = $request->validate([
            'field_id' => ['required', 'integer', Rule::exists('fields', 'id')->where('user_id', $request->user()->id)],
            'name' => ['required', 'string', 'max:100'],
        ]);

        // 同じ分野に同名の単元があるか確認する。
        $duplicate = $request->user()->units()
            ->where('field_id', $data['field_id'])
            ->where('name', $data['name'])
            ->exists();
        if ($duplicate) {
            return back()->withErrors(['name' => '同じ分野に同名の単元があります。'])->withInput();
        }
        $request->user()->units()->create($data);
        return back()->with('success', '単元を追加しました。');
    }

    // PUT /units/{unit}: 本人の単元名を変更する。
    public function update(Request $request, int $unit): RedirectResponse
    {
        // 本人が所有する単元だけを操作対象にする。
        $unit = $request->user()->units()->findOrFail($unit);

        // フォームから受け取った値を、以下のルールで検証する。
        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('units', 'name')->where('field_id', $unit->field_id)->ignore($unit->id),
            ],
        ]);
        $unit->update($data);
        return back()->with('success', '単元名を更新しました。');
    }

    // DELETE /units/{unit}: 本人の単元を削除する。
    public function destroy(Request $request, int $unit): RedirectResponse
    {
        // 本人が所有する単元だけを操作対象にする。
        $unit = $request->user()->units()->findOrFail($unit);

        // 単元を削除する。紐づいていた単語はそのまま残る。
        $unit->delete();
        return back()->with('success', '単元を削除しました。登録済みの単語は残ります。');
    }
}
