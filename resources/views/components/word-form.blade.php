{{-- 登録・編集の両画面で使う入力欄。old()で入力エラー後の値を戻す。 --}}
<div class="form-stack">
    <div class="form-group">
        <label class="field-label" for="term">単語・用語 <span class="required">必須</span></label>
        <input class="input input-large" required autofocus maxlength="200" id="term" name="term" value="{{ old('term',$word->term??'') }}" placeholder="例：OSPF、可用性、ゼロトラスト…">
    </div>
    <div class="form-group">
        <div class="field-row"><label class="field-label" for="meaning">意味・定義</label><span class="optional-tag">あとから入力OK</span></div>
        <textarea class="input textarea" name="meaning" id="meaning" rows="5" placeholder="今は空欄でも大丈夫。理解したときに書き足しましょう。">{{ old('meaning',$word->meaning??'') }}</textarea>
    </div>
    {{-- 分野と単元の共通フォームに現在の選択を渡す。 --}}
    @include('components.classification-selects',['selectedField'=>$word->field_id??'','selectedUnit'=>$word->unit_id??''])
    <div class="form-group">
        <label class="field-label" for="mastery">習熟度</label>
        <div class="mastery-picker">
            @foreach([1=>['まだ知らない','◎'],2=>['学習中','◐'],3=>['理解できた','✦']] as $value=>$item)
            <label class="mastery-choice level-{{ $value }}"><input type="radio" name="mastery" value="{{ $value }}" @checked((int)old('mastery',$word->mastery??1)===$value)><span class="mastery-choice-content"><span class="choice-icon">{{ $item[1] }}</span>{{ $item[0] }}</span></label>
            @endforeach
        </div>
    </div>
    <div class="form-group">
        <label class="field-label" for="example">例文・補足例</label>
        <textarea class="input textarea" name="example" id="example" rows="3" placeholder="使われる場面や例を書いておくと、理解が深まります。">{{ old('example',$word->example??'') }}</textarea>
    </div>
    <div class="form-group">
        <label class="field-label" for="memo">自分用メモ</label>
        <textarea class="input textarea" name="memo" id="memo" rows="3" placeholder="覚え方、疑問点、関連する知識などを自由に。">{{ old('memo',$word->memo??'') }}</textarea>
    </div>
</div>
