/**
 * 投票趣 — 少量的介面互動
 * 所有功能在沒有 JavaScript 時仍可運作(伺服器端會再次驗證)。
 */
document.documentElement.classList.add('has-js');

document.addEventListener('DOMContentLoaded', () => {
  // 1. 複選上限:達上限時停用其他選項,並更新「已選 x / y 項」
  document.querySelectorAll('form[data-max-choices]').forEach((form) => {
    const max = Number(form.dataset.maxChoices);
    const boxes = form.querySelectorAll('input[type="checkbox"][name="option_ids[]"]');
    const counter = form.querySelector('[data-choice-count]');
    const update = () => {
      const checked = form.querySelectorAll('input[type="checkbox"]:checked').length;
      boxes.forEach((b) => { b.disabled = !b.checked && checked >= max; });
      if (counter) counter.textContent = checked;
    };
    boxes.forEach((b) => b.addEventListener('change', update));
    form.addEventListener('submit', (e) => {
      if (form.querySelectorAll('input[type="checkbox"]:checked').length === 0) {
        e.preventDefault();
        alert('請至少選擇一個選項');
      }
    });
    update();
  });

  // 2. 後台:動態新增 / 移除選項欄位
  document.querySelectorAll('[data-options-editor]').forEach((list) => {
    const min = Number(list.dataset.min || 2);
    const max = Number(list.dataset.max || 20);
    const template = list.parentElement.querySelector('template[data-option-template]');
    const addBtn = list.parentElement.querySelector('[data-add-option]');
    const renumber = () => {
      const rows = list.querySelectorAll('.option-row');
      rows.forEach((row, i) => { row.querySelector('.option-row__num').textContent = i + 1; });
      list.querySelectorAll('[data-remove-option]').forEach((b) => { b.disabled = rows.length <= min; });
      if (addBtn) addBtn.disabled = rows.length >= max;
    };
    addBtn?.addEventListener('click', () => {
      list.appendChild(template.content.cloneNode(true));
      renumber();
      list.lastElementChild.querySelector('input[type="text"]').focus();
    });
    list.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-remove-option]');
      if (btn && list.querySelectorAll('.option-row').length > min) {
        btn.closest('.option-row').remove();
        renumber();
      }
    });
    renumber();
  });

  // 3. 送出前確認(下架、刪除、停用)
  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      if (!confirm(form.dataset.confirm)) e.preventDefault();
    });
  });

  // 4. 複製分享連結
  document.querySelectorAll('[data-copy-url]').forEach((btn) => {
    if (!navigator.clipboard) return;
    btn.addEventListener('click', async () => {
      await navigator.clipboard.writeText(location.href);
      const text = btn.textContent;
      btn.textContent = '✓ 已複製';
      setTimeout(() => { btn.textContent = text; }, 2000);
    });
  });

  // 5. 關閉 Flash 訊息
  document.addEventListener('click', (e) => {
    if (e.target.matches('[data-dismiss]')) e.target.closest('.flash')?.remove();
  });
});
