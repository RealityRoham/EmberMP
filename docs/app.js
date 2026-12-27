const toggle = document.querySelector('#lang');
const localized = [...document.querySelectorAll('[data-fa]')].map(el => [el, el.innerHTML]);
function language(fa) {
  document.documentElement.lang = fa ? 'fa' : 'en';
  document.documentElement.dir = fa ? 'rtl' : 'ltr';
  toggle.textContent = fa ? 'EN' : 'فارسی';
  toggle.lang = fa ? 'en' : 'fa';
  for (const [el, original] of localized) {
    if (fa) el.textContent = el.dataset.fa;
    else el.innerHTML = original;
  }
  for (const button of document.querySelectorAll('[data-copy]')) button.textContent = fa ? 'کپی' : 'Copy';
}
const params = new URL(location.href);
language(params.searchParams.has('lang') ? params.searchParams.get('lang') === 'fa' : navigator.language.startsWith('fa'));
toggle.onclick = () => {
  const fa = document.documentElement.lang !== 'fa';
  language(fa);
  const url = new URL(location.href);
  url.searchParams.set('lang', fa ? 'fa' : 'en');
  history.replaceState(null, '', url);
};
for (const button of document.querySelectorAll('[data-copy]')) {
  button.onclick = async () => {
    const code = button.previousElementSibling;
    const fa = document.documentElement.lang === 'fa';
    try {
      await navigator.clipboard.writeText(code.textContent);
      button.textContent = fa ? 'کپی شد' : 'Copied';
    } catch {
      const selection = window.getSelection();
      selection.selectAllChildren(code);
      button.textContent = fa ? 'انتخاب شد' : 'Selected';
    }
    setTimeout(() => {button.textContent = document.documentElement.lang === 'fa' ? 'کپی' : 'Copy'}, 1800);
  };
}
