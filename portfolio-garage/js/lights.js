// ─────────────────────────────────────────────────────────────────────────────
// Lights = theme for the whole site. Lights on = light mode, lights off = dark mode.
//  - every [data-lights-switch] is a toggle button (aria-pressed)
//  - press L anywhere (not while typing)
//  - the switch is a smooth 600 ms cross-fade (View Transitions: one snapshot, then the
//    fade runs on the GPU, so it stays smooth on slow devices). The garage on the home page
//    switches its light in the same frame, so it fades along. Without support: instant.
//  - event: document 'lights' with detail.on (the garage listens to it)
// ─────────────────────────────────────────────────────────────────────────────
const KEY = 'color-theme';
const root = document.documentElement;
const reduced = () => matchMedia('(prefers-reduced-motion: reduce)').matches;
export const FADE_MS = 600;

let on = (() => {
  try {
    const s = localStorage.getItem(KEY);
    if (s) return s === 'light';
  } catch {}
  return !matchMedia('(prefers-color-scheme: dark)').matches;
})();

function paint() {
  root.dataset.theme = on ? 'light' : 'dark';
  root.classList.toggle('dark', !on); // Tailwind's dark variant uses the .dark class
  document.querySelectorAll('[data-lights-switch]').forEach((el) => {
    el.setAttribute('aria-pressed', String(on));
  });
}

function apply() {
  paint();
  document.dispatchEvent(new CustomEvent('lights', { detail: { on } }));
}
function set(next) {
  if (next === on) return;
  on = next;
  try { localStorage.setItem(KEY, on ? 'light' : 'dark'); } catch {}
  if (document.startViewTransition && !reduced()) document.startViewTransition(apply);
  else apply();
}

function toggle() { set(!on); }

document.addEventListener('click', (e) => {
  if (e.target.closest('[data-lights-switch]')) toggle();
});
addEventListener('keydown', (e) => {
  if (e.key.toLowerCase() !== 'l' || e.ctrlKey || e.metaKey || e.altKey || e.repeat) return;
  if (e.target.closest('input, textarea, select, [contenteditable]')) return;
  toggle();
});
paint();

export const Lights = {
  get on() { return on; },
  toggle,
  set,
};
window.Lights = Lights;
