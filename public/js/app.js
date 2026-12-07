// Только для удобства: закрываем выпадающие меню по клику вне их и по Esc.
// Без JavaScript меню продолжают работать через <details>/<summary>.
document.addEventListener('click', function (e) {
    document.querySelectorAll('details.profile-menu[open], details.nav-toggle[open]').forEach(function (d) {
        if (!d.contains(e.target)) d.removeAttribute('open');
    });
});
document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
        document.querySelectorAll('details[open]').forEach(function (d) { d.removeAttribute('open'); });
    }
});
// Подтверждение опасных действий (кнопки с data-confirm)
document.addEventListener('submit', function (e) {
    var btn = e.submitter;
    var msg = (btn && btn.dataset.confirm) || e.target.dataset.confirm;
    if (msg && !window.confirm(msg)) e.preventDefault();
});
