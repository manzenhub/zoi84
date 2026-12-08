// ZOI'84 admin: ponavljajući redovi (prilozi, fajlovi) i jednostavan uređivač teksta
document.querySelectorAll('.f-rows').forEach(function (box) {
  var rows = box.querySelector('.rows'), tpl = box.querySelector('template'), n = rows.children.length + 1000;
  box.querySelector('.add').addEventListener('click', function () {
    var w = document.createElement('div');
    w.innerHTML = tpl.innerHTML.replace(/__i__/g, String(n++));
    rows.appendChild(w.firstElementChild);
  });
  rows.addEventListener('click', function (e) {
    var b = e.target.closest('button'); if (!b) return;
    var row = b.closest('.row');
    if (b.classList.contains('del')) row.remove();
    if (b.classList.contains('up') && row.previousElementSibling) rows.insertBefore(row, row.previousElementSibling);
    if (b.classList.contains('down') && row.nextElementSibling) rows.insertBefore(row.nextElementSibling, row);
  });
});
document.querySelectorAll('.rt').forEach(function (rt) {
  var ed = rt.querySelector('.rte'), ta = rt.querySelector('textarea');
  rt.querySelector('.rtb').addEventListener('click', function (e) {
    var b = e.target.closest('button'); if (!b) return;
    var c = b.dataset.c, v = b.dataset.v || null;
    if (c === 'createLink') { v = prompt('Adresa linka (https://… ili mailto:…)'); if (!v) return; }
    if (c === 'formatBlock') v = '<' + v + '>';
    ed.focus(); document.execCommand(c, false, v);
  });
  ed.closest('form').addEventListener('submit', function () { ta.value = ed.innerHTML; });
});
// upozorenje ako se forma napusti bez spremanja
document.querySelectorAll('form.form').forEach(function (f) {
  var dirty = false;
  f.addEventListener('input', function () { dirty = true; });
  f.addEventListener('submit', function () { dirty = false; });
  window.addEventListener('beforeunload', function (e) { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
});
