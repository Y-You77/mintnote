'use strict';

// HTMLのdata-*属性を目印にして画面の要素を取得する。
// CSSは見た目、JavaScriptは選択欄や復習カードの動きを担当する。

// 分野を変更したら、その分野に属する単元だけを選択できるようにする。
function connectClassificationSelects(field, unit) {
  if (!field || !unit) return;

  function refreshOptions() {
    for (const option of unit.options) {
      // 空の選択肢は、どの分野でも利用できる。
      const available = !option.dataset.field || option.dataset.field === field.value;
      option.hidden = !available;
      option.disabled = !available;
    }

    // 選択中の単元が対象外になったら、単元の選択を解除する。
    if (unit.selectedOptions[0]?.disabled) unit.value = '';
  }

  field.addEventListener('change', refreshOptions);
  refreshOptions();
}

// 編集フォームでは、同じフォーム内の分野と単元を組み合わせる。
for (const container of document.querySelectorAll('[data-classification]')) {
  connectClassificationSelects(
    container.querySelector('[data-field-select]'),
    container.querySelector('[data-unit-select]')
  );
}

// 一覧の検索フォームにも同じ絞り込みを適用する。
connectClassificationSelects(
  document.querySelector('[data-filter-field]'),
  document.querySelector('[data-filter-unit]')
);

// 復習画面にいるときだけカード切り替え処理を有効にする。
const deck = document.querySelector('[data-study-deck]');
if (deck) {
  const slides = [...deck.querySelectorAll('[data-slide]')];
  const prev = document.querySelector('[data-prev]');
  const next = document.querySelector('[data-next]');
  const counter = document.querySelector('[data-card-count]');
  const bar = document.querySelector('[data-progress]');
  // 先頭のカードを0番として、現在表示している位置を保持する。
  let current = 0;
  // 現在のカードに合わせて表示・移動ボタン・進捗を更新する。
  function render() {
    slides.forEach((slide, i) => slide.hidden = i !== current);
    prev.disabled = current === 0;
    next.disabled = current === slides.length - 1;
    counter.textContent = `${current + 1} / ${slides.length}`;
    bar.style.width = `${(current + 1) * 100 / slides.length}%`;
  }

  // 答えを開いたカードにだけ、意味と習熟度のボタンを表示する。
  slides.forEach(slide => {
    const reveal = slide.querySelector('[data-reveal]');
    reveal?.addEventListener('click', () => {
      slide.querySelector('[data-answer]').hidden = false;
      slide.querySelector('[data-after-reveal]').hidden = false;
      reveal.hidden = true;
    });
  });
  prev?.addEventListener('click', () => {
    if (current > 0) {
      current--;
      render();
    }
  });
  next?.addEventListener('click', () => {
    if (current < slides.length - 1) {
      current++;
      render();
    }
  });
  render();
}
