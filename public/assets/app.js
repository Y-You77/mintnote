'use strict';
// Unit choices depend on the selected field. All restrictions are also validated on the server.
for (const container of document.querySelectorAll('[data-classification]')) {
  const field = container.querySelector('[data-field-select]');
  const unit = container.querySelector('[data-unit-select]');
  if (!field || !unit) continue;
  const update = () => {
    for (const option of unit.options) {
      const valid = !option.dataset.field || option.dataset.field === field.value;
      option.hidden = !valid;
      option.disabled = !valid;
    }
    if (unit.selectedOptions.length && unit.selectedOptions[0].disabled) unit.value = '';
  };
  field.addEventListener('change', update);
  update();
}
const filterField = document.querySelector('[data-filter-field]');
const filterUnit = document.querySelector('[data-filter-unit]');
if (filterField && filterUnit) {
  const update = () => {
    for (const option of filterUnit.options) {
      const valid = !option.dataset.field || option.dataset.field === filterField.value;
      option.hidden = !valid;
      option.disabled = !valid;
    }
    if (filterUnit.selectedOptions.length && filterUnit.selectedOptions[0].disabled) filterUnit.value = '';
  };
  filterField.addEventListener('change', update);
  update();
}
const deck = document.querySelector('[data-study-deck]');
if (deck) {
  const slides = [...deck.querySelectorAll('[data-slide]')];
  const prev = document.querySelector('[data-prev]');
  const next = document.querySelector('[data-next]');
  const counter = document.querySelector('[data-card-count]');
  const bar = document.querySelector('[data-progress]');
  let current = 0;
  const render = () => {
    slides.forEach((slide, i) => slide.hidden = i !== current);
    prev.disabled = current === 0;
    next.disabled = current === slides.length - 1;
    counter.textContent = `${current + 1} / ${slides.length}`;
    bar.style.width = `${(current + 1) * 100 / slides.length}%`;
  };
  slides.forEach(slide => {
    const reveal = slide.querySelector('[data-reveal]');
    reveal?.addEventListener('click', () => {
      slide.querySelector('[data-answer]').hidden = false;
      slide.querySelector('[data-after-reveal]').hidden = false;
      reveal.hidden = true;
    });
  });
  prev?.addEventListener('click', () => { if (current > 0) { current--; render(); } });
  next?.addEventListener('click', () => { if (current < slides.length - 1) { current++; render(); } });
  render();
}
