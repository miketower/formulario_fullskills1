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
  function calculate() {
    const level = form.elements['a[C10]']?.value || '';
    if (form.querySelector('#code')) {
      form.querySelector('#code').value = level.slice(0,2);
      form.querySelector('#level').value = /[0-9]/.test(level.charAt(1)) ? level[1] : 1;
    }
    form.querySelectorAll('.total').forEach(out => {
      const section = out.closest('section');
      const sum = [...section.querySelectorAll('.percent')].reduce((n,x) =>
        n + Number(x.value.replace('%','').replace(',','.').trim()), 0);
      out.value = !Number.isFinite(sum) ? 'Revisa los porcentajes' :
        sum.toFixed(2)+' %'+(section === sections[4] ? (sum.toFixed(2)==='100.00'?' · OK':' · Ajustar') : '');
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
