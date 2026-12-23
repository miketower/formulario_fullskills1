const form = document.querySelector('#survey');
if (form) {
  const sections = [...form.querySelectorAll('section')];
  const steps = [...form.querySelectorAll('[data-step]')];
  const sheet = document.querySelector('#sheet');
  const prev = document.querySelector('#prev');
  const next = document.querySelector('#next');
  const save = document.querySelector('#save');
  let current = 0, dirty = false;
  function show(index, scroll = true) {
    current = index;
    sections.forEach((section,i) => {
      section.hidden = i !== index;
      steps[i].setAttribute('aria-current', i === index ? 'step' : 'false');
    });
    document.querySelector('#count').textContent = (index+1) + ' de ' + sections.length;
    form.querySelector('progress').value = index+1;
    prev.disabled = index === 0;
    next.hidden = index === sections.length-1;
    save.hidden = !next.hidden;
    if (scroll) {
      steps[index].scrollIntoView({block:'nearest', inline:'nearest'});
      form.scrollIntoView({block:'start'});
    }
  }
  steps.forEach((step,i) => step.onclick = () => show(i));
  prev.onclick = () => show(current-1);
  next.onclick = () => show(current+1);
  sheet.onchange = () => {
    if (dirty && !confirm('Cambiar de hoja descartará las respuestas sin guardar. ¿Continuar?')) {
      sheet.value = new URLSearchParams(location.search).get('hoja') || '0';
      return;
    }
    dirty = false;
    location.href = './?hoja=' + sheet.value;
  };
  form.querySelectorAll('.repeatable').forEach(rows => {
    const label = rows.dataset.label;
    const keys = JSON.parse(rows.dataset.keys);
    const add = rows.nextElementSibling;
    const template = rows.firstElementChild.cloneNode(true);
    function refreshRows() {
      [...rows.children].forEach((row, i) => {
        row.querySelector('span').textContent = i + 1;
        const remove = row.querySelector('.remove');
        remove.hidden = rows.children.length === 1;
        remove.setAttribute('aria-label', 'Quitar ' + label + ' ' + (i + 1));
        row.querySelectorAll('input, textarea, select').forEach((field, j) => {
          field.name = 'a[' + keys[i][j] + ']';
        });
      });
      add.disabled = rows.children.length >= keys.length;
      calculate();
    }
    add.onclick = () => {
      const limit = Number(form.dataset.maxFields);
      if (limit > 0 && form.querySelectorAll('[name]').length + keys[0].length > limit) {
        alert('Se alcanzó el límite de campos del servidor. Quita una fila antes de agregar otra.');
        return;
      }
      const row = template.cloneNode(true);
      rows.append(row);
      refreshRows();
      (row.querySelector('select,textarea') || row.querySelector('input')).focus();
    };
    rows.onclick = e => {
      if (!e.target.matches('.remove') || rows.children.length === 1) return;
      const row = e.target.closest('.entry');
      if ([...row.querySelectorAll('input,textarea,select')].some(x => x.value.trim())
          && !confirm('¿Quitar esta fila y sus respuestas?')) return;
      row.remove();
      dirty = true;
      refreshRows();
    };
  });
  function calculate() {
    const level = form.elements['a[C10]']?.value || '';
    if (form.querySelector('#code')) {
      form.querySelector('#code').value = level.slice(0,2);
      form.querySelector('#level').value = /[0-9]/.test(level.charAt(1)) ? level[1] : 1;
    }
    form.querySelectorAll('.total').forEach(out => {
      const section = out.closest('section');
      const fields = [...section.querySelectorAll('.percent')];
      const values = fields.map(x => x.value.trim().replace(/%$/, '').trim().replace(',', '.'));
      const invalid = values.some(v => v && !/^(?:\d+(?:\.\d{0,2})?|\.\d{1,2})$/.test(v));
      const sum = values.reduce((n,v) => n + Math.round(Number(v)*100), 0);
      const bar = section.querySelector('progress');
      bar.value = invalid ? 0 : sum/100;
      bar.parentElement.classList.toggle('warning', invalid || sum > 10000);
      const format = n => (n/100).toLocaleString('es-MX') + ' %';
      out.value = invalid ? 'Usa porcentajes con hasta dos decimales' :
        format(sum) + (sum === 10000 ? ' · Completo' : sum < 10000 ?
          ' · Falta ' + format(10000-sum) : ' · Exceso de ' + format(sum-10000));
    });
  }
  form.oninput = () => {dirty=true; calculate();};
  window.addEventListener('beforeunload',e => {if(dirty) {e.preventDefault(); e.returnValue=true;}});
  form.addEventListener('invalid',e => {
    const index = sections.indexOf(e.target.closest('section'));
    if (index >= 0 && index !== current) show(index);
  },true);
  form.onsubmit = e => {
    if (save.hidden || ![...form.querySelectorAll('[name^="a["]')].some(x => x.value.trim())) {
      e.preventDefault();
      document.querySelector('#error').textContent = 'Completa al menos una respuesta antes de guardar.';
      return;
    }
    save.disabled = true;
    dirty = false;
  };
  show(0,false);
  calculate();
}
