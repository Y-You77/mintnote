{{-- 分野に対応する単元をJavaScriptで絞り込むための選択欄を表示する。 --}}
{{-- data-*属性をJavaScriptが読み、分野に応じて単元の候補を絞る。 --}}
<div class="two-col" data-classification>
    <div class="form-group">
        <label class="field-label" for="field_id">分野</label>
        <select class="input select" id="field_id" name="field_id" data-field-select>
            <option value="">分類なし</option>
            @foreach($fields as $field)
            <option value="{{ $field->id }}" @selected((string)old('field_id',$selectedField??'')===(string)$field->id)>{{ $field->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="form-group">
        <label class="field-label" for="unit_id">単元</label>
        <select class="input select" id="unit_id" name="unit_id" data-unit-select>
            <option value="">単元なし</option>
            @foreach($fields as $field)
            @foreach($field->units as $unit)
            <option value="{{ $unit->id }}" data-field="{{ $field->id }}" @selected((string)old('unit_id',$selectedUnit??'')===(string)$unit->id)>{{ $unit->name }}</option>
            @endforeach
            @endforeach
        </select>
    </div>
</div>
