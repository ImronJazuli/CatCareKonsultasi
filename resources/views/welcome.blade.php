<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#f5f5ff">
<meta name="color-scheme" content="light dark">
<script>
try {
  var _ccScheme = localStorage.getItem('color-scheme');
  var _ccMeta = document.querySelector('meta[name="color-scheme"]');
  if (_ccMeta && (_ccScheme === 'dark' || _ccScheme === 'light')) _ccMeta.content = _ccScheme;
  var _ccIsDark = _ccScheme ? _ccScheme === 'dark' : matchMedia('(prefers-color-scheme: dark)').matches;
  var _ccTheme = document.querySelector('meta[name="theme-color"]');
  if (_ccTheme) _ccTheme.content = _ccIsDark ? '#131215' : '#f5f5ff';
} catch (e) {}
</script>
<title>BCR Petcare — Skrining Awal Kucing &amp; Anjing</title>
<meta name="description" content="BCR Petcare membantu pemilik kucing dan anjing melakukan skrining awal gejala, memahami tingkat urgensi (DARURAT, SEGERA, PANTAU), dan mengecek katalog perlengkapan.">
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%236e56cf'/%3E%3Cpath d='M18 46V31a14 14 0 0 1 28 0v15H18Z' fill='%23f5f5ff'/%3E%3Ccircle cx='32' cy='29' r='4.5' fill='%236e56cf'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" href="https://fonts.gstatic.com/s/googlesans/v76/4UasrENHsxJlGDuGo1OIlJfC6l_24rlCK1Yo_Iqcsih3SAyH6cAwhX9RPjIUvQ.woff2" as="font" type="font/woff2" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@1&display=swap" rel="stylesheet">
<style>
@font-face {
  font-family: 'Google Sans';
  font-style: normal;
  font-weight: 400 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/googlesans/v76/4UasrENHsxJlGDuGo1OIlJfC6l_24rlCK1Yo_Iqcsih3SAyH6cAwhX9RPjcUvaYr.woff2) format('woff2');
  unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D1, U+02D3-02D7, U+02D9-02DC, U+02DF, U+02E5-02EE, U+0300-0304, U+0306-0308, U+030A-030C, U+031B, U+0323, U+0326-0327, U+1E00-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
}
@font-face {
  font-family: 'Google Sans';
  font-style: normal;
  font-weight: 400 700;
  font-display: swap;
  src: url(https://fonts.gstatic.com/s/googlesans/v76/4UasrENHsxJlGDuGo1OIlJfC6l_24rlCK1Yo_Iqcsih3SAyH6cAwhX9RPjIUvQ.woff2) format('woff2');
  unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
}
</style>
<style data-8b-part="layers">
@layer tokens, base, atoms, layout, sections, scenes;
</style>
<style data-8b-part="tokens">
@layer tokens {
:root {
  color-scheme: light dark;
  --color-1-l: #f5f5ff;
  --color-1-d: #131215;
  --color-2-l: #232142;
  --color-2-d: #f4f2f7;
  --color-3-l: #e9e5ff;
  --color-3-d: #1d1b21;
  --color-4-l: #55527a;
  --color-4-d: #beb9cb;
  --color-5-l: #6e56cf;
  --color-5-d: #8f79f5;
  --color-8-l: #4c35b0;
  --color-8-d: #b3a3fa;

  --surface-card-l: #ffffff;
  --surface-card-d: #25232a;
  --surface-line-l: #dcd8f5;
  --surface-line-d: rgba(255, 255, 255, 0.11);
  --surface-soft-l: #f5f5ff;
  --surface-soft-d: #2f2c35;

  --color-1: var(--color-1-l);
  --color-2: var(--color-2-l);
  --color-3: var(--color-3-l);
  --color-4: var(--color-4-l);
  --color-5: var(--color-5-l);
  --color-6: #9ec2ff;
  --color-7: #d8cffc;
  --color-8: var(--color-8-l);
  --color-9: #8fd4c1;
  --color-10: #f2b6df;
  --color-11: #8f89b8;
  --surface-card: var(--surface-card-l);
  --surface-line: var(--surface-line-l);
  --surface-soft: var(--surface-soft-l);
  --on-accent: #ffffff;
  --font-1: "Google Sans", "Google Sans Fallback", Arial, sans-serif;
  --font-accent: "Instrument Serif", "Palatino Linotype", Georgia, serif;
  --radius-1: 32px;
  --radius-2: 999px;
  --radius-3: 14px;
  --radius-4: 220px;
  --space-1: clamp(88px, 10vw, 152px);
  --space-2: clamp(16px, 3.2vw, 44px);
}

:root:has(> head > meta[name="color-scheme"][content="dark"]) { color-scheme: dark; }
:root:has(> head > meta[name="color-scheme"][content="light"]) { color-scheme: light; }

@media (prefers-color-scheme: dark) {
  :root {
    --color-1: var(--color-1-d);
    --color-2: var(--color-2-d);
    --color-3: var(--color-3-d);
    --color-4: var(--color-4-d);
    --color-5: var(--color-5-d);
    --color-8: var(--color-8-d);
    --surface-card: var(--surface-card-d);
    --surface-line: var(--surface-line-d);
    --surface-soft: var(--surface-soft-d);
  }
}

@supports (color: light-dark(white, black)) {
  :root {
    --color-1: light-dark(var(--color-1-l), var(--color-1-d));
    --color-2: light-dark(var(--color-2-l), var(--color-2-d));
    --color-3: light-dark(var(--color-3-l), var(--color-3-d));
    --color-4: light-dark(var(--color-4-l), var(--color-4-d));
    --color-5: light-dark(var(--color-5-l), var(--color-5-d));
    --color-8: light-dark(var(--color-8-l), var(--color-8-d));
    --surface-card: light-dark(var(--surface-card-l), var(--surface-card-d));
    --surface-line: light-dark(var(--surface-line-l), var(--surface-line-d));
    --surface-soft: light-dark(var(--surface-soft-l), var(--surface-soft-d));
  }
}
}
</style>
<style data-8b-part="base">
@layer base {
@font-face { font-family: "Google Sans Fallback"; src: local("Arial"), local("ArialMT"), local("Helvetica"); font-weight: 100 700; size-adjust: 102.5%; ascent-override: 94.6%; descent-override: 28.3%; line-gap-override: 0%; }
*, *::before, *::after { box-sizing: border-box; }
html {
  -webkit-text-size-adjust: 100%;
  text-size-adjust: 100%;
  background: var(--color-1);
  accent-color: var(--color-5);
  scrollbar-color: color-mix(in srgb, var(--color-5) 55%, transparent) transparent;
  scroll-behavior: smooth;
}
@media (prefers-reduced-motion: reduce) {
  html { scroll-behavior: auto; }
}
body {
  margin: 0;
  background: var(--color-1);
  color: var(--color-2);
  overflow-x: clip;
  caret-color: var(--color-5);
  -webkit-font-smoothing: antialiased;
}
::selection {
  background: color-mix(in srgb, var(--color-5) 22%, transparent);
  color: var(--color-2);
}
img { display: block; max-width: 100%; height: auto; }
h1, h2, h3, h4, p, ol, ul, dl, dd, figure, blockquote { margin: 0; }
ol, ul { padding: 0; list-style: none; }
a { color: inherit; }
button, input, select, textarea { font: inherit; color: inherit; }
:focus-visible { outline: 3px solid var(--color-2); outline-offset: 3px; }
input:user-invalid, select:user-invalid, textarea:user-invalid { border-color: #be123c; }
.tabular-nums { font-variant-numeric: tabular-nums; }
.catcare-accent-word { font-style: normal; color: var(--color-5); }
/* Context-matched non-pill action patterns (Mintbloom / Editorial) */
.lk-box-action {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin-top: 9px;
  padding-top: 9px;
  border-top: 1px solid #e4e0f8;
  font-size: 12.5px;
  font-weight: 600;
  color: #4c35b0;
  text-decoration: none;
  transition: color .2s ease;
}
.lk-box-action__ic {
  width: 24px;
  height: 24px;
  display: grid;
  place-items: center;
  border-radius: 7px;
  background: #ede9fe;
  color: #4c35b0;
  transition: background-color .2s ease, color .2s ease, transform .24s cubic-bezier(.16, 1, .3, 1);
}
.lk-box-action__ic svg { width: 13px; height: 13px; }
.lk-box-action:hover { color: #232142; }
.lk-box-action:hover .lk-box-action__ic { background: #6e56cf; color: #ffffff; transform: translateX(2px); }

.pr-note-action {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  padding: 6px 6px 6px 16px;
  border-radius: 12px;
  background: #f5f3ff;
  border: 1px solid #d8cffc;
  color: #232142;
  font-size: 13.5px;
  font-weight: 600;
  text-decoration: none;
  white-space: nowrap;
  transition: background-color .2s ease, border-color .2s ease, transform .2s ease;
}
.pr-note-action__disc {
  width: 30px;
  height: 30px;
  border-radius: 9px;
  display: grid;
  place-items: center;
  background: #6e56cf;
  color: #ffffff;
  transition: transform .24s cubic-bezier(.16, 1, .3, 1), background-color .2s ease;
}
.pr-note-action__disc svg { width: 14px; height: 14px; }
.pr-note-action:hover { background: #ede9fe; border-color: #6e56cf; transform: translateY(-1px); }
.pr-note-action:hover .pr-note-action__disc { background: #4c35b0; transform: translateX(2px); }

.fq-ref-wrap { padding: 0 0 22px; margin-top: -10px; }
.fq-ref {
  display: inline-flex;
  align-items: center;
  gap: 9px;
  padding: 8px 13px;
  border-radius: 9px;
  background: var(--color-1);
  border: 1px solid #e4e0f8;
  color: var(--color-2);
  font-size: 13.5px;
  font-weight: 600;
  text-decoration: none;
  transition: background-color .2s ease, border-color .2s ease, color .2s ease;
}
.fq-ref__glyph { color: var(--color-5); font-size: 14px; line-height: 1; }
.fq-ref svg { width: 13px; height: 13px; color: var(--color-5); transition: transform .2s ease; }
.fq-ref:hover { background: #ede9fe; border-color: #6e56cf; color: #232142; }
.fq-ref:hover svg { transform: translateX(3px); }

#contact .ct-fact--link {
  display: grid;
  grid-template-columns: 128px minmax(0, 1fr) 34px;
  align-items: center;
  gap: 14px;
  padding: 13px 12px;
  margin-inline: -12px;
  border-top: 1.5px solid rgba(255, 255, 255, 0.28);
  border-radius: 12px;
  text-decoration: none;
  color: inherit;
  transition: background-color .22s ease;
}
#contact .ct-fact--link:hover { background: rgba(255, 255, 255, 0.12); }
#contact .ct-fact__body { display: grid; gap: 2px; min-width: 0; }
#contact .ct-fact__label { font-weight: 600; color: #ffffff; }
#contact .ct-fact__val { color: rgba(255, 255, 255, 0.9); font-size: 14.5px; line-height: 1.4; }
#contact .ct-fact__disc {
  width: 34px;
  height: 34px;
  border-radius: 50%;
  display: grid;
  place-items: center;
  background: rgba(255, 255, 255, 0.16);
  color: #ffffff;
  transition: background-color .22s ease, color .22s ease, transform .24s cubic-bezier(.16, 1, .3, 1);
}
#contact .ct-fact__disc svg { width: 14px; height: 14px; }
#contact .ct-fact--link:hover .ct-fact__disc { background: #ffffff; color: #232142; transform: translateX(3px); }
@media (max-width: 900px) {
  #contact .ct-fact--link { grid-template-columns: minmax(0, 1fr) 34px; gap: 8px 12px; }
  #contact .ct-fact--link .ct-fact__label { grid-column: 1; }
  #contact .ct-fact--link .ct-fact__val { grid-column: 1; }
  #contact .ct-fact__disc { grid-column: 2; grid-row: 1 / span 2; }
}
.visually-hidden { position: absolute; width: 1px; height: 1px; margin: -1px; padding: 0; overflow: hidden; clip-path: inset(50%); white-space: nowrap; border: 0; }
.skip { position: fixed; left: 12px; top: 12px; z-index: 60; padding: 10px 16px; background: var(--color-2); color: var(--color-1); border-radius: var(--radius-3); text-decoration: none; transform: translateY(-160%); }
.skip:focus-visible { transform: none; }
}
</style>
<style data-8b-part="system">
@layer atoms {
.m-text { font-family: var(--font-1); font-size: 17px; font-weight: 400; line-height: 1.55; letter-spacing: 0; font-style: normal; text-wrap: pretty; }
.m-text-2 { font-family: var(--font-1); font-size: clamp(38px, 5.4vw, 80px); font-weight: 500; line-height: 1.12; letter-spacing: -0.035em; font-style: normal; text-wrap: balance; }
.m-text-3 { font-family: var(--font-1); font-size: clamp(20px, 1.9vw, 26px); font-weight: 500; line-height: 1.18; letter-spacing: -0.02em; font-style: normal; }
.m-text-4 { font-family: var(--font-1); font-size: 15px; font-weight: 400; line-height: 1.48; letter-spacing: 0; font-style: normal; color: var(--color-4); }

.m-btn { position: relative; isolation: isolate; overflow: hidden; display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 50px; padding: 0 24px; border: 0; border-radius: 25px 25px 10px 10px; background: var(--color-5); color: var(--on-accent); font-family: var(--font-1); font-size: 15.5px; font-weight: 500; line-height: 1; letter-spacing: -0.005em; text-decoration: none; cursor: pointer; white-space: nowrap; }
.m-btn::before { content: ""; position: absolute; inset: -2px; z-index: -1; background: var(--color-2); border-radius: 50% 50% 0 0 / 70% 70% 0 0; transform: translateY(102%); transition: transform .45s cubic-bezier(.3, .7, .2, 1), border-radius .45s cubic-bezier(.3, .7, .2, 1); }
.m-btn__label { position: relative; transition: color .28s ease; }

.m-btn-2 { position: relative; isolation: isolate; overflow: hidden; display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 50px; padding: 0 24px; border: 1.5px solid color-mix(in srgb, var(--color-2) 16%, transparent); border-radius: 10px 10px 25px 25px; background: var(--color-3); color: var(--color-2); font-family: var(--font-1); font-size: 15.5px; font-weight: 500; line-height: 1; letter-spacing: -0.005em; text-decoration: none; cursor: pointer; white-space: nowrap; }
.m-btn-2::before { content: ""; position: absolute; inset: -2px; z-index: -1; background: var(--color-2); border-radius: 50% 50% 0 0 / 70% 70% 0 0; transform: translateY(102%); transition: transform .45s cubic-bezier(.3, .7, .2, 1), border-radius .45s cubic-bezier(.3, .7, .2, 1); }

.m-btn-3 { position: relative; isolation: isolate; overflow: hidden; display: inline-flex; align-items: center; justify-content: center; gap: 8px; min-height: 50px; padding: 0 26px; border: 0; border-radius: 25px 25px 10px 10px; background: var(--color-2); color: var(--on-accent); font-family: var(--font-1); font-size: 15.5px; font-weight: 500; line-height: 1; letter-spacing: -0.005em; text-decoration: none; cursor: pointer; white-space: nowrap; }
.m-btn-3::before { content: ""; position: absolute; inset: -2px; z-index: -1; background: var(--color-8); border-radius: 50% 50% 0 0 / 70% 70% 0 0; transform: translateY(102%); transition: transform .45s cubic-bezier(.3, .7, .2, 1), border-radius .45s cubic-bezier(.3, .7, .2, 1); }

@media (hover: hover) {
  .m-btn:hover::before, .m-btn-2:hover::before, .m-btn-3:hover::before { transform: translateY(0); border-radius: 0; }
  .m-btn:hover .m-btn__label, .m-btn-2:hover .m-btn__label, .m-btn-3:hover .m-btn__label { color: var(--on-accent); }
}

.m-link { color: inherit; text-decoration: none; background-image: linear-gradient(var(--color-7), var(--color-7)), linear-gradient(currentColor, currentColor); background-repeat: no-repeat; background-position: 0 100%, 0 100%; background-size: 100% 0, 100% 1px; padding-bottom: 1px; transition: background-size .35s cubic-bezier(.3, .7, .2, 1); }
.m-link-2 { color: inherit; font-family: var(--font-1); font-size: 15px; font-weight: 500; line-height: 1.3; letter-spacing: -0.005em; text-decoration: none; background-image: linear-gradient(var(--color-7), var(--color-7)); background-repeat: no-repeat; background-position: 0 100%; background-size: 100% 0; transition: background-size .35s cubic-bezier(.3, .7, .2, 1); }
@media (hover: hover) {
  .m-link:hover { background-size: 100% 42%, 100% 1px; }
  .m-link-2:hover { background-size: 100% 42%; }
}

.m-badge { display: inline-flex; align-items: center; gap: 6px; min-height: 30px; padding: 0 14px; border-radius: var(--radius-2); background: var(--color-1); color: var(--color-2); font-family: var(--font-1); font-size: 13.5px; font-weight: 600; line-height: 1; }
.m-surface { background: var(--color-3); color: var(--color-2); border-radius: var(--radius-1); }

.m-field { display: grid; gap: 6px; font-family: var(--font-1); }
.m-field__label { font-size: 14px; font-weight: 500; line-height: 1.2; color: var(--color-2); }
.m-field__input { width: 100%; min-height: 48px; padding: 11px 15px; border: 1.5px solid color-mix(in srgb, var(--color-2) 28%, transparent); border-radius: var(--radius-3); background: #ffffff; color: var(--color-2); font-size: 16px; line-height: 1.35; }
.m-field__input:focus-visible { outline: 3px solid var(--color-5); outline-offset: 2px; border-color: var(--color-5); }
textarea.m-field__input { min-height: 104px; resize: vertical; }

.m-shape { display: inline-block; flex: none; width: var(--m-shape-size, 28px); aspect-ratio: 4 / 5; background: var(--color-2); border-radius: 50% 50% 0 0 / 40% 40% 0 0; }
.m-shape-2 { display: inline-block; flex: none; width: var(--m-shape-size, 28px); aspect-ratio: 1; background: var(--color-2); border-radius: 50%; }
.m-shape-3 { display: inline-block; flex: none; width: var(--m-shape-size, 28px); aspect-ratio: 1; background: var(--color-2); }
.m-shape-4 { display: inline-block; flex: none; width: var(--m-shape-size, 28px); aspect-ratio: 1; background: var(--color-2); border-radius: 0 100% 0 0; }
.m-shape-5 { display: inline-block; flex: none; width: var(--m-shape-size, 28px); aspect-ratio: 1; background: var(--color-2); clip-path: polygon(50% 0, 100% 50%, 50% 100%, 0 50%); }
.m-shape-6 { display: inline-block; flex: none; width: var(--m-shape-size, 28px); aspect-ratio: 1; background: var(--color-2); clip-path: polygon(34% 0, 66% 0, 66% 34%, 100% 34%, 100% 66%, 66% 66%, 66% 100%, 34% 100%, 34% 66%, 0 66%, 0 34%, 34% 34%); }
}
</style>
<style data-8b-part="layout">
@layer layout {
.wrap { width: min(100% - 2 * var(--space-2), 1216px); margin-inline: auto; }
.section-head { display: grid; justify-items: center; gap: 20px; text-align: center; }
.section-head .m-text { max-width: 580px; }
}
</style>
<style data-8b-part="section:navigation">
@layer sections {
#navigation {
  position: fixed;
  inset: 0 0 auto 0;
  z-index: 40;
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px var(--space-2);
  background: rgba(245, 245, 255, 0.72);
  -webkit-backdrop-filter: blur(14px);
  backdrop-filter: blur(14px);
  border-bottom: 1px solid rgba(35, 33, 66, 0.06);
  transition: transform .4s cubic-bezier(.3, .7, .2, 1), background-color .25s ease;
}
#navigation[data-hidden="true"] { transform: translateY(-110%); }
#navigation .nav__logo {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  margin-right: auto;
  padding: 7px 14px 7px 8px;
  border-radius: var(--radius-2);
  background: rgba(255, 255, 255, 0.88);
  backdrop-filter: blur(12px);
  border: 1px solid color-mix(in srgb, var(--color-2) 10%, transparent);
  text-decoration: none;
  box-shadow: 0 6px 20px rgba(35, 33, 66, 0.08);
}
#navigation .nav__mark { width: 32px; height: 32px; display: grid; place-items: center; flex: none; }
#navigation .nav__mark svg { width: 100%; height: 100%; display: block; }
#navigation .nav__word { display: grid; font-family: var(--font-1); font-size: 19px; font-weight: 700; line-height: .98; letter-spacing: -0.03em; color: var(--color-2); }
#navigation .nav__word span { font-size: 11px; font-weight: 500; line-height: 1.2; letter-spacing: .01em; color: var(--color-4); }
#navigation .nav__menu {
  display: flex;
  align-items: center;
  gap: 2px;
  padding: 5px;
  border-radius: var(--radius-2);
  background: rgba(233, 229, 255, 0.9);
  backdrop-filter: blur(12px);
  border: 1px solid color-mix(in srgb, var(--color-5) 14%, transparent);
}
#navigation .nav__menu .m-link-2 { padding: 10px 13px; border-radius: var(--radius-2); background-position: 50% calc(100% - 8px); background-size: calc(100% - 24px) 0; white-space: nowrap; }
@media (hover: hover) { #navigation .nav__menu .m-link-2:hover { background-size: calc(100% - 24px) 34%; } }
#navigation .nav__cta-group { display: flex; align-items: center; gap: 8px; }
#navigation .nav__toggle { display: none; align-items: center; gap: 10px; min-height: 46px; padding: 0 18px; border: 1px solid color-mix(in srgb, var(--color-5) 18%, transparent); border-radius: var(--radius-2); background: var(--color-3); color: var(--color-2); font-size: 15px; font-weight: 600; cursor: pointer; }
#navigation .nav__bars { display: grid; gap: 5px; width: 18px; }
#navigation .nav__bars i { height: 2px; background: currentColor; border-radius: 2px; transition: transform .35s cubic-bezier(.3, .7, .2, 1); }
@media (hover: hover) {
  #navigation .nav__toggle:hover .nav__bars i:first-child { transform: translateX(-3px); }
  #navigation .nav__toggle:hover .nav__bars i:last-child { transform: translateX(3px); }
}

/* Native <dialog> Bottom Sheet Glass Navigation (U08 Pola 2 — Modern Web Guidance) */
.nav-drawer {
  position: fixed;
  inset: auto 0 0 0;
  width: min(100%, 540px);
  max-width: 100%;
  max-height: min(86svh, 640px);
  margin: 0 auto;
  padding: 0;
  background: transparent;
  border: 0;
  overflow: visible;
  opacity: 0;
  transition-property: opacity, transform, display, overlay;
  transition-duration: 0.32s;
  transition-timing-function: cubic-bezier(.16, 1, .3, 1);
  transition-behavior: allow-discrete;
}
@media (prefers-reduced-motion: no-preference) {
  .nav-drawer { transform: translateY(34px); }
}
.nav-drawer::backdrop {
  background: rgba(20, 17, 46, 0);
  backdrop-filter: blur(0px);
  -webkit-backdrop-filter: blur(0px);
  transition-property: background-color, backdrop-filter, display, overlay;
  transition-duration: 0.3s;
  transition-timing-function: ease-out;
  transition-behavior: allow-discrete;
}
:is(.nav-drawer[open]):where(:not([data-closing])) {
  opacity: 1;
  @starting-style { opacity: 0; }
  @media (prefers-reduced-motion: no-preference) {
    transform: translateY(0);
    @starting-style { transform: translateY(34px); }
  }
  &::backdrop {
    background: rgba(20, 17, 46, 0.42);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    @starting-style {
      background: rgba(20, 17, 46, 0);
      backdrop-filter: blur(0px);
      -webkit-backdrop-filter: blur(0px);
    }
  }
}
@media (prefers-reduced-motion: reduce) {
  .nav-drawer,
  .nav-drawer::backdrop { transition-duration: 0.12s; }
}
.nav-drawer__sheet {
  display: grid;
  gap: 14px;
  max-height: min(86svh, 640px);
  padding: 10px 18px calc(20px + env(safe-area-inset-bottom, 0px));
  border-radius: 28px 28px 0 0;
  background: rgba(91, 67, 190, 0.84);
  -webkit-backdrop-filter: blur(22px) saturate(145%);
  backdrop-filter: blur(22px) saturate(145%);
  border: 1px solid rgba(255, 255, 255, 0.28);
  border-bottom: 0;
  color: #ffffff;
  overflow-y: auto;
  overscroll-behavior: contain;
  scrollbar-width: none;
  box-shadow: 0 -18px 48px rgba(35, 33, 66, 0.28), inset 0 1px 0 rgba(255, 255, 255, 0.26);
}
.nav-drawer__sheet::-webkit-scrollbar { display: none; }
.nav-drawer__sheet :focus-visible { outline: 2px solid #ffffff; outline-offset: 2px; }
.nav-drawer__handle {
  justify-self: center;
  width: 44px;
  height: 4px;
  margin: 2px 0 2px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.56);
}
.nav-drawer__top { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
.nav-drawer__brand { font-family: var(--font-1); font-weight: 700; font-size: 16px; letter-spacing: -0.02em; color: #ffffff; }
.nav-drawer__close {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 40px;
  padding: 0 16px;
  border: 1px solid rgba(255, 255, 255, 0.42);
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.16);
  color: #ffffff;
  font-weight: 600;
  font-size: 13px;
  cursor: pointer;
}
.nav-drawer__quick {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 10px;
}
.nav-drawer__qbtn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 7px;
  min-height: 46px;
  padding: 10px 14px;
  border-radius: 14px;
  font-family: var(--font-1);
  font-size: 13.5px;
  font-weight: 700;
  text-decoration: none;
  transition: transform .16s ease, filter .16s ease;
}
.nav-drawer__qbtn:active { transform: scale(0.98); }
.nav-drawer__qbtn--chat { background: #ffffff; color: #4c35b0; }
.nav-drawer__qbtn--reserve { background: #8fd4c1; color: #134e4a; }
.nav-drawer__bento {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 8px;
}
.nav-drawer__tile {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 6px;
  min-height: 66px;
  padding: 10px 6px;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.14);
  border: 1px solid rgba(255, 255, 255, 0.24);
  color: #ffffff;
  font-family: var(--font-1);
  font-size: 12px;
  font-weight: 600;
  line-height: 1.1;
  text-decoration: none;
  transition: background-color .16s ease, transform .16s ease;
}
.nav-drawer__tile:hover,
.nav-drawer__tile:active { background: rgba(255, 255, 255, 0.24); transform: translateY(-1px); }
.nav-drawer__tile svg { width: 18px; height: 18px; flex: none; opacity: 0.96; }
.nav-drawer__actions {
  display: grid;
  grid-template-columns: auto auto minmax(0, 1fr);
  gap: 8px;
  align-items: center;
}
.nav-drawer__actions .m-btn-3 {
  width: 100%;
  min-height: 44px;
  padding: 0 16px;
  border-radius: 999px;
  background: #ffffff;
  color: var(--color-2);
  font-size: 13px;
}
.nav-drawer__actions .m-btn-3:hover .m-btn__label { color: #ffffff; }
.nav-drawer__actions .m-btn-2 {
  width: auto;
  min-height: 44px;
  padding: 0 16px;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.16);
  color: #ffffff;
  border-color: rgba(255, 255, 255, 0.36);
  font-size: 13px;
}
@media (max-width: 400px) {
  .nav-drawer__actions { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .nav-drawer__actions .m-btn-3 { grid-column: 1 / -1; }
}

@media (max-width: 1024px) {
  #navigation { padding: 12px var(--space-2); }
  #navigation .nav__menu, #navigation .nav__cta-group { display: none; }
  #navigation .nav__toggle { display: inline-flex; }
}
}
</style>
<style data-8b-part="section:opening">
@layer sections {
#opening { position: relative; isolation: isolate; overflow-x: clip; --door-ry: 80%; }
#opening .op-first { position: relative; display: flex; flex-direction: column; align-items: center; padding: calc(var(--navigation-height, 88px) + clamp(24px, 3.6vw, 46px)) var(--space-2) 0; }
#opening .op-intro { position: relative; z-index: 4; display: grid; justify-items: center; gap: 18px; width: min(100%, 760px); text-align: center; }
#opening .op-title {
  font-family: var(--font-1);
  font-size: clamp(2.5rem, 1.4rem + 3.5vw, 4.75rem);
  font-weight: 500;
  line-height: 1.04;
  letter-spacing: -0.035em;
}
#opening .op-title__line { display: block; }
#opening .op-title em {
  font-family: var(--font-accent);
  font-style: italic;
  font-weight: 400;
  font-size: 1.14em;
  letter-spacing: -0.015em;
  color: var(--color-5);
  padding-inline: 0.04em;
}
#opening .op-lede { max-width: 56ch; color: var(--color-4); font-size: clamp(1rem, 0.94rem + 0.28vw, 1.125rem); line-height: 1.58; }

/* Redesigned Hero AI Triage Composer Studio */
#opening .op-studio {
  width: min(100%, 43rem);
  margin-top: 6px;
  border-radius: 28px;
  background: rgba(255, 255, 255, 0.96);
  backdrop-filter: blur(14px);
  border: 1.5px solid color-mix(in srgb, var(--color-5) 24%, transparent);
  box-shadow: 0 24px 54px -22px rgba(35, 33, 66, 0.16), 0 4px 14px rgba(110, 86, 207, 0.08);
  text-align: left;
  overflow: hidden;
  transition: border-color .22s ease, box-shadow .22s ease;
}
#opening .op-studio:focus-within {
  border-color: var(--color-5);
  box-shadow: 0 26px 58px -20px rgba(110, 86, 207, 0.22), 0 0 0 3px color-mix(in srgb, var(--color-5) 18%, transparent);
}
#opening .op-studio__bar {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: flex-start;
  gap: 8px 12px;
  padding: 12px 16px 10px;
  background: linear-gradient(180deg, rgba(245, 245, 255, 0.78), rgba(255, 255, 255, 0.4));
  border-bottom: 1px solid color-mix(in srgb, var(--color-5) 12%, transparent);
}
#opening .op-species {
  display: inline-flex;
  flex-wrap: wrap;
  gap: 4px;
  padding: 4px;
  border-radius: 999px;
  background: color-mix(in srgb, var(--color-3) 76%, #ffffff);
}
#opening .op-species__btn {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  min-height: 38px;
  padding: 0 15px 0 12px;
  border: 0;
  border-radius: 999px;
  background: transparent;
  color: var(--color-4);
  font-family: var(--font-1);
  font-size: 0.9rem;
  font-weight: 600;
  cursor: pointer;
  transition: background-color .18s ease, color .18s ease, box-shadow .18s ease;
}
#opening .op-species__btn svg { flex: none; }
#opening .op-species__btn[aria-pressed="true"] {
  background: #ffffff;
  color: var(--color-2);
  box-shadow: 0 2px 8px rgba(35, 33, 66, 0.1);
}
@media (hover: hover) {
  #opening .op-species__btn:hover:not([aria-pressed="true"]) {
    color: var(--color-2);
  }
}
#opening .op-studio__body {
  padding: 12px 18px 8px;
}
#opening .op-studio__body textarea {
  display: block;
  width: 100%;
  border: 0;
  background: transparent;
  resize: none;
  padding: 4px 0;
  font-family: var(--font-1);
  font-size: max(1rem, 1.03rem);
  line-height: 1.55;
  color: var(--color-2);
  field-sizing: content;
  min-height: 3.75rem;
  max-height: 8.5rem;
  overflow-y: hidden;
}
#opening .op-studio__body textarea:focus-visible { outline: none; }
#opening .op-studio__body textarea::placeholder { color: color-mix(in srgb, var(--color-4) 76%, transparent); }
#opening .op-chips {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 7px;
  padding: 2px 18px 14px;
}
#opening .op-chips__label {
  font-size: 0.78rem;
  font-weight: 600;
  color: var(--color-4);
  margin-right: 2px;
}
#opening .op-prompt-chip {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  min-height: 34px;
  padding: 5px 12px;
  border-radius: var(--radius-2);
  border: 1px solid color-mix(in srgb, var(--color-5) 22%, transparent);
  background: color-mix(in srgb, var(--color-1) 82%, #ffffff);
  color: var(--color-2);
  font-size: 0.8125rem;
  font-weight: 500;
  cursor: pointer;
  transition: background-color .18s ease, border-color .18s ease, transform .18s ease;
}
@media (hover: hover) {
  #opening .op-prompt-chip:hover { background: var(--color-3); border-color: var(--color-5); transform: translateY(-1px); }
}
#opening .op-studio__foot {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 16px 20px;
  padding: 18px 24px 22px 18px;
  background: color-mix(in srgb, var(--color-3) 38%, #ffffff);
  border-top: 1px solid color-mix(in srgb, var(--color-5) 14%, transparent);
}
#opening .op-studio__note {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  flex: 1 1 240px;
  min-width: 0;
  font-size: 0.8125rem;
  line-height: 1.4;
  color: var(--color-4);
}
#opening .op-studio__foot .btn-sel {
  flex: none;
  margin: 4px 6px 4px 0;
}
@media (max-width: 640px) {
  #opening .op-studio__foot {
    flex-direction: column;
    align-items: stretch;
    gap: 22px;
    padding: 16px 18px 24px;
  }
  #opening .op-studio__note {
    flex: none;
  }
  #opening .op-studio__foot .btn-sel {
    align-self: stretch;
    margin: 0 12px;
    justify-content: center;
  }
}
#opening .op-studio__submit {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  min-height: 44px;
  padding: 0 20px;
  border: 0;
  border-radius: 999px;
  background: var(--color-5);
  color: var(--on-accent);
  font-family: var(--font-1);
  font-size: 0.9375rem;
  font-weight: 600;
  cursor: pointer;
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.25), 0 8px 18px -8px rgba(110, 86, 207, 0.55);
  transition: background-color .2s ease, transform .2s ease;
}
#opening .op-studio__submit svg { transition: transform .22s cubic-bezier(.16, 1, .3, 1); }
@media (hover: hover) {
  #opening .op-studio__submit:hover { background: var(--color-8); transform: translateY(-1px); }
  #opening .op-studio__submit:hover svg { transform: translateX(3px); }
}
#opening .op-actions { display: flex; flex-wrap: wrap; align-items: center; justify-content: center; gap: 10px 18px; margin-top: 4px; }
#opening .op-chat-btn { gap: 8px; min-height: 48px; padding: 0 22px; }
#opening .op-chat-btn:hover svg { transform: translateX(3px); }

#opening .op-photo { position: relative; z-index: 0; width: 100%; max-width: 1216px; margin-top: clamp(32px, 4vw, 50px); border-radius: var(--radius-1) var(--radius-4) var(--radius-1) var(--radius-1); overflow: hidden; background: var(--color-3); }
#opening .op-photo__in { aspect-ratio: 16 / 7.8; overflow: hidden; }
#opening .op-photo img { width: 100%; height: 100%; object-fit: cover; object-position: 50% 34%; transform: scale(1.03); }

@media (max-width: 900px) {
  #opening .op-title { font-size: clamp(34px, 8.4vw, 48px); }
  #opening .op-photo { border-radius: 22px 110px 22px 22px; }
  #opening .op-photo__in { aspect-ratio: 4 / 3; }
}
@media (prefers-reduced-motion: no-preference) {
  #opening .op-intro { animation: op-rise .9s cubic-bezier(.2, .7, .2, 1) backwards; }
  #opening .op-photo__in { animation: op-open 1.05s cubic-bezier(.2, .7, .2, 1) backwards; }
  #opening .op-photo img { animation: op-pan 8s ease-in-out infinite alternate; }
}
@keyframes op-rise { from { transform: translateY(24px); } }
@keyframes op-open { from { clip-path: inset(5% 4% 0 4% round 40px); transform: translateY(36px); } to { clip-path: inset(0 0 0 0 round 0px); transform: none; } }
@keyframes op-pan { from { transform: scale(1.03) translateX(-1.5%); } to { transform: scale(1.03) translateX(1.5%); } }
}
</style>
<style data-8b-part="section:cara-kerja">
@layer sections {
#cara-kerja {
  padding: clamp(44px, 4.5vw, 60px) 0 clamp(56px, 6vw, 80px);
  background: #ffffff;
  scroll-margin-top: var(--navigation-height, 76px);
}
.cc-visit__scope { margin-top: 10px; font-size: 14px; font-weight: 600; color: var(--color-5); }
.cc-visit__head {
  display: grid;
  grid-template-columns: minmax(0, 1.15fr) minmax(0, 0.85fr);
  align-items: end;
  gap: 20px clamp(28px, 5vw, 72px);
  margin-bottom: clamp(36px, 5vw, 64px);
}
.cc-visit__head .m-text-2 {
  max-width: 14ch;
  font-size: clamp(36px, 4.6vw, 66px);
}
.cc-visit__head .m-text {
  max-width: 44ch;
  color: var(--color-4);
  justify-self: end;
}
.cc-visit__in {
  display: grid;
  grid-template-columns: minmax(0, 0.96fr) minmax(0, 1.04fr);
  gap: clamp(32px, 6vw, 108px);
  align-items: start;
}
.cc-visit__media {
  position: sticky;
  top: calc(var(--navigation-height, 84px) + 16px);
  height: calc(100svh - var(--navigation-height, 84px) - 42px);
  max-height: 760px;
  min-height: 440px;
  border-radius: var(--radius-1);
  overflow: hidden;
  background: var(--color-3);
  box-shadow: 0 24px 56px -26px rgba(35, 33, 66, 0.24);
}
.cc-visit__img {
  position: absolute;
  inset: 0;
  margin: 0;
  will-change: clip-path;
}
.cc-visit__img img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: 50% 24%;
}
.cc-visit__img + .cc-visit__img {
  clip-path: inset(100% 0% 0% 0%);
}
.cc-visit__scrim {
  position: absolute;
  inset: auto 0 0 0;
  height: 36%;
  background: linear-gradient(to top, rgba(35, 33, 66, 0.56), transparent);
  pointer-events: none;
  z-index: 1;
}
.cc-visit__num {
  position: absolute;
  left: 24px;
  bottom: 16px;
  z-index: 2;
  display: inline-flex;
  align-items: baseline;
  gap: 8px;
  font-family: var(--font-1);
  font-size: clamp(50px, 5.4vw, 88px);
  font-weight: 700;
  letter-spacing: -0.055em;
  line-height: 1;
  color: #ffffff;
  text-shadow: 0 8px 28px rgba(20, 17, 46, 0.36);
  font-variant-numeric: tabular-nums;
}
.cc-visit__num small {
  font-size: 0.3em;
  font-weight: 600;
  letter-spacing: 0;
  opacity: 0.85;
}
.ruler {
  position: absolute;
  top: 28px;
  bottom: 28px;
  right: 22px;
  z-index: 2;
  width: 16px;
  pointer-events: none;
}
.ruler::before {
  content: "";
  position: absolute;
  inset: -12px -9px;
  border-radius: 999px;
  background: rgba(35, 33, 66, 0.42);
  -webkit-backdrop-filter: blur(8px);
  backdrop-filter: blur(8px);
}
.ruler__ticks {
  position: absolute;
  inset: 0;
  background:
    repeating-linear-gradient(to bottom, #ffffff 0 2px, transparent 2px 60px) right top / 16px 100% no-repeat,
    repeating-linear-gradient(to bottom, rgba(255, 255, 255, 0.88) 0 1.5px, transparent 1.5px 12px) right top / 8px 100% no-repeat;
  filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.3));
}
.ruler__fill {
  position: absolute;
  right: 0;
  top: 0;
  bottom: 0;
  width: 3px;
  border-radius: 3px;
  background: var(--color-9);
  transform-origin: 50% 0;
  transform: scaleY(var(--p, 0));
}
.ruler__thumb {
  position: absolute;
  right: 28px;
  top: calc(var(--p, 0) * 100%);
  translate: 0 -50%;
  padding: 5px 11px;
  border-radius: 999px;
  background: #ffffff;
  color: var(--color-2);
  font-family: var(--font-1);
  font-size: 12.5px;
  font-weight: 700;
  font-variant-numeric: tabular-nums;
  white-space: nowrap;
  box-shadow: 0 6px 18px -6px rgba(35, 33, 66, 0.28), inset 0 0 0 1px color-mix(in srgb, var(--color-5) 18%, transparent);
}
.cc-visit__steps {
  display: grid;
}
.vstep {
  min-height: 52svh;
  display: flex;
  flex-direction: column;
  justify-content: center;
  gap: 14px;
  padding: 40px 0;
  border-bottom: 1px solid color-mix(in srgb, var(--color-2) 14%, transparent);
  transition: opacity .55s cubic-bezier(.16, 1, .3, 1);
}
.vstep:last-child { border-bottom: 0; }
.cc-visit-ready .vstep { opacity: 0.34; }
.cc-visit-ready .vstep.is-on { opacity: 1; }
.vstep__title {
  font-family: var(--font-1);
  font-size: clamp(28px, 3vw, 46px);
  font-weight: 600;
  line-height: 1.1;
  letter-spacing: -0.03em;
  color: var(--color-2);
}
.vstep > p {
  max-width: 44ch;
  font-size: 17px;
  line-height: 1.58;
  color: var(--color-4);
}
.vstep__list {
  display: grid;
  gap: 10px;
  margin-top: 6px;
}
.vstep__list li {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 15.5px;
  font-weight: 500;
  color: var(--color-2);
}
.vstep__tick {
  flex: none;
  width: 24px;
  height: 24px;
  border-radius: 50%;
  background: #e4f6f0;
  color: #134e4a;
  display: grid;
  place-items: center;
}
@media (max-width: 860px) {
  .cc-visit__head { grid-template-columns: 1fr; }
  .cc-visit__head .m-text { justify-self: start; }
  .cc-visit__in { grid-template-columns: 1fr; gap: 20px; }
  .cc-visit__media {
    top: calc(var(--navigation-height, 74px) + 8px);
    height: 30svh;
    min-height: 210px;
    z-index: 3;
  }
  .cc-visit__num { left: 16px; bottom: 12px; font-size: 40px; }
  .ruler { top: 18px; bottom: 18px; right: 16px; }
  .vstep { min-height: 0; padding: 22px 0; }
}
@media (prefers-reduced-motion: reduce) {
  .cc-visit__img + .cc-visit__img { display: none; }
  .cc-visit-ready .vstep { opacity: 1; }
  .ruler { display: none; }
}
}
</style>
<style data-8b-part="section:catcare-fx">
@layer sections {
/* FigCraft Hero Interactive Parallax & Mascots */
.hero__fx { position: absolute; inset: 0; z-index: 3; pointer-events: none; overflow: visible; }
.fx-item { position: absolute; }
.fx-rings {
  left: calc(50% - clamp(560px, 44vw, 650px));
  top: calc(var(--navigation-height, 88px) + 14px);
  width: 224px;
  height: 224px;
  background: repeating-radial-gradient(circle, transparent 0 17px, color-mix(in srgb, var(--color-5) 22%, transparent) 17px 18.5px);
  -webkit-mask: radial-gradient(circle, #000 0, transparent 68%);
  mask: radial-gradient(circle, #000 0, transparent 68%);
}
.fx-mascot { pointer-events: auto; cursor: pointer; }
.fx-cat {
  left: calc(50% - clamp(518px, 41vw, 595px));
  top: calc(var(--navigation-height, 88px) + 66px);
  width: 136px;
}
.fx-dog {
  left: calc(50% + clamp(395px, 36.5vw, 505px));
  top: calc(var(--navigation-height, 88px) + 114px);
  width: 132px;
}
.fx-mascot svg { display: block; width: 100%; height: auto; overflow: visible; transition: transform .55s cubic-bezier(.16, 1, .3, 1); }
.fx-mascot .fx-eyes { transform-box: fill-box; transform-origin: center; }
.fx-mascot .fx-grin, .fx-mascot .fx-tongue { opacity: 0; transition: opacity .22s ease; }
.fx-mascot .fx-smile { transition: opacity .22s ease; }
.fx-mascot .fx-twinkle { transform-box: fill-box; transform-origin: center; transition: transform .48s cubic-bezier(.16, 1, .3, 1); }
@media (hover: hover) {
  .fx-mascot:hover .fx-grin, .fx-mascot:hover .fx-tongue { opacity: 1; }
  .fx-mascot:hover .fx-smile { opacity: 0; }
  .fx-cat:hover svg { transform: rotate(-6deg) scale(1.06); }
  .fx-dog:hover svg { transform: rotate(6deg) scale(1.06); }
  .fx-mascot:hover .fx-twinkle { transform: scale(1.45) rotate(45deg); }
}

.fx-ticket {
  left: calc(50% - clamp(522px, 41vw, 588px));
  top: calc(var(--navigation-height, 88px) + 258px);
}
.fx-ticket__in {
  display: grid;
  gap: 2px;
  padding: 11px 36px 11px 18px;
  border-radius: 15px;
  rotate: -5deg;
  font-size: 12px;
  color: var(--color-2);
  border: 2px solid var(--color-2);
  background:
    repeating-linear-gradient(135deg, color-mix(in srgb, var(--color-2) 20%, transparent) 0 1.5px, transparent 1.5px 5px) right / 22px 100% no-repeat,
    var(--color-9);
  -webkit-mask:
    radial-gradient(circle 7px at 0 50%, #0000 97%, #000) left / 51% 100% no-repeat,
    radial-gradient(circle 7px at 100% 50%, #0000 97%, #000) right / 51% 100% no-repeat;
  mask:
    radial-gradient(circle 7px at 0 50%, #0000 97%, #000) left / 51% 100% no-repeat,
    radial-gradient(circle 7px at 100% 50%, #0000 97%, #000) right / 51% 100% no-repeat;
  box-shadow: 0 12px 28px -12px rgba(35, 33, 66, 0.2);
}
.fx-ticket__in span { font-size: 10px; font-weight: 700; letter-spacing: .1em; text-transform: uppercase; opacity: .78; }
.fx-ticket__in b { font-size: 14.5px; letter-spacing: -.02em; }

.fx-slicker {
  left: calc(50% + clamp(392px, 36.5vw, 510px));
  top: calc(var(--navigation-height, 88px) + 272px);
  width: 174px;
}
.fx-slicker svg { display: block; width: 100%; height: auto; overflow: visible; rotate: -8deg; }
.fx-fluff { transform-box: fill-box; transform-origin: 50% 100%; }

.fx-spark { width: 22px; height: 22px; }
.fx-spark svg { width: 100%; height: 100%; transform-origin: center; }
.fx-spark--1 { left: calc(50% - clamp(405px, 34vw, 465px)); top: calc(var(--navigation-height, 88px) + 38px); color: var(--color-10); }
.fx-spark--2 { left: calc(50% + clamp(392px, 34vw, 458px)); top: calc(var(--navigation-height, 88px) + 64px); width: 17px; height: 17px; color: var(--color-5); }
.fx-spark--3 { left: calc(50% + clamp(355px, 31vw, 418px)); top: calc(var(--navigation-height, 88px) + 342px); width: 16px; height: 16px; color: var(--color-9); }

@media (prefers-reduced-motion: no-preference) {
  .fx-cat__in { animation: cc-bob 5.2s ease-in-out infinite alternate; --r0: -3deg; --r1: 3deg; }
  .fx-dog__in { animation: cc-bob 5.8s ease-in-out infinite alternate; --r0: 3deg; --r1: -3deg; }
  .fx-slicker__in { animation: cc-bob 6.2s ease-in-out infinite alternate; --r0: 2deg; --r1: -2deg; }
  .fx-mascot .fx-eyes { animation: cc-blink 5.5s infinite; }
  .fx-dog .fx-eyes { animation-delay: 1.9s; }
  .fx-mascot.is-pop svg { animation: cc-fx-pop .56s cubic-bezier(.16, 1, .3, 1); }
  .fx-fluff { animation: cc-squish 3.4s ease-in-out infinite; }
  .fx-spark svg { animation: cc-twinkle 2.8s ease-in-out infinite; }
  .fx-spark--2 svg { animation-delay: .8s; }
  .fx-spark--3 svg { animation-delay: 1.5s; }
}
.hero__fx.is-fx-still .fx-cat__in,
.hero__fx.is-fx-still .fx-dog__in,
.hero__fx.is-fx-still .fx-slicker__in,
.hero__fx.is-fx-still .fx-mascot .fx-eyes,
.hero__fx.is-fx-still .fx-fluff,
.hero__fx.is-fx-still .fx-spark svg {
  animation-play-state: paused;
}

@keyframes cc-bob { from { transform: translateY(-6px) rotate(var(--r0, -2deg)); } to { transform: translateY(6px) rotate(var(--r1, 2deg)); } }
@keyframes cc-blink { 0%, 93%, 100% { transform: scaleY(1); } 96% { transform: scaleY(.08); } }
@keyframes cc-fx-pop { 30% { transform: scale(1.16, .86); } 60% { transform: scale(.94, 1.07); } 100% { transform: scale(1); } }
@keyframes cc-squish { 0%, 100% { transform: scale(1, 1); } 50% { transform: scale(1.04, .92); } }
@keyframes cc-twinkle { 0%, 100% { transform: scale(.65) rotate(0deg); opacity: .55; } 50% { transform: scale(1.1) rotate(45deg); opacity: 1; } }

.cc-burst {
  position: fixed;
  left: 0;
  top: 0;
  width: 22px;
  height: 22px;
  margin: -11px 0 0 -11px;
  pointer-events: none;
  z-index: 80;
  animation: cc-burst-fly .85s cubic-bezier(.16, 1, .3, 1) forwards;
}
@keyframes cc-burst-fly {
  0% { opacity: 0; transform: translate3d(var(--bx0, 0px), var(--by0, 0px), 0) scale(.2) rotate(0deg); }
  25% { opacity: 1; }
  100% { opacity: 0; transform: translate3d(var(--bx1, 40px), var(--by1, -40px), 0) scale(.95) rotate(135deg); }
}

@media (max-width: 1220px) {
  .fx-rings, .fx-ticket, .fx-slicker, .fx-spark--3 { display: none; }
  .fx-cat { left: 16px; top: calc(var(--navigation-height, 88px) + 12px); width: 88px; }
  .fx-dog { left: auto; right: 16px; top: calc(var(--navigation-height, 88px) + 12px); width: 86px; }
  .fx-spark--1 { left: 112px; top: calc(var(--navigation-height, 88px) + 18px); }
  .fx-spark--2 { left: auto; right: 110px; top: calc(var(--navigation-height, 88px) + 20px); }
}
@media (max-width: 820px) {
  .fx-cat { left: 14px; top: calc(var(--navigation-height, 74px) + 6px); width: 62px; }
  .fx-dog { left: auto; right: 14px; top: calc(var(--navigation-height, 74px) + 6px); width: 60px; }
  .fx-spark--1 { left: 82px; top: calc(var(--navigation-height, 74px) + 12px); width: 16px; }
  .fx-spark--2 { left: auto; right: 80px; top: calc(var(--navigation-height, 74px) + 12px); width: 16px; }
}
@media (max-width: 520px) {
  .fx-cat { left: 10px; top: calc(var(--navigation-height, 70px) + 4px); width: 48px; }
  .fx-dog { right: 10px; top: calc(var(--navigation-height, 70px) + 4px); width: 46px; }
  .fx-spark--1, .fx-spark--2 { display: none; }
}

/* FigCraft Scroll Illustration Bands (Tube Ribbon, Walking Cat, Surfing Dog) */
.cc-band {
  position: relative;
  width: 100%;
  overflow-x: clip;
  padding-block: clamp(8px, 1.8vw, 24px);
  pointer-events: none;
}
.cc-band__inner {
  position: relative;
  left: 0;
  width: 100%;
  translate: none;
}
.cc-band svg { display: block; width: 100%; height: auto; overflow: visible; }
.cc-band .paste__l { fill: none; stroke-linecap: round; stroke-dasharray: 1 2; stroke-dashoffset: 0; }
.cc-band .paste__o { fill: none; stroke: var(--color-2); stroke-width: 2.6; stroke-linecap: round; stroke-linejoin: round; }
.cc-band .cc-bubble { fill: #ffffff; stroke-width: 2; }
@media (max-width: 760px) {
  .cc-band__inner { width: 100%; min-width: 0; left: 0; translate: none; }
}

.cc-band .cc-wave-fill {
  fill: var(--color-3);
  stroke: none;
}
.cc-band--comb {
  position: relative;
  z-index: 1;
  background: #ffffff;
  padding: clamp(16px, 2.2vw, 34px) 0 0;
  margin-bottom: -2px;
}
.cc-band--relief {
  position: relative;
  z-index: 1;
  background: #ffffff;
  padding: clamp(44px, 5vw, 76px) 0 0;
  margin-bottom: -2px;
}
}
</style>
<style data-8b-part="section:tim">
@layer sections {
#tim {
  position: relative;
  padding: clamp(28px, 3vw, 40px) 0 clamp(56px, 6vw, 84px);
  background: var(--color-1);
  color: var(--color-2);
  overflow-x: clip;
  scroll-margin-top: var(--navigation-height, 76px);
}
#tim .tim-head {
  position: relative;
  z-index: 4;
  display: flex;
  flex-wrap: wrap;
  align-items: end;
  justify-content: space-between;
  gap: 20px 36px;
}
#tim .tim-head__copy { flex: 1 1 560px; max-width: 78ch; }
#tim .tim-head .m-text-2 { font-size: clamp(32px, 3.6vw, 48px); line-height: 1.1; }
#tim .tim-head .m-text { color: var(--color-4); margin-top: 6px; max-width: 64ch; }
#tim .tim-stage {
  position: relative;
  margin-top: clamp(-52px, -3.2vw, -22px);
  padding-top: 0;
}
/* Live Walking Cat + 5-layer ribbon mounted across the top of the hanging badges */
#tim .tim-ribbon {
  position: absolute;
  top: 0;
  left: 50%;
  z-index: 3;
  width: 100vw;
  translate: -50% 0;
  padding: 0;
  pointer-events: none;
}
#tim .tim-ribbon .cc-band__inner {
  left: 0;
  width: 100%;
  translate: none;
}
#tim .tim-ribbon .tim-guide {
  fill: none;
  stroke: #d8cffc;
  stroke-width: 4;
  stroke-dasharray: 9 9;
  stroke-linecap: round;
}
#tim .tim-badges {
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: clamp(14px, 2vw, 28px);
  padding-top: 0;
}
#tim .tim-badge {
  position: relative;
  display: flex;
  flex-direction: column;
  padding-top: var(--badge-drop, 168px);
  transform-origin: 50% 120px;
  will-change: transform;
}
/* Slight center breathing room on desktop so the Walking Cat rides gracefully between cards 2 & 3 */
@media (min-width: 961px) {
  #tim .tim-badges {
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr) minmax(0, 1fr) minmax(0, 1fr);
    column-gap: clamp(18px, 2.2vw, 32px);
    align-items: start;
  }
  #tim .tim-badge:nth-child(2) { margin-right: clamp(10px, 1.4vw, 22px); }
  #tim .tim-badge:nth-child(3) { margin-left: clamp(10px, 1.4vw, 22px); }
}
/* Strap, clasp, and card swing together from the ribbon anchor so nothing detaches */
#tim .tim-badge__body {
  position: relative;
  display: flex;
  flex-direction: column;
  flex: 1;
  padding-top: 44px;
  transform-origin: 50% -18px;
  rotate: calc(var(--a, 0) * 1deg);
  transition: filter .25s ease;
}
#tim .tim-badge__strap {
  position: absolute;
  left: 50%;
  top: -18px;
  width: 18px;
  height: 62px;
  margin-left: -9px;
  border-radius: 3px;
  background:
    linear-gradient(90deg, rgba(0, 0, 0, 0.2), transparent 24% 76%, rgba(0, 0, 0, 0.2)),
    repeating-linear-gradient(0deg, var(--lan, #6e56cf) 0 14px, color-mix(in srgb, var(--lan, #6e56cf) 72%, #ffffff) 14px 16px);
  border: 1.5px solid #232142;
  border-top: 0;
  z-index: 1;
}
#tim .tim-badge__clasp {
  position: absolute;
  left: 50%;
  top: 24px;
  z-index: 3;
  width: 30px;
  height: 36px;
  margin-left: -15px;
  filter: drop-shadow(0 2px 3px rgba(35, 33, 66, 0.26));
}
#tim .tim-badge__card {
  position: relative;
  display: flex;
  flex-direction: column;
  flex: 1;
  container-type: inline-size;
  overflow: clip;
  padding: 0 0 16px;
  border-radius: 24px;
  background: #ffffff;
  color: var(--color-2);
  border: 1.5px solid #dcd8f5;
  box-shadow: 0 26px 52px -28px rgba(35, 33, 66, 0.34);
  transition: box-shadow .3s ease, border-color .3s ease;
}
/* Holographic light sheen that slides over the card as it swings (Mintbloom Dental) */
#tim .tim-badge__card::after {
  content: '';
  position: absolute;
  inset: 0;
  border-radius: inherit;
  pointer-events: none;
  background: linear-gradient(105deg, transparent 40%, rgba(255, 255, 255, 0.36) 50%, transparent 60%) calc(var(--a, 0) * 13%) 0 / 250% 100% no-repeat;
}
@media (hover: hover) {
  #tim .tim-badge__card:hover {
    border-color: var(--lan, #6e56cf);
    box-shadow: 0 30px 60px -26px rgba(35, 33, 66, 0.42);
  }
}
#tim .tim-badge__band {
  position: relative;
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 8px;
  height: 62px;
  padding: 0 16px 10px;
  background:
    repeating-linear-gradient(135deg, rgba(255, 255, 255, 0.09) 0 1.5px, transparent 1.5px 7px),
    radial-gradient(120% 140% at 0 0, rgba(255, 255, 255, 0.18), transparent 60%),
    var(--lan, #6e56cf);
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.28), inset 0 -10px 16px -12px rgba(0, 0, 0, 0.28);
  color: #ffffff;
}
#tim .tim-badge__band::before {
  content: '';
  position: absolute;
  top: 11px;
  left: 50%;
  width: 48px;
  height: 9px;
  margin-left: -24px;
  border-radius: 999px;
  background: var(--color-1);
  box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.25);
}
#tim .tim-badge__org {
  font-size: 12px;
  font-weight: 700;
  letter-spacing: -0.01em;
  white-space: nowrap;
}
#tim .tim-badge__kind {
  padding: 3px 9px;
  border-radius: 999px;
  background: #ffffff;
  color: var(--lan, #6e56cf);
  font-size: 10.5px;
  font-weight: 800;
  letter-spacing: 0.07em;
  text-transform: uppercase;
  white-space: nowrap;
}
@container (max-width: 225px) {
  #tim .tim-badge__org { font-size: 11px; }
}
#tim .tim-badge__photo {
  position: relative;
  margin: 12px 12px 0;
  aspect-ratio: 4 / 3.35;
  border-radius: 16px;
  overflow: clip;
  display: grid;
  place-items: end center;
  padding: 10px 10px 0;
  background: var(--tone, #ede9fe);
}
#tim .tim-badge__photo img {
  width: 100%;
  height: 100%;
  max-width: 164px;
  max-height: 164px;
  object-fit: contain;
  object-position: center bottom;
  display: block;
}
#tim .tim-badge__holo {
  display: grid;
  place-items: center;
  flex: none;
  width: 22px;
  height: 22px;
  border-radius: 50%;
  color: #232142;
  background: conic-gradient(from calc(40deg + var(--a, 0) * 22deg), #c9f2e3, #d9e6ff, #f6d9f0, #fdf1c7, #c9f2e3);
  box-shadow: inset 0 0 0 1.5px rgba(255, 255, 255, 0.85), 0 3px 8px -3px rgba(35, 33, 66, 0.35);
}
#tim .tim-badge__name {
  margin-top: 14px;
  padding-inline: 16px;
  font-size: clamp(16.5px, 1.3vw, 18.5px);
  font-weight: 700;
  line-height: 1.24;
  letter-spacing: -0.02em;
  color: var(--color-2);
  text-wrap: balance;
}
#tim .tim-badge__role {
  margin-top: 4px;
  margin-bottom: 10px;
  padding-inline: 16px;
  font-size: 13px;
  line-height: 1.38;
  color: var(--color-4);
}
#tim .tim-badge__pill {
  display: block;
  margin: auto 16px 0;
  padding: 6px 10px;
  border-radius: 10px;
  background: var(--pill-bg, #e4f6f0);
  color: var(--pill-fg, #134e4a);
  font-size: 11.5px;
  font-weight: 700;
  line-height: 1.3;
}
#tim .tim-badge__foot {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
  margin: 12px 16px 0;
  padding-top: 11px;
  border-top: 1.5px dashed #dcd8f5;
}
#tim .tim-badge__meta {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  min-width: 0;
}
#tim .tim-badge__qr {
  width: 22px;
  height: 22px;
  color: var(--color-2);
  flex: none;
}
#tim .tim-badge__id {
  font-size: 11px;
  font-weight: 600;
  letter-spacing: 0.06em;
  color: var(--color-4);
  font-variant-numeric: tabular-nums;
  white-space: nowrap;
}
@media (min-width: 961px) {
  #tim .tim-badge__name { min-block-size: 2.48em; }
  #tim .tim-badge__role { min-block-size: 2.76em; }
  #tim .tim-badge__pill {
    display: flex;
    align-items: center;
    min-block-size: 3.1em;
  }
}
@media (max-width: 960px) {
  #tim .tim-ribbon { display: none; }
  #tim .tim-stage { margin-top: 20px; padding-top: 0; }
  #tim .tim-badges {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px 16px;
    align-items: stretch;
  }
  #tim .tim-badge { padding-top: 0; }
  #tim .tim-badge__body { padding-top: 0; rotate: 0deg; }
  #tim .tim-badge__strap, #tim .tim-badge__clasp { display: none; }
}
@media (max-width: 560px) {
  #tim .tim-badges {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px 10px;
  }
  #tim .tim-badge__card { padding: 0 0 12px; border-radius: 18px; }
  #tim .tim-badge__band { height: 48px; padding: 0 10px 8px; gap: 6px; }
  #tim .tim-badge__band::before { top: 8px; width: 34px; height: 6px; margin-left: -17px; }
  #tim .tim-badge__org { font-size: 10.5px; }
  #tim .tim-badge__kind { padding: 2px 7px; font-size: 9px; letter-spacing: 0.05em; }
  #tim .tim-badge__photo {
    margin: 9px 9px 0;
    aspect-ratio: 4 / 3.4;
    border-radius: 12px;
    padding: 8px 6px 0;
  }
  #tim .tim-badge__name {
    margin-top: 10px;
    padding-inline: 10px;
    font-size: 13.5px;
    line-height: 1.24;
  }
  #tim .tim-badge__role {
    margin-top: 3px;
    margin-bottom: 8px;
    padding-inline: 10px;
    font-size: 11px;
    line-height: 1.32;
  }
  #tim .tim-badge__pill {
    margin: auto 10px 0;
    padding: 5px 7px;
    border-radius: 8px;
    font-size: 10px;
    line-height: 1.28;
  }
  #tim .tim-badge__foot {
    margin: 10px 10px 0;
    padding-top: 9px;
    gap: 6px;
  }
  #tim .tim-badge__meta { gap: 4px; }
  #tim .tim-badge__qr { width: 17px; height: 17px; }
  #tim .tim-badge__id { font-size: 9.5px; letter-spacing: 0.04em; }
  #tim .tim-badge__holo { width: 18px; height: 18px; }
  #tim .tim-badge__holo svg { width: 10px; height: 10px; }
}
#tim .tim-stage.is-ribbon-synced .tim-badge {
  opacity: 0;
  pointer-events: none;
  transform-origin: 50% var(--badge-drop, 168px);
}
#tim .tim-stage.is-ribbon-synced .tim-badge.is-revealed {
  pointer-events: auto;
}
#tim .tim-stage.is-ribbon-synced .tim-badge__card {
  transform-origin: 50% 0%;
}
@media (max-width: 960px) {
  #tim .tim-stage.is-ribbon-synced .tim-badge {
    opacity: 1 !important;
    pointer-events: auto !important;
    transform: none !important;
    rotate: 0deg !important;
  }
}
@media (prefers-reduced-motion: reduce) {
  #tim .tim-stage.is-ribbon-synced .tim-badge {
    opacity: 1 !important;
    pointer-events: auto !important;
  }
  #tim .tim-badge, #tim .tim-badge__body {
    transform: none !important;
    rotate: 0deg !important;
  }
}
}
</style>
<style data-8b-part="section:patients">
@layer sections {
#patients { padding: var(--space-1) 0; background: #ffffff; overflow-x: clip; }
#patients .pt-pin { display: grid; grid-template-columns: minmax(0, 1fr); align-content: center; gap: clamp(24px, 3.8vw, 52px); }
#patients .pt-head { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 18px 40px; }
#patients .pt-head .m-text-2 { max-width: 12ch; }
#patients .pt-head .m-text { max-width: 42ch; color: var(--color-4); }
#patients .pt-viewport { min-width: 0; overflow-x: auto; scroll-snap-type: x mandatory; scroll-padding-inline: var(--space-2); scrollbar-width: thin; }
#patients .pt-track { display: flex; gap: clamp(14px, 2vw, 28px); width: max-content; padding: 24px var(--space-2) 40px; }
#patients .pt-card { flex: none; display: grid; align-content: start; gap: 14px; width: clamp(240px, 22vw, 295px); scroll-snap-align: center; }
#patients .pt-frame { aspect-ratio: 4 / 5; overflow: hidden; border-radius: var(--radius-1); background: var(--color-3); }
#patients .pt-card:nth-child(3n + 1) .pt-frame { border-radius: var(--radius-1) var(--radius-4) var(--radius-1) var(--radius-1); }
#patients .pt-card:nth-child(3n + 2) .pt-frame { border-radius: 999px 999px var(--radius-1) var(--radius-1); }
#patients .pt-card:nth-child(3n + 3) .pt-frame { border-radius: var(--radius-1) var(--radius-1) var(--radius-4) var(--radius-1); }
#patients .pt-frame img { width: 100%; height: 100%; object-fit: cover; }
#patients .pt-body .m-text { font-size: 15.5px; color: var(--color-4); }
#patients .pt-meta { display: flex; align-items: baseline; justify-content: space-between; gap: 10px; }
#patients .pt-body { display: flex; flex-direction: column; gap: 8px; flex: 1; }
#patients .pt-action {
  margin-top: auto;
  justify-self: start;
  align-self: flex-start;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  min-height: 40px;
  padding: 8px 16px;
  border-radius: 999px;
  border: 1.5px solid #dcd8f5;
  background: #ffffff;
  font-size: 13.5px;
  font-weight: 600;
  color: var(--color-5);
  cursor: pointer;
  box-shadow: 0 4px 12px -6px rgba(35, 33, 66, 0.14);
  transition: background-color .2s ease, border-color .2s ease, color .2s ease, transform .2s cubic-bezier(.16, 1, .3, 1), box-shadow .2s ease;
}
#patients .pt-action svg { width: 14px; height: 14px; flex: none; transition: transform .2s ease; }
#patients .pt-action:hover {
  background: var(--color-5);
  border-color: var(--color-5);
  color: #ffffff;
  transform: translateY(-2px);
  box-shadow: 0 10px 20px -10px rgba(110, 86, 207, 0.5);
}
#patients .pt-action:hover svg { transform: translateX(3px); }
@media (max-width: 720px) {
  #patients .pt-track { gap: 12px; padding: 16px var(--space-2) 28px; }
  #patients .pt-card { width: clamp(192px, 53vw, 224px); gap: 9px; scroll-snap-align: start; }
  #patients .pt-meta .m-text-3 { font-size: 15px; }
  #patients .pt-body .m-text { font-size: 12.5px; line-height: 1.4; }
  #patients .pt-action { min-height: 36px; padding: 6px 12px; font-size: 12px; gap: 6px; }
}
}
</style>
<style data-8b-part="section:prices">
@layer sections {
#prices { padding: clamp(44px, 4.5vw, 60px) 0 clamp(64px, 7vw, 96px); background: var(--color-3); color: var(--color-2); overflow-x: clip; }
#prices :focus-visible { outline-color: var(--color-2); }
#prices .pr-top { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 24px 40px; }
#prices .pr-head { position: relative; display: grid; gap: 16px; max-width: 620px; }
#prices .pr-head .m-text-2 { font-size: clamp(36px, 4.6vw, 64px); color: var(--color-2); }
#prices .pr-head > .m-text { max-width: 48ch; color: var(--color-4); }
#prices .pr-controls { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
#prices .pr-chip {
  display: inline-flex; align-items: center; gap: 8px;
  min-height: 42px; padding: 4px 16px 4px 6px;
  border-radius: 999px; border: 1.5px solid color-mix(in srgb, var(--color-2) 16%, transparent);
  background: #ffffff; color: var(--color-2);
  font-size: 13.5px; font-weight: 600; cursor: pointer;
  box-shadow: 0 4px 12px rgba(35, 33, 66, 0.04);
  transition: background-color .2s ease, border-color .2s ease, color .2s ease, transform .2s ease;
}
#prices .pr-chip:hover { border-color: var(--color-5); transform: translateY(-1px); }
#prices .pr-chip[aria-pressed="true"] { background: var(--color-5); border-color: var(--color-5); color: #ffffff; }
#prices .pr-chip__ic {
  display: grid; place-items: center; width: 28px; height: 28px;
  border-radius: 999px; background: var(--chip-bg, #e9e5ff);
}
#prices .pr-chip__ic svg { width: 17px; height: 17px; }
#prices .pr-cards {
  margin-top: clamp(28px, 3.6vw, 44px);
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 20px;
}
#prices .pr-card {
  display: flex; flex-direction: column;
  border-radius: 22px; background: #ffffff;
  border: 1.5px solid #dcd8f5; overflow: hidden;
  text-decoration: none; color: var(--color-2);
  box-shadow: 0 10px 28px rgba(35, 33, 66, 0.06);
  transition: border-color .25s ease, transform .25s cubic-bezier(.16, 1, .3, 1), box-shadow .25s ease;
}
#prices .pr-card:hover { border-color: var(--color-5); transform: translateY(-3px); box-shadow: 0 18px 36px rgba(35, 33, 66, 0.12); }
#prices .pr-card[hidden] { display: none; }
#prices .pr-media { position: relative; aspect-ratio: 4 / 3; padding: 8px; background: var(--frame-col, #9ec2ff); }
#prices .pr-media img { width: 100%; height: 100%; object-fit: cover; border-radius: 15px; display: block; background: #f5f5ff; }
#prices .pr-media__fallback { width: 100%; height: 100%; border-radius: 15px; background: #f5f5ff; display: grid; place-items: center; color: var(--color-4); font-size: 13px; font-weight: 600; }
#prices .pr-ptag {
  position: absolute; left: 16px; top: 16px;
  display: inline-flex; align-items: center; gap: 6px;
  padding: 4px 11px 4px 6px; border-radius: 999px;
  background: #ffffff; color: var(--color-2);
  font-size: 11.5px; font-weight: 700;
  box-shadow: 0 3px 10px rgba(35, 33, 66, 0.14);
}
#prices .pr-ptag__dot { width: 12px; height: 12px; border-radius: 999px; background: var(--dot-col, #8fd4c1); }
#prices .pr-body { flex: 1; display: flex; flex-direction: column; gap: 6px; padding: 16px 18px 18px; }
#prices .pr-cat { font-size: 11px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: var(--color-5); }
#prices .pr-name { font-size: 17px; font-weight: 700; line-height: 1.25; color: var(--color-2); }
#prices .pr-desc { font-size: 13px; line-height: 1.45; color: var(--color-4); }
#prices .pr-foot { margin-top: auto; padding-top: 12px; display: flex; align-items: center; justify-content: space-between; gap: 10px; }
#prices .pr-price { font-size: 18px; font-weight: 700; color: var(--color-2); white-space: nowrap; }
#prices .pr-stock { padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; white-space: nowrap; background: #e4f6f0; color: #134e4a; }
#prices .pr-stock--low { background: #fef3c7; color: #92400e; }
#prices .pr-note {
  margin-top: 28px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px 24px;
  padding: 18px 22px; border-radius: 20px; background: #ffffff; border: 1.5px solid #dcd8f5; color: var(--color-4); font-size: 14px;
  box-shadow: 0 8px 22px rgba(35, 33, 66, 0.05);
}
#prices .pr-empty { grid-column: 1 / -1; padding: 36px 24px; border-radius: 22px; background: #ffffff; border: 1.5px solid #dcd8f5; text-align: center; color: var(--color-4); }
@media (max-width: 1024px) { #prices .pr-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media (max-width: 640px) {
  #prices .pr-cards { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; margin-top: 20px; }
  #prices .pr-card { border-radius: 14px; }
  #prices .pr-media { aspect-ratio: 1 / 0.85; padding: 4px; }
  #prices .pr-media img, #prices .pr-media__fallback { border-radius: 10px; }
  #prices .pr-body { gap: 3px; padding: 7px 7px 9px; }
  #prices .pr-cat { font-size: 9px; letter-spacing: 0.03em; }
  #prices .pr-name { font-size: 11px; line-height: 1.2; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
  #prices .pr-desc { display: none; }
  #prices .pr-foot { padding-top: 4px; }
  #prices .pr-price { font-size: 11px; }
}
@media (max-width: 350px) {
  #prices .pr-cards { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
}
</style>
<style data-8b-part="section:lokasi">
@layer sections {
#lokasi { padding: clamp(28px, 3vw, 38px) var(--space-2) clamp(56px, 6vw, 84px); }
#lokasi .lk-head { margin-bottom: 14px; }
#lokasi .lk-head .m-text-2 { font-size: clamp(32px, 3.6vw, 48px); }
#lokasi .lk-head .m-text { max-width: 58ch; margin-top: 5px; font-size: 15px; }
#lokasi .lk-grid { display: grid; grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr); gap: clamp(18px, 2.4vw, 28px); align-items: stretch; }
#lokasi .lk-map-card { position: relative; min-height: 360px; height: 100%; border-radius: var(--radius-1); overflow: hidden; border: 1.5px solid #dcd8f5; background: #eceaf8; isolation: isolate; }
#lokasi .lk-map-card iframe { position: absolute; inset: 0; width: 100%; height: 100%; border: 0; display: block; }
#lokasi .lk-map-float { position: absolute; right: 16px; top: 16px; z-index: 2; display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: 999px; background: rgba(255, 255, 255, 0.94); color: #232142; border: 1.5px solid #dcd8f5; font-size: 13px; font-weight: 600; text-decoration: none; backdrop-filter: blur(8px); transition: background-color 0.2s ease, border-color 0.2s ease, transform 0.2s ease; }
#lokasi .lk-map-float:hover { background: #ffffff; border-color: #6e56cf; transform: translateY(-1px); }
#lokasi .lk-info-card { display: flex; flex-direction: column; gap: 9px; padding: clamp(16px, 2vw, 20px) clamp(18px, 2.2vw, 24px); border-radius: var(--radius-1); background: var(--color-1); border: 1.5px solid #dcd8f5; }
#lokasi .lk-sub { font-size: 12.5px; font-weight: 600; color: #134e4a; margin: 0; }
#lokasi .lk-title { font-size: clamp(20px, 2vw, 25px); font-weight: 700; letter-spacing: -0.02em; color: var(--color-2); margin: 2px 0 0; }
#lokasi .lk-box { padding: 9px 13px; border-radius: 14px; background: #f8f8ff; border: 1px solid #e4e0f8; margin: 0; }
#lokasi .lk-box dt { font-size: 11.5px; font-weight: 700; color: #5441b2; margin-bottom: 3px; }
#lokasi .lk-box dd { font-size: 13px; line-height: 1.42; color: var(--color-2); margin: 0; }
#lokasi .lk-landmark { margin-top: 4px; font-size: 12px; line-height: 1.38; color: #5a577a; }
#lokasi .lk-services { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 5px 10px; margin: 0; padding: 0; list-style: none; }
#lokasi .lk-service-item { display: flex; align-items: flex-start; gap: 7px; font-size: 12.5px; line-height: 1.3; color: var(--color-2); }
#lokasi .lk-service-dot { width: 6px; height: 6px; margin-top: 4px; border-radius: 999px; background: #6e56cf; flex-shrink: 0; }
#lokasi .lk-service-sub { display: block; font-size: 11px; color: #5a577a; margin-top: 1px; }
#lokasi .lk-sched-groups { display: grid; gap: 2px; margin: 0; }
#lokasi .lk-sched-row { display: flex; align-items: baseline; justify-content: space-between; gap: 10px; font-size: 12.5px; line-height: 1.38; color: #4d496c; font-variant-numeric: tabular-nums; }
#lokasi .lk-sched-row strong { font-weight: 600; color: var(--color-2); white-space: nowrap; }
#lokasi .lk-sched-link { display: inline-flex; align-items: center; gap: 4px; margin-top: 5px; font-size: 12px; font-weight: 600; color: #5441b2; text-decoration: none; }
#lokasi .lk-sched-link:hover { text-decoration: underline; }
#lokasi .lk-actions { display: grid; grid-template-columns: 1fr; align-items: center; margin-top: auto; padding-top: 2px; }
#lokasi .lk-cta-arrow svg { transition: transform .24s cubic-bezier(.16, 1, .3, 1); }
#lokasi .lk-cta-arrow:hover svg { transform: translateX(4px); }
#lokasi .lk-actions .btn-sel, #lokasi .lk-actions .m-btn-2 { width: 100%; min-height: 50px; height: 50px; justify-content: center; text-align: center; }
#lokasi .lk-note { font-size: 11.5px; line-height: 1.35; color: #5a577a; margin: 0; }
@media (max-width: 960px) {
  #lokasi .lk-grid { grid-template-columns: 1fr; }
  #lokasi .lk-map-card { min-height: 320px; height: 320px; }
  #lokasi .lk-map-card iframe { position: static; }
}
@media (max-width: 480px) {
  #lokasi .lk-services { grid-template-columns: 1fr; }
  #lokasi .lk-actions { grid-template-columns: 1fr; }
}
}
</style>
<style data-8b-part="section:faq">
@layer sections {
#faq { padding: clamp(44px, 4.5vw, 60px) 0 clamp(64px, 7vw, 96px); }
#faq .fq-grid { display: grid; grid-template-columns: minmax(0, .8fr) minmax(0, 1.2fr); gap: clamp(32px, 6vw, 88px); align-items: start; }
#faq .fq-head { display: grid; gap: 18px; }
#faq .fq-head .m-text-2 { font-size: clamp(38px, 4.4vw, 64px); max-width: 10ch; }
#faq .fq-head .m-text { color: var(--color-4); }
#faq .fq-list { border-top: 1.5px solid color-mix(in srgb, var(--color-2) 22%, transparent); }
#faq .fq-item { border-bottom: 1.5px solid color-mix(in srgb, var(--color-2) 22%, transparent); }
#faq .fq-item summary { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 20px 0; cursor: pointer; list-style: none; }
#faq .fq-item summary::-webkit-details-marker { display: none; }
#faq .fq-sign { --m-shape-size: 20px; background: var(--color-5); transition: transform .35s cubic-bezier(.3, .7, .2, 1); }
#faq .fq-item[open] .fq-sign { transform: rotate(45deg); }
#faq .fq-item::details-content {
  interpolate-size: allow-keywords;
  overflow: clip;
  contain: layout;
}
#faq .fq-item:not([open])::details-content { block-size: 0; }
@media (prefers-reduced-motion: no-preference) {
  #faq .fq-item::details-content {
    transition: block-size .28s ease-in-out, content-visibility .28s ease-in-out, display .28s ease-in-out;
    transition-behavior: allow-discrete;
  }
}
#faq .fq-item .m-text { max-width: 62ch; padding: 0 0 22px; color: var(--color-4); }
@media (hover: hover) {
  #faq .fq-item summary:hover .fq-sign { transform: rotate(90deg); }
  #faq .fq-item[open] summary:hover .fq-sign { transform: rotate(135deg); }
}
@media (max-width: 900px) { #faq .fq-grid { grid-template-columns: 1fr; } }
}
</style>
<style data-8b-part="section:contact">
@layer sections {
#contact { padding: var(--space-1) var(--space-2) clamp(40px, 5vw, 72px); }
#contact .ct-panel {
  position: relative;
  max-width: 1280px;
  margin: 0 auto;
  padding: clamp(140px, 15vw, 210px) clamp(20px, 5vw, 72px) clamp(40px, 5vw, 72px);
  background: var(--color-5);
  color: var(--on-accent);
  border-radius: 50% 50% var(--radius-1) var(--radius-1) / 280px 280px var(--radius-1) var(--radius-1);
}
#contact .ct-panel :focus-visible { outline-color: #ffffff; }
#contact .ct-head { display: grid; justify-items: center; gap: 16px; text-align: center; margin-bottom: clamp(36px, 4.5vw, 56px); }
#contact .ct-head .m-text-2 { color: #ffffff; }
#contact .ct-head .m-text { max-width: 48ch; color: rgba(255, 255, 255, 0.92); }
#contact .ct-grid { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr); gap: clamp(28px, 4vw, 60px); align-items: start; }
#contact .ct-photo { aspect-ratio: 16 / 10; overflow: hidden; border-radius: 999px 999px var(--radius-3) var(--radius-3); background: var(--color-3); }
#contact .ct-photo img { width: 100%; height: 100%; object-fit: cover; }
#contact .ct-facts { display: grid; gap: 0; margin-top: 22px; }
#contact .ct-fact { display: grid; grid-template-columns: 128px minmax(0, 1fr); gap: 14px; padding: 14px 0; border-top: 1.5px solid rgba(255, 255, 255, 0.34); }
#contact .ct-fact dt { font-weight: 600; color: #ffffff; }
#contact .ct-fact dd { color: rgba(255, 255, 255, 0.92); }
#contact .ct-form { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px; padding: clamp(20px, 3vw, 34px); border-radius: var(--radius-1); background: var(--color-1); color: var(--color-2); }
#contact .ct-form :focus-visible { outline-color: var(--color-5); }
#contact .ct-form .ct-wide { grid-column: 1 / -1; }
#contact .ct-form .m-text-4 { grid-column: 1 / -1; }
#contact .ct-form .m-btn-3 { justify-self: start; }
@media (max-width: 900px) {
  #contact .ct-panel { padding-top: 112px; border-radius: 50% 50% var(--radius-3) var(--radius-3) / 140px 140px var(--radius-3) var(--radius-3); }
  #contact .ct-grid { grid-template-columns: 1fr; }
  #contact .ct-form { grid-template-columns: 1fr; padding: 18px; }
  #contact .ct-fact { grid-template-columns: 1fr; gap: 4px; }
}
}
</style>
<style data-8b-part="section:footer">
@layer sections {
#footer { padding: 0 var(--space-2) var(--space-2); }
#footer .ft-panel { position: relative; overflow: hidden; display: grid; grid-template-columns: 1.25fr repeat(3, minmax(0, .6fr)); gap: 36px 28px; padding: clamp(36px, 4.8vw, 60px); border-radius: var(--radius-1) var(--radius-1) var(--radius-1) var(--radius-4); background: var(--color-3); }
#footer .ft-brand { display: grid; align-content: start; gap: 16px; }
#footer .ft-brand .m-text-3 { max-width: 20ch; font-size: clamp(22px, 2.2vw, 30px); }
#footer .ft-col { display: grid; align-content: start; gap: 11px; }
#footer .ft-col .m-text-4 { margin-bottom: 4px; font-weight: 600; }
#footer .ft-col .m-link-2 { justify-self: start; }
#footer .ft-base { grid-column: 1 / -1; display: flex; flex-wrap: wrap; gap: 12px 32px; justify-content: space-between; padding-top: 24px; border-top: 1.5px solid color-mix(in srgb, var(--color-2) 20%, transparent); }
#footer .ft-shapes { grid-column: 1 / -1; display: flex; justify-content: flex-end; gap: 10px; }
#footer .ft-shapes span:nth-child(1) { background: var(--color-5); }
#footer .ft-shapes span:nth-child(2) { background: var(--color-6); }
#footer .ft-shapes span:nth-child(3) { background: var(--color-7); }
#footer .ft-shapes span:nth-child(4) { background: var(--color-9); }
@media (max-width: 900px) {
  #footer .ft-panel { grid-template-columns: repeat(2, minmax(0, 1fr)); border-radius: 24px 24px 24px 64px; }
  #footer .ft-brand { grid-column: 1 / -1; }
  #footer .ft-shapes { justify-content: flex-start; }
}
@media (max-width: 560px) {
  #footer .ft-panel { padding: 24px 20px; gap: 22px 16px; border-radius: 20px 20px 20px 44px; }
}
}
</style>
<style data-8b-part="section:pelesir-kit">
@layer sections {
/* Scroll offset so floating header never obscures anchor targets */
section[id] { scroll-margin-top: var(--navigation-height, 76px); }

/* Shared interactive chip & soft badge tokens */
.pk-status-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  min-height: 28px;
  padding: 4px 12px;
  border-radius: 999px;
  background: #E4F6F0;
  color: #134e4a;
  font-size: 13px;
  font-weight: 600;
  line-height: 1;
}
.pk-status-pill::before {
  content: "";
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: #0d9488;
}
.pk-tab-row {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}
.pk-tab {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  min-height: 44px;
  padding: 8px 18px;
  border: 1.5px solid color-mix(in srgb, var(--color-2) 18%, transparent);
  border-radius: 999px;
  background: #ffffff;
  color: var(--color-2);
  font-family: var(--font-1);
  font-size: 14.5px;
  font-weight: 600;
  cursor: pointer;
  transition: background-color .2s ease, border-color .2s ease, color .2s ease, transform .25s cubic-bezier(.16, 1, .3, 1);
}
.pk-tab:hover { border-color: var(--color-5); transform: translateY(-1px); }
.pk-tab[aria-selected="true"],
.pk-tab[aria-pressed="true"] {
  background: var(--color-5);
  border-color: var(--color-5);
  color: #ffffff;
}

/* 1. Bottom Reading Progress Bar + Walking Cat Tracker (.jejak) */
.jejak {
  position: fixed;
  z-index: 44;
  inset: auto 0 0 0;
  height: 7px;
  background: rgba(255, 255, 255, 0.9);
  border-top: 1px solid color-mix(in srgb, var(--color-2) 14%, transparent);
  pointer-events: none;
  display: none;
}
@media (prefers-reduced-motion: no-preference) {
  .jejak.is-ready { display: block; }
}
.jejak__fill {
  display: block;
  width: 100%;
  height: 100%;
  background: repeating-linear-gradient(-45deg, rgba(255, 255, 255, 0.25) 0 6px, transparent 6px 12px), var(--color-5);
  transform-origin: 0 50%;
  transform: scaleX(0);
  will-change: transform;
}
.jejak__cat {
  position: absolute;
  left: 0;
  bottom: 2px;
  width: 44px;
  height: 44px;
  padding: 0;
  border: 0;
  background: transparent;
  cursor: pointer;
  pointer-events: auto;
  transform-origin: 50% 100%;
  will-change: transform;
}
.jejak__cat:focus-visible { outline: 3px solid var(--color-5); outline-offset: 2px; border-radius: 50%; }
.jejak__cat svg { display: block; width: 100%; height: 100%; filter: drop-shadow(0 4px 8px rgba(35, 33, 66, 0.16)); }

/* 2. #kuis — Interactive 3-Step Service & Urgency Matcher */
#kuis {
  padding: clamp(44px, 4.5vw, 60px) 0 clamp(64px, 7vw, 96px);
  background: var(--color-3);
  overflow-x: clip;
}
#kuis .ku-shell {
  display: grid;
  grid-template-columns: minmax(0, 1.15fr) minmax(0, .85fr);
  gap: clamp(28px, 4vw, 56px);
  align-items: start;
  margin-top: clamp(32px, 4vw, 56px);
}
#kuis .ku-form {
  display: grid;
  gap: 20px;
}
#kuis .ku-step {
  margin: 0;
  padding: 22px 24px;
  border: 1.5px solid color-mix(in srgb, var(--color-2) 10%, transparent);
  border-radius: 24px;
  background: #ffffff;
  box-shadow: 0 10px 28px rgba(35, 33, 66, 0.05);
}
#kuis .ku-step legend {
  float: left;
  width: 100%;
  margin: 0 0 14px;
  padding: 0;
  font-family: var(--font-1);
  font-size: 16px;
  font-weight: 600;
  color: var(--color-2);
}
#kuis .ku-step::after { content: ""; display: block; clear: both; }
#kuis .ku-opts {
  clear: both;
  width: 100%;
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}
#kuis .ku-opt {
  position: relative;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  min-height: 46px;
  padding: 8px 16px;
  border: 1.5px solid color-mix(in srgb, var(--color-2) 18%, transparent);
  border-radius: 16px;
  background: var(--color-1);
  color: var(--color-2);
  font-size: 14.5px;
  font-weight: 600;
  cursor: pointer;
  transition: background-color .2s ease, border-color .2s ease, transform .25s cubic-bezier(.16, 1, .3, 1);
}
#kuis .ku-opt:hover { border-color: var(--color-5); transform: translateY(-1px); }
#kuis .ku-opt input {
  position: absolute;
  inset: 0;
  opacity: 0;
  margin: 0;
  cursor: pointer;
}
#kuis .ku-opt:has(:checked) {
  background: var(--color-5);
  border-color: var(--color-5);
  color: #ffffff;
}
#kuis .ku-opt:has(:focus-visible) {
  outline: 3px solid var(--color-2);
  outline-offset: 2px;
}
#kuis .ku-result {
  position: sticky;
  top: 104px;
  display: grid;
  gap: 18px;
  padding: clamp(24px, 3vw, 34px);
  border-radius: 28px;
  background: #ffffff;
  border: 1.5px solid #d4ceee;
  color: var(--color-2);
  box-shadow: 0 18px 42px rgba(35, 33, 66, 0.08);
}
#kuis .ku-result[data-level="darurat"] { background: #fff1f2; border-color: #fecdd3; }
#kuis .ku-result[data-level="segera"] { background: #fffbeb; border-color: #fde68a; }
#kuis .ku-result[data-level="pantau"] { background: #ffffff; border-color: #8fd4c1; }
#kuis .ku-result[data-level="rutin"] { background: #f5f3ff; border-color: #d8cffc; }
#kuis .ku-dots {
  display: flex;
  align-items: center;
  gap: 8px;
}
#kuis .ku-dot {
  width: 24px;
  height: 6px;
  border-radius: 999px;
  background: color-mix(in srgb, var(--color-2) 14%, transparent);
  transition: background-color .25s ease, width .25s ease;
}
#kuis .ku-dot.is-filled {
  width: 34px;
  background: var(--color-5);
}
#kuis .ku-head-row {
  display: flex;
  align-items: center;
  gap: 14px;
}
#kuis .ku-mascot {
  appearance: none;
  flex: none;
  width: 72px;
  height: 62px;
  padding: 0;
  border: 0;
  border-radius: 12px;
  background: transparent;
  display: grid;
  place-items: center;
  cursor: pointer;
  overflow: visible;
  transform-origin: 50% 80%;
  -webkit-tap-highlight-color: transparent;
}
#kuis .ku-mascot:focus-visible {
  outline: 2px solid var(--color-5);
  outline-offset: 4px;
}
#kuis .ku-mascot svg {
  display: block;
  width: 70px;
  height: 60px;
  overflow: visible;
  transition: transform .55s cubic-bezier(.16, 1, .3, 1);
}
@media (hover: hover) {
  #kuis .ku-mascot:hover svg { transform: rotate(-6deg) scale(1.08); }
}
@media (prefers-reduced-motion: no-preference) {
  #kuis .ku-mascot.is-pop svg { animation: cc-fx-pop .56s cubic-bezier(.16, 1, .3, 1); }
}
#kuis .ku-head-copy { display: grid; gap: 2px; min-width: 0; }
#kuis .ku-level {
  font-size: 13.5px;
  font-weight: 800;
  letter-spacing: 0.02em;
  color: #134e4a;
}
#kuis .ku-level-sub {
  font-size: 12.5px;
  font-weight: 500;
  color: var(--color-4);
}
#kuis .ku-result[data-level="darurat"] .ku-level { color: #9f1239; }
#kuis .ku-result[data-level="segera"] .ku-level { color: #92400e; }
#kuis .ku-result[data-level="rutin"] .ku-level { color: #4c35b0; }
#kuis .ku-result .m-text { color: var(--color-4); }
#kuis .ku-actions { display: flex; flex-wrap: wrap; gap: 14px 18px; align-items: center; }
#kuis .ku-reset {
  min-height: 46px;
  padding: 0 18px;
  border: 1.5px solid color-mix(in srgb, var(--color-2) 20%, transparent);
  border-radius: 999px;
  background: #ffffff;
  color: var(--color-2);
  font-size: 14.5px;
  font-weight: 600;
  cursor: pointer;
}
#kuis .ku-reset:hover { background: var(--color-3); border-color: var(--color-5); }
#kuis .ku-caveat {
  font-size: 13.5px;
  line-height: 1.45;
  color: var(--color-4);
}
@media (max-width: 900px) {
  #kuis .ku-shell { grid-template-columns: 1fr; }
  #kuis .ku-result { position: static; }
}

/* 4. #tips — Stacked Sticky Pastel-Framed First-Aid Tips Cards (Light Lavender — tanpa biru gelap) */
#tips {
  padding: clamp(44px, 4.5vw, 60px) 0 clamp(64px, 7vw, 96px);
  background: var(--color-1);
  color: var(--color-2);
  overflow-x: clip;
}
#tips :focus-visible { outline-color: var(--color-5); }
#tips .tp-grid {
  display: grid;
  grid-template-columns: minmax(0, .78fr) minmax(0, 1.22fr);
  gap: clamp(32px, 5vw, 84px);
  align-items: start;
}
#tips .tp-head {
  position: sticky;
  top: 112px;
  display: grid;
  gap: 18px;
  justify-items: start;
}
#tips .tp-head .m-text-2 { color: var(--color-2); font-size: clamp(34px, 4.1vw, 56px); line-height: 1.1; max-width: 13ch; }
#tips .tp-head .m-text { color: var(--color-4); }
#tips .tp-stack {
  display: grid;
  gap: 20px;
  padding-bottom: 12px;
}
#tips .tp-card {
  position: sticky;
  top: calc(96px + var(--tp-i, 0) * 26px);
  display: grid;
  grid-template-columns: minmax(0, 1.45fr) minmax(136px, .55fr);
  gap: 20px;
  align-items: center;
  padding: clamp(24px, 3vw, 34px);
  border-radius: 28px;
  background: #ffffff;
  border: 1.5px solid #dcd8f5;
  color: var(--color-2);
  box-shadow: 0 18px 40px rgba(35, 33, 66, 0.08);
  transform-origin: 50% 0;
}
#tips .tp-card h3 {
  font-size: clamp(22px, 2.2vw, 29px);
  line-height: 1.18;
  letter-spacing: -0.02em;
  margin-bottom: 10px;
}
#tips .tp-card p { color: var(--color-4); }
#tips .tp-stamp {
  display: grid;
  place-items: center;
  aspect-ratio: 1;
  border-radius: 22px;
  background: var(--tp-bg, var(--color-3));
  padding: 18px;
  outline: 2px dashed color-mix(in srgb, var(--color-2) 22%, transparent);
  outline-offset: -8px;
}
#tips .tp-stamp svg { width: 100%; max-width: 96px; height: auto; }
@media (max-width: 900px) {
  #tips .tp-grid { grid-template-columns: 1fr; gap: 22px; }
  #tips .tp-head { position: static; }
  #tips .tp-stack {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
  }
  #tips .tp-card {
    position: static;
    grid-template-columns: 1fr;
    align-content: start;
    gap: 10px;
    padding: 14px 12px;
    border-radius: 18px;
    box-shadow: 0 10px 24px rgba(35, 33, 66, 0.06);
  }
  #tips .tp-stamp {
    order: -1;
    aspect-ratio: 2.2 / 1;
    max-height: 76px;
    padding: 10px;
    border-radius: 14px;
    outline-offset: -5px;
  }
  #tips .tp-stamp svg { max-width: 48px; }
  #tips .tp-card h3 { font-size: 14.5px; line-height: 1.24; margin-bottom: 5px; }
  #tips .tp-card p { font-size: 12px; line-height: 1.4; }
}
@media (max-width: 340px) {
  #tips .tp-stack { grid-template-columns: 1fr; }
}

/* 5. #biaya — Transparent Cost & Catalog Breakdown Bar */
#biaya {
  padding: clamp(44px, 4.5vw, 60px) 0 clamp(40px, 4.5vw, 56px);
  background: #ffffff;
  overflow-x: clip;
}
#biaya .bi-head {
  display: flex;
  flex-wrap: wrap;
  align-items: end;
  justify-content: space-between;
  gap: 20px 32px;
}
#biaya .bi-head .m-text { max-width: 54ch; color: var(--color-4); margin-top: 12px; }
#biaya .bi-total {
  margin-top: 32px;
  display: flex;
  flex-wrap: wrap;
  align-items: baseline;
  justify-content: space-between;
  gap: 10px 24px;
}
#biaya .bi-total strong {
  font-size: clamp(28px, 3.6vw, 44px);
  font-weight: 600;
  letter-spacing: -0.03em;
  color: var(--color-2);
}
#biaya .bi-bar {
  display: flex;
  margin-top: 18px;
  min-height: 124px;
  border-radius: 24px;
  overflow: hidden;
  border: 1.5px solid color-mix(in srgb, var(--color-2) 14%, transparent);
  background: var(--color-1);
}
#biaya .bi-seg {
  position: relative;
  flex: 1 1 calc(var(--bi-p, 50) * 1%);
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  gap: 6px;
  padding: 18px 20px;
  border: 0;
  text-align: left;
  cursor: pointer;
  background: var(--bi-bg, var(--color-3));
  color: var(--bi-fg, var(--color-2));
  transition: flex-basis .55s cubic-bezier(.16, 1, .3, 1), filter .2s ease;
}
#biaya .bi-seg:first-child { border-radius: 22.5px 0 0 22.5px; }
#biaya .bi-seg:last-child { border-radius: 0 22.5px 22.5px 0; }
#biaya .bi-seg + .bi-seg { border-left: 1.5px solid rgba(255, 255, 255, 0.7); }
#biaya .bi-seg:hover { filter: brightness(0.97); }
#biaya .bi-seg:focus-visible { outline: 3px solid var(--color-5); outline-offset: -5px; }
#biaya .bi-seg[aria-pressed="true"] {
  z-index: 1;
  box-shadow: inset 0 0 0 3px var(--color-2);
}
#biaya .bi-seg__name { font-size: 14.5px; font-weight: 600; }
#biaya .bi-seg__pct { font-size: clamp(24px, 2.8vw, 34px); font-weight: 700; line-height: 1; }
#biaya .bi-seg__sub { font-size: 14px; font-weight: 500; opacity: 0.92; }
#biaya .bi-detail {
  margin-top: 16px;
  padding: 16px 20px;
  border-radius: 18px;
  background: var(--color-1);
  color: var(--color-2);
  font-size: 15px;
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
  gap: 10px 24px;
}

#biaya .bi-tickets-stage {
  position: relative;
  margin-top: 28px;
  padding-block: 18px 26px;
}
#biaya .bi-tickets {
  position: relative;
  z-index: 1;
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 24px;
  align-items: start;
}
#biaya .bi-ticket {
  position: relative;
  width: 100%;
  display: flex;
  align-items: center;
  gap: 14px;
  padding: 13px 16px 13px 12px;
  text-align: left;
  cursor: pointer;
  background: #ffffff;
  color: var(--color-2);
  border: 1.5px solid #dcd8f5;
  box-shadow: 0 14px 30px -18px rgba(35, 33, 66, 0.22);
  transition: transform 320ms cubic-bezier(.22, 1.35, .36, 1), border-color 220ms ease, box-shadow 240ms ease;
}
/* Organic asymmetric collage scatter — NOT a flat straight row! */
#biaya .bi-ticket--100 {
  border-radius: 26px 14px 28px 16px;
  transform: translateY(-10px) rotate(-2.5deg);
}
#biaya .bi-ticket--50 {
  border-radius: 16px 28px 14px 26px;
  transform: translateY(16px) rotate(2deg);
}
#biaya .bi-ticket--0 {
  border-radius: 24px 18px 26px 14px;
  transform: translateY(-6px) rotate(-1.7deg);
}
#biaya .bi-ticket:hover,
#biaya .bi-ticket:focus-visible {
  z-index: 3;
  transform: translateY(-8px) rotate(0deg) scale(1.025);
  border-color: var(--color-5);
  box-shadow: 0 22px 38px -18px rgba(110, 86, 207, 0.32);
}
#biaya .bi-ticket[aria-pressed="true"] {
  z-index: 2;
  border-color: var(--color-5);
  box-shadow: 0 0 0 3px color-mix(in srgb, var(--color-5) 22%, transparent), 0 18px 32px -18px rgba(35, 33, 66, 0.26);
}
#biaya .bi-ticket__canvas {
  flex: 0 0 156px;
  display: grid;
  place-items: center;
  padding: 6px;
  border-radius: 12px;
  background: #f8f8ff;
  overflow: visible;
}
#biaya .bi-ticket__svg {
  width: 100%;
  max-width: 144px;
  height: auto;
  display: block;
  overflow: visible;
}
#biaya .bi-part {
  transform-box: view-box;
  transform-origin: center;
  transition: transform 340ms cubic-bezier(.22, 1.4, .36, 1), opacity 240ms ease;
}
#biaya .bi-ticket--100 .bi-part--stamp {
  transform-box: fill-box;
  transform-origin: center;
}
#biaya .bi-ticket--100:hover .bi-part--stamp,
#biaya .bi-ticket--100[aria-pressed="true"] .bi-part--stamp {
  transform: scale(1.18) rotate(-8deg);
}
#biaya .bi-ticket--50:hover .bi-part--left,
#biaya .bi-ticket--50[aria-pressed="true"] .bi-part--left {
  transform: translate(-6px, -2px) rotate(-2.4deg);
}
#biaya .bi-ticket--50:hover .bi-part--right,
#biaya .bi-ticket--50[aria-pressed="true"] .bi-part--right {
  transform: translate(8px, 3px) rotate(3deg);
  opacity: 0.72;
}
#biaya .bi-ticket--0:hover .bi-part--left,
#biaya .bi-ticket--0[aria-pressed="true"] .bi-part--left {
  transform: translate(-4px, 1px) rotate(-2.5deg);
}
#biaya .bi-ticket--0:hover .bi-part--right,
#biaya .bi-ticket--0[aria-pressed="true"] .bi-part--right {
  transform: translate(10px, -2px) rotate(3.2deg);
  opacity: 0.5;
}
#biaya .bi-ticket__copy {
  min-width: 0;
  display: grid;
  gap: 4px;
}
#biaya .bi-ticket__copy h3 {
  font-size: 15px;
  font-weight: 700;
  line-height: 1.25;
  letter-spacing: -0.015em;
  color: var(--color-2);
}
#biaya .bi-ticket__copy p {
  font-size: 12.5px;
  line-height: 1.4;
  color: var(--color-4);
}
#biaya .bi-ticket__more {
  display: grid;
  grid-template-rows: 0fr;
  opacity: 0;
  transition: grid-template-rows 280ms cubic-bezier(.16, 1, .3, 1), opacity 220ms ease;
}
#biaya .bi-ticket__more > span {
  overflow: hidden;
  display: block;
  font-size: 12px;
  line-height: 1.45;
  color: var(--color-2);
  padding-top: 0;
  transition: padding-top 280ms ease;
}
#biaya .bi-ticket[aria-pressed="true"] {
  z-index: 4;
  transform: translateY(-6px) rotate(0deg) scale(1.02);
}
#biaya .bi-ticket[aria-pressed="true"] .bi-ticket__more {
  grid-template-rows: 1fr;
  opacity: 1;
}
#biaya .bi-ticket[aria-pressed="true"] .bi-ticket__more > span {
  padding-top: 7px;
  margin-top: 7px;
  border-top: 1px dashed color-mix(in srgb, var(--color-2) 18%, transparent);
}
@media (max-width: 1060px) {
  #biaya .bi-tickets-stage { padding-block: 4px 8px; }
  #biaya .bi-tickets { grid-template-columns: 1fr; gap: 14px; }
  #biaya .bi-ticket--100,
  #biaya .bi-ticket--50,
  #biaya .bi-ticket--0 { transform: none; border-radius: 18px; }
}
.bi-ticket-detail-mob { display: none; }
@media (max-width: 600px) {
  #biaya .bi-tickets {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 8px;
  }
  #biaya .bi-ticket {
    flex-direction: column;
    align-items: center;
    text-align: center;
    gap: 6px;
    padding: 9px 6px 10px;
    border-radius: 14px;
    transition: opacity .2s ease, border-color .2s ease, transform .2s ease, box-shadow .2s ease, background-color .2s ease;
  }
  #biaya .bi-ticket__canvas {
    flex: none;
    width: 100%;
    padding: 4px;
    border-radius: 9px;
  }
  #biaya .bi-ticket__svg { max-width: 94px; }
  #biaya .bi-ticket__copy h3 { font-size: 11px; line-height: 1.2; }
  #biaya .bi-ticket__copy p { font-size: 9.5px; line-height: 1.28; }
  #biaya .bi-ticket__more { display: none !important; }
  #biaya .bi-tickets.has-active .bi-ticket[aria-pressed="false"] { opacity: 0.68; }
  #biaya .bi-ticket[aria-pressed="true"] {
    border-color: var(--color-5);
    background: #f3effe;
    box-shadow: 0 0 0 2px color-mix(in srgb, var(--color-5) 28%, transparent);
    transform: translateY(-2px);
  }
  .bi-ticket-detail-mob {
    display: grid;
    gap: 5px;
    margin-top: 10px;
    padding: 12px 14px;
    border-radius: 14px;
    background: #f3effe;
    border: 1.5px solid color-mix(in srgb, var(--color-5) 42%, transparent);
    color: var(--color-2);
    animation: bi-tdm-in .22s ease-out;
  }
  .bi-ticket-detail-mob[hidden] { display: none; }
  .bi-ticket-detail-mob__head {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
  }
  .bi-ticket-detail-mob__head strong { font-size: 12.5px; font-weight: 700; color: var(--color-5); }
  .bi-ticket-detail-mob__head span { font-size: 11px; font-weight: 700; color: var(--color-2); opacity: 0.78; }
  .bi-ticket-detail-mob p { font-size: 12px; line-height: 1.45; color: var(--color-4); }
  @keyframes bi-tdm-in { from { opacity: 0; transform: translateY(-4px); } to { opacity: 1; transform: translateY(0); } }
}
@media (prefers-color-scheme: dark) {
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket[aria-pressed="true"] { background: #2d2542; border-color: #a391f7; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .bi-ticket-detail-mob { background: #251f36; border-color: rgba(163, 145, 247, 0.45); color: #f4f2f7; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .bi-ticket-detail-mob__head strong { color: #d8cffc; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .bi-ticket-detail-mob__head span { color: #9be2cf; opacity: 1; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .bi-ticket-detail-mob p { color: #cfcadc; }
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket[aria-pressed="true"] { background: #2d2542; border-color: #a391f7; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .bi-ticket-detail-mob { background: #251f36; border-color: rgba(163, 145, 247, 0.45); color: #f4f2f7; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .bi-ticket-detail-mob__head strong { color: #d8cffc; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .bi-ticket-detail-mob__head span { color: #9be2cf; opacity: 1; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .bi-ticket-detail-mob p { color: #cfcadc; }
@media (prefers-reduced-motion: reduce) {
  #biaya .bi-ticket,
  #biaya .bi-part,
  #biaya .bi-ticket__more,
  #biaya .bi-ticket__more > span { transition: none !important; }
  #biaya .bi-ticket--100,
  #biaya .bi-ticket--50,
  #biaya .bi-ticket--0,
  #biaya .bi-ticket:hover { transform: none !important; }
}
#biaya .bi-note {
  margin-top: 16px;
  font-size: 13.5px;
  color: var(--color-4);
}
@media (max-width: 720px) {
  #biaya .bi-bar { flex-direction: column; min-height: 0; }
  #biaya .bi-seg { flex: none; width: 100%; }
  #biaya .bi-seg:first-child { border-radius: 22.5px 22.5px 0 0; }
  #biaya .bi-seg:last-child { border-radius: 0 0 22.5px 22.5px; }
  #biaya .bi-seg + .bi-seg { border-left: 0; border-top: 1.5px solid rgba(255, 255, 255, 0.7); }
}

/* 6. #jadwal — Live Single-Room Clinic Schedule Preview */
#jadwal {
  padding: clamp(44px, 4.5vw, 60px) 0 clamp(64px, 7vw, 96px);
  background: #ffffff;
  overflow-x: clip;
}
#jadwal .jd-head {
  display: flex;
  flex-wrap: wrap;
  align-items: end;
  justify-content: space-between;
  gap: 18px 36px;
}
#jadwal .jd-head .m-text { max-width: 48ch; color: var(--color-4); }
#jadwal .jd-grid {
  margin-top: clamp(22px, 2.8vw, 32px);
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(248px, 1fr));
  gap: 14px;
}
#jadwal .jd-card {
  display: grid;
  gap: 8px;
  align-content: start;
  padding: 18px 20px;
  border-radius: 22px;
  background: #ffffff;
  border: 1px solid color-mix(in srgb, var(--color-2) 10%, transparent);
  box-shadow: 0 10px 28px rgba(35, 33, 66, 0.05);
}
#jadwal .jd-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
}
#jadwal .jd-day { font-size: 21px; font-weight: 600; color: var(--color-2); }
#jadwal .jd-clock { color: var(--color-5); opacity: 0.8; flex: none; }
#jadwal .jd-wib-note { display: none; }
#jadwal .jd-time { font-size: 16.5px; font-weight: 600; color: var(--color-5); }
#jadwal .jd-meta { font-size: 14.5px; color: var(--color-4); line-height: 1.45; }
@media (max-width: 900px) {
  #jadwal .jd-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }
  #jadwal .jd-card { padding: 14px 12px; border-radius: 18px; }
  #jadwal .jd-day { font-size: 16.5px; }
  #jadwal .jd-time { font-size: 13px; }
  #jadwal .jd-meta { font-size: 12px; }
}
@media (max-width: 600px) {
  #jadwal .jd-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 7px; }
  #jadwal .jd-card { padding: 10px 8px; gap: 4px; border-radius: 14px; }
  #jadwal .jd-day { font-size: 12px; line-height: 1.15; }
  #jadwal .jd-clock { width: 14px; height: 14px; }
  #jadwal .jd-time { font-size: 10.5px; line-height: 1.2; }
  #jadwal .jd-meta { font-size: 10px; line-height: 1.25; }
  #jadwal .jd-wib, #jadwal .jd-room { display: none; }
  #jadwal .jd-wib-note { display: inline; }
}
@media (max-width: 340px) {
  #jadwal .jd-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
#jadwal .jd-empty {
  grid-column: 1 / -1;
  padding: 28px;
  border-radius: 24px;
  background: var(--color-3);
  color: var(--color-2);
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
}

/* 7. #bawa — Interactive Clinic Preparation Checklist */
#bawa {
  padding: clamp(44px, 4.5vw, 60px) 0 clamp(64px, 7vw, 96px);
  background: var(--color-3);
  overflow-x: clip;
}
#bawa .bw-shell {
  margin-top: clamp(30px, 3.8vw, 48px);
  display: grid;
  grid-template-columns: minmax(0, .82fr) minmax(0, 1.18fr);
  gap: clamp(24px, 4vw, 52px);
  align-items: start;
}
#bawa .bw-side {
  display: grid;
  gap: 18px;
  padding: clamp(24px, 3vw, 32px);
  border-radius: 28px;
  background: #ffffff;
  box-shadow: 0 12px 32px rgba(35, 33, 66, 0.06);
}
#bawa .bw-progress-meta {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  gap: 12px;
  font-weight: 600;
}
#bawa .bw-progress {
  appearance: none;
  border: 0 solid;
  width: 100%;
  height: 12px;
  border-radius: 999px;
  background: var(--color-3);
  overflow: clip;
}
#bawa .bw-progress::-webkit-progress-bar { background: transparent; }
#bawa .bw-progress::-webkit-progress-value {
  background: var(--color-5);
  border-radius: 999px;
  transition: inline-size .3s ease;
}
#bawa .bw-progress::-moz-progress-bar {
  background: var(--color-5);
  border-radius: 999px;
}
#bawa .bw-list {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 14px;
}
#bawa .bw-item {
  position: relative;
  display: flex;
  align-items: flex-start;
  gap: 12px;
  min-height: 76px;
  padding: 18px;
  border-radius: 22px;
  background: #ffffff;
  border: 1.5px solid color-mix(in srgb, var(--color-2) 10%, transparent);
  cursor: pointer;
  transition: border-color .2s ease, background-color .2s ease, transform .2s ease;
}
#bawa .bw-item:hover { border-color: var(--color-5); transform: translateY(-1px); }
#bawa .bw-item:has(:checked) {
  background: #E4F6F0;
  border-color: #0d9488;
}
#bawa .bw-item input {
  flex: none;
  width: 22px;
  height: 22px;
  margin-top: 2px;
  accent-color: var(--color-5);
  cursor: pointer;
}
#bawa .bw-item strong { display: block; font-size: 15.5px; color: var(--color-2); line-height: 1.3; }
#bawa .bw-item span { display: block; margin-top: 3px; font-size: 13.5px; color: var(--color-4); line-height: 1.4; }
#bawa .bw-copy-row { display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
#bawa .bw-status { font-size: 14px; font-weight: 600; color: #0f766e; }
@media (max-width: 900px) {
  #bawa .bw-shell { grid-template-columns: 1fr; }
  #bawa .bw-list { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
}
@media (max-width: 560px) {
  #bawa .bw-item { min-height: 0; padding: 12px 10px; gap: 8px; border-radius: 14px; }
  #bawa .bw-item input { width: 18px; height: 18px; }
  #bawa .bw-item strong { font-size: 12.5px; line-height: 1.25; }
  #bawa .bw-item span { font-size: 11px; line-height: 1.3; }
}
@media (max-width: 330px) {
  #bawa .bw-list { grid-template-columns: 1fr; }
}


/* 10. #faq Enhancement
/* 10. #faq Enhancement — Interactive "Tanya Mochi" Mascot Speech Bubble */
#faq .tanya-box {
  margin-top: 24px;
  padding: 24px;
  border-radius: 28px;
  background: var(--color-3);
  border: 1px solid color-mix(in srgb, var(--color-2) 10%, transparent);
  display: grid;
  gap: 16px;
}
#faq .tanya-stage {
  display: flex;
  align-items: center;
  gap: 16px;
}
#faq .tanya-mascot {
  flex: none;
  width: 78px;
  height: 78px;
  padding: 0;
  border: 0;
  background: transparent;
  cursor: pointer;
  transform-origin: 50% 90%;
}
#faq .tanya-mascot svg { display: block; width: 100%; height: 100%; }
#faq .tanya-speech {
  flex: 1 1 auto;
  min-height: 74px;
  padding: 14px 18px;
  border-radius: 20px 20px 20px 6px;
  background: #ffffff;
  color: var(--color-2);
  font-size: 15px;
  line-height: 1.5;
  box-shadow: 0 8px 20px rgba(35, 33, 66, 0.06);
}
#faq .tanya-word {
  display: inline-block;
  margin-right: 0.28em;
  transition: opacity .22s ease, transform .22s ease;
}
#faq .tanya-word.is-dim {
  opacity: 0;
  transform: translateY(4px);
}
#faq .tanya-pills {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}
#faq .tanya-pill {
  min-height: 40px;
  padding: 6px 14px;
  border-radius: 999px;
  border: 1.5px solid color-mix(in srgb, var(--color-2) 16%, transparent);
  background: #ffffff;
  color: var(--color-2);
  font-size: 13.5px;
  font-weight: 600;
  cursor: pointer;
  transition: background-color .2s ease, border-color .2s ease, color .2s ease;
}
#faq .tanya-pill:hover { border-color: var(--color-5); }
#faq .tanya-pill[aria-pressed="true"] {
  background: var(--color-5);
  border-color: var(--color-5);
  color: #ffffff;
}
@media (max-width: 560px) {
  #faq .tanya-stage { flex-direction: column; align-items: flex-start; }
}
}
</style>
<style data-8b-part="theme-and-sel-buttons">
@layer atoms {
/* Selection Frame Button Kit — Bounding box selalu tampil (tanpa kursor mouse), kontras terhadap isi tombol + neon glow halus saat hover! */
.btn-sel {
  position: relative;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  min-height: 52px;
  padding: 12px 26px;
  margin: 4px 6px;
  border-radius: 14px;
  border: 2.2px solid #232142;
  font-family: var(--font-1);
  font-size: 16px;
  font-weight: 700;
  line-height: 1.15;
  text-decoration: none;
  white-space: nowrap;
  cursor: pointer;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
  transition: background-color .18s ease, color .18s ease, box-shadow .2s ease;
}
.btn-sel::before {
  content: "";
  position: absolute;
  inset: -6px;
  border-radius: 8px;
  border: 2.8px solid var(--sel-frame, #4f46e5);
  opacity: 1;
  pointer-events: none;
  transition: box-shadow .2s ease, border-color .18s ease;
}
.btn-sel .sel-h {
  position: absolute;
  width: 10px;
  height: 10px;
  border-radius: 2px;
  background: #ffffff;
  border: 2.4px solid var(--sel-frame, #4f46e5);
  box-shadow: 0 1px 3px rgba(35, 33, 66, 0.16);
  opacity: 1;
  pointer-events: none;
}
.btn-sel .sel-h--tl { top: -10px; left: -10px; }
.btn-sel .sel-h--tr { top: -10px; right: -10px; }
.btn-sel .sel-h--bl { bottom: -10px; left: -10px; }
.btn-sel .sel-h--br { bottom: -10px; right: -10px; }
.btn-sel:hover:not(:disabled) {
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.10);
}
.btn-sel:focus-visible { outline: 2.5px solid var(--sel-frame, #4f46e5); outline-offset: 11px; }

.btn-sel--pink { background: #f2b6df; color: #232142; --sel-frame: #4f46e5; }
.btn-sel--pink:hover:not(:disabled) { background: #e893ce; }
.btn-sel--violet { background: #6e56cf; color: #ffffff; --sel-frame: #e59a00; }
.btn-sel--violet:hover:not(:disabled) { background: #553db8; }
.btn-sel--mint { background: #8fd4c1; color: #134e4a; --sel-frame: #6e56cf; }
.btn-sel--mint:hover:not(:disabled) { background: #6ec4ad; }
.btn-sel--amber { background: #fcd34d; color: #232142; --sel-frame: #2563eb; }
.btn-sel--amber:hover:not(:disabled) { background: #f5bf24; }
.btn-sel--white { background: #ffffff; color: #1e293b; --sel-frame: #2563eb; }
.btn-sel--white:hover:not(:disabled) { background: #eff6ff; }

/* Light/Dark Theme Toggle Button */
.theme-toggle {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-width: 46px;
  height: 46px;
  padding: 0 12px;
  border-radius: 999px;
  border: 1.5px solid var(--surface-line);
  background: var(--surface-card);
  color: var(--color-2);
  font-family: var(--font-1);
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
  transition: border-color .2s ease, background-color .2s ease, transform .18s ease;
}
.theme-toggle:hover { border-color: var(--color-5); transform: translateY(-1px); }
.theme-toggle__opt { display: inline-flex; align-items: center; gap: 6px; }
.theme-toggle__opt--light { display: none; }

@media (prefers-color-scheme: dark) {
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .theme-toggle__opt--dark { display: none; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .theme-toggle__opt--light { display: inline-flex; }
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) .theme-toggle__opt--dark { display: none; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .theme-toggle__opt--light { display: inline-flex; }
:root:has(> head > meta[name="color-scheme"][content="light"]) .theme-toggle__opt--dark { display: inline-flex; }
:root:has(> head > meta[name="color-scheme"][content="light"]) .theme-toggle__opt--light { display: none; }

.nav-drawer__theme {
  width: auto;
  min-height: 44px;
  padding: 0 14px;
  border-radius: 999px;
  justify-content: center;
  background: rgba(255, 255, 255, 0.16);
  border-color: rgba(255, 255, 255, 0.36);
  color: #ffffff;
  font-size: 13px;
}
}

/* Warm Charcoal Glass Dark Mode (Opsi 1 — ambient glow + rim highlights + fixed hover wipes, ZERO dark blue!) */
@layer scenes {
@media (prefers-color-scheme: dark) {
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) body {
    background-color: #131215;
  }
  /* Fixed kinetic wave hover wipes on .m-btn / .m-btn-2 / .m-btn-3 (TANPA neon di state normal!) */
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .m-btn {
    background: #6e56cf;
    color: #ffffff;
    font-weight: 600;
    box-shadow: none;
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .m-btn::before { background: #f4f2f7; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .m-btn:hover { box-shadow: 0 0 22px -2px rgba(163, 145, 247, 0.55); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .m-btn:hover .m-btn__label { color: #131215; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .m-btn-2 {
    background: rgba(255, 255, 255, 0.06);
    color: #f4f2f7;
    border-color: rgba(255, 255, 255, 0.16);
    box-shadow: none;
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .m-btn-2::before { background: #8f79f5; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .m-btn-2:hover { border-color: #a391f7; box-shadow: 0 0 20px -2px rgba(143, 121, 245, 0.5); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .m-btn-2:hover .m-btn__label { color: #131215; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .m-btn-3 { background: #f4f2f7; color: #131215; font-weight: 600; box-shadow: none; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .m-btn-3::before { background: #8f79f5; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .m-btn-3:hover { box-shadow: 0 0 20px -2px rgba(143, 121, 245, 0.55); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .m-btn-3:hover .m-btn__label { color: #131215; }

  /* Selection Frame CTA Buttons — bounding box kontras selalu tampil + neon glow HANYA saat hover */
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .btn-sel {
    border-color: rgba(255, 255, 255, 0.34);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .btn-sel--pink { --sel-frame: #818cf8; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .btn-sel--pink:hover:not(:disabled) { background: #e893ce; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .btn-sel--violet { background: #6e56cf; color: #ffffff; --sel-frame: #fcd34d; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .btn-sel--violet:hover:not(:disabled) { background: #7d66e8; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .btn-sel--mint { --sel-frame: #a391f7; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .btn-sel--mint:hover:not(:disabled) { background: #6ec4ad; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .btn-sel--amber { --sel-frame: #60a5fa; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .btn-sel--amber:hover:not(:disabled) { background: #f5bf24; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .btn-sel--white { background: #25232a; color: #f4f2f7; --sel-frame: #60a5fa; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .btn-sel--white:hover:not(:disabled) { background: #312e3d; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .btn-sel:hover:not(:disabled) {
    box-shadow:
      0 0 0 1px color-mix(in srgb, var(--sel-frame) 45%, transparent),
      0 0 24px color-mix(in srgb, var(--sel-frame) 62%, transparent),
      0 12px 30px -6px color-mix(in srgb, var(--sel-frame) 50%, rgba(0, 0, 0, 0.7));
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .btn-sel:hover:not(:disabled)::before {
    box-shadow: 0 0 16px color-mix(in srgb, var(--sel-frame) 75%, transparent);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .btn-sel .sel-h { background: #1a191e; }

  /* Ambient Mesh Glow (plum/violet + rose + soft mint, ZERO navy!) */
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #opening {
    background-image:
      radial-gradient(ellipse 56% 42% at 14% 16%, rgba(143, 121, 245, 0.22), transparent 68%),
      radial-gradient(ellipse 46% 38% at 86% 20%, rgba(242, 182, 223, 0.14), transparent 65%),
      radial-gradient(ellipse 44% 32% at 52% 58%, rgba(143, 212, 193, 0.10), transparent 66%);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #kuis,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #prices,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #bawa {
    background-color: #1d1b21;
    background-image:
      linear-gradient(to bottom, #1d1b21 0%, transparent 18%),
      radial-gradient(ellipse 48% 55% at 92% 32%, rgba(143, 121, 245, 0.15), transparent 68%),
      radial-gradient(ellipse 42% 48% at 6% 88%, rgba(242, 182, 223, 0.09), transparent 65%);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #tips,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #lokasi {
    background-color: #131215;
    background-image:
      radial-gradient(ellipse 46% 48% at 10% 18%, rgba(143, 212, 193, 0.08), transparent 66%),
      radial-gradient(ellipse 42% 42% at 90% 82%, rgba(143, 121, 245, 0.10), transparent 66%);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya {
    background-color: #18171c;
  }

  /* Frosted Glass Navbar & Controls */
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #navigation {
    background: rgba(19, 18, 21, 0.78);
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .ruler__thumb {
    background: #25232a;
    color: #f4f2f7;
    box-shadow: 0 6px 18px -6px rgba(0, 0, 0, 0.65), inset 0 0 0 1px rgba(255, 255, 255, 0.16);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #navigation .nav__logo {
    background: rgba(37, 35, 42, 0.86);
    border-color: rgba(255, 255, 255, 0.12);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.09), 0 10px 26px rgba(0, 0, 0, 0.45);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #navigation .nav__menu {
    background: rgba(31, 29, 36, 0.88);
    border-color: rgba(255, 255, 255, 0.11);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.07);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #navigation .nav__menu .m-link-2 {
    background-image: linear-gradient(rgba(143, 121, 245, 0.34), rgba(143, 121, 245, 0.34));
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #navigation .nav__toggle,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .theme-toggle {
    background: rgba(37, 35, 42, 0.9);
    border-color: rgba(255, 255, 255, 0.14);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .theme-toggle:hover {
    background: #302d38;
    border-color: #a391f7;
    box-shadow: 0 0 0 3px rgba(143, 121, 245, 0.22);
  }

  /* Hero Studio Glass Card */
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #opening .op-studio {
    background: rgba(37, 35, 42, 0.88);
    border-color: rgba(255, 255, 255, 0.13);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.10), 0 28px 60px -22px rgba(0, 0, 0, 0.7);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #opening .op-studio:focus-within {
    border-color: #a391f7;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12), 0 26px 58px -20px rgba(143, 121, 245, 0.28), 0 0 0 3px rgba(143, 121, 245, 0.22);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #opening .op-studio__bar { background: rgba(45, 42, 52, 0.72); border-bottom-color: rgba(255, 255, 255, 0.09); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #opening .op-species { background: rgba(19, 18, 21, 0.72); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #opening .op-species__btn[aria-pressed="true"] { background: #373342; color: #f4f2f7; box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #opening .op-prompt-chip { background: #2d2a34; border-color: rgba(255, 255, 255, 0.13); color: #f4f2f7; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #opening .op-prompt-chip:hover { background: #3a3546; border-color: #a391f7; color: #ffffff; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #opening .op-studio__foot { background: rgba(23, 22, 27, 0.78); border-top-color: rgba(255, 255, 255, 0.09); }

  /* Frosted Elevated Cards with Rim Highlight + Hover Glow */
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #prices .pr-card,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #prices .pr-note,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #prices .pr-empty,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #prices .pr-chip,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #kuis .ku-step,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #tips .tp-card,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #jadwal .jd-card,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #bawa .bw-side,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #bawa .bw-item,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #faq .tanya-speech,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #faq .tanya-pill,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .pk-ban__chip,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .pk-ban__toggle,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .pk-tab,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .m-field__input,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #kuis .ku-reset {
    background: #25232a;
    border-color: rgba(255, 255, 255, 0.11);
    color: #f4f2f7;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08), 0 16px 36px -20px rgba(0, 0, 0, 0.65);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #prices .pr-card:hover,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #bawa .bw-item:hover {
    background: #2c2933;
    border-color: #a391f7;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.14), 0 20px 38px -14px rgba(143, 121, 245, 0.28);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #prices .pr-chip:hover,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #kuis .ku-opt:hover,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #kuis .ku-reset:hover,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #faq .tanya-pill:hover,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .pk-tab:hover,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .pk-ban__toggle:hover {
    background: #332f3c;
    border-color: #a391f7;
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #prices .pr-chip[aria-pressed="true"],
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #faq .tanya-pill[aria-pressed="true"],
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .pk-tab[aria-pressed="true"],
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .pk-tab[aria-selected="true"] {
    background: #8f79f5;
    border-color: #8f79f5;
    color: #131215;
    font-weight: 700;
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #kuis .ku-opt { background: #2e2b35; border-color: rgba(255, 255, 255, 0.12); color: #f4f2f7; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #kuis .ku-opt:has(:checked) { background: #8f79f5; border-color: #a391f7; color: #131215; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #kuis .ku-result { background: #25232a; border-color: rgba(255, 255, 255, 0.13); box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.1), 0 22px 46px -20px rgba(0, 0, 0, 0.7); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #kuis .ku-result[data-level="darurat"] { background: #2d2024; border-color: rgba(244, 114, 134, 0.35); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #kuis .ku-result[data-level="segera"] { background: #2c271d; border-color: rgba(252, 211, 77, 0.32); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #kuis .ku-result[data-level="pantau"] { background: #212a28; border-color: rgba(143, 212, 193, 0.34); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #kuis .ku-result[data-level="rutin"] { background: #272333; border-color: rgba(163, 145, 247, 0.34); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket { background: #25232a !important; border: 1px solid rgba(255, 255, 255, 0.12); box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket:hover { border-color: rgba(163, 145, 247, 0.42); box-shadow: 0 0 22px -6px rgba(143, 121, 245, 0.35); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket__canvas { background: #1d1b21; border: 1px solid rgba(255, 255, 255, 0.06); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #bawa .bw-item:has(:checked) { background: #222d2a; border-color: #8fd4c1; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .jejak { background: rgba(19, 18, 21, 0.92); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #contact .ct-panel {
    background: #2b2538;
    background-image: radial-gradient(ellipse 65% 45% at 50% 0%, rgba(143, 121, 245, 0.28), transparent 70%);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #contact .ct-form { background: #1d1b21; color: #f4f2f7; box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #footer .ft-panel {
    background-color: #1f1d24;
    background-image: radial-gradient(ellipse 46% 65% at 96% 10%, rgba(143, 121, 245, 0.14), transparent 70%);
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #prices .pr-ptag { background: #1d1b21; color: #f4f2f7; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #prices .pr-media img,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #prices .pr-media__fallback { background: #1d1b21; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .pk-status-pill,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #prices .pr-stock,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .pk-ban__chip--mint small { background: #21302c; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #kuis .ku-level { color: #9be2cf; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #kuis .ku-result[data-level="darurat"] .ku-level { color: #fda4af; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #kuis .ku-result[data-level="segera"] .ku-level { color: #fde68a; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #kuis .ku-result[data-level="rutin"] .ku-level { color: #d8cffc; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .pk-ban__chip small { background: #322f3a; color: #d8cffc; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .nav-drawer__sheet {
    background: rgba(38, 30, 62, 0.86);
    border-color: rgba(163, 145, 247, 0.36);
    box-shadow: 0 -22px 54px rgba(0, 0, 0, 0.48), inset 0 1px 0 rgba(255, 255, 255, 0.14);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .nav-drawer__tile {
    background: rgba(255, 255, 255, 0.08);
    border-color: rgba(163, 145, 247, 0.24);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .nav-drawer__qbtn--chat {
    background: #6e56cf;
    color: #ffffff;
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .nav-drawer__actions .m-btn-3 {
    background: #6e56cf;
    color: #ffffff;
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .fx-ticket__in { color: #232142; border-color: #232142; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket--100 .bi-ticket__svg path[fill="#FFFFFF"] { fill: #232a29; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket--100 .bi-ticket__svg path[fill="#E4F6F0"] { fill: #1e2e2b; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket--100 .bi-ticket__svg path[fill="#8FD4C1"] { fill: #2d4d46; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket--100 .bi-ticket__svg path[fill="#134E4A"] { fill: #9be2cf; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket--100 .bi-ticket__svg path[stroke="#134E4A"] { stroke: #8fd4c1; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket--50 .bi-ticket__svg path[fill="#FFFFFF"] { fill: #2b2720; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket--50 .bi-ticket__svg path[fill="#FEF3C7"] { fill: #352e1e; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket--50 .bi-ticket__svg path[fill="#FDE68A"] { fill: #2c2519; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket--50 .bi-ticket__svg path[fill="#92400E"] { fill: #fde68a; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket--50 .bi-ticket__svg path[stroke="#92400E"] { stroke: #fcd34d; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket--0 .bi-ticket__svg path[fill="#E9E5FF"] { fill: #2d283d; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket--0 .bi-ticket__svg path[fill="#F5F5FF"] { fill: #222029; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket--0 .bi-ticket__svg path[fill="#4C35B0"] { fill: #d8cffc; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket--0 .bi-ticket__svg path[stroke="#4C35B0"] { stroke: #a391f7; }
:root:not(:has(> head > meta[name="color-scheme"][content="light"])) #lokasi .lk-map-card { background: #1d1b21; border-color: #363342; }
:root:not(:has(> head > meta[name="color-scheme"][content="light"])) #lokasi .lk-map-card iframe { filter: invert(0.92) hue-rotate(180deg) brightness(0.90) contrast(0.95) saturate(0.75); }
:root:not(:has(> head > meta[name="color-scheme"][content="light"])) #lokasi .lk-map-float { background: rgba(29, 27, 33, 0.94); color: #f4f2f7; border-color: #3f3b4d; }
:root:not(:has(> head > meta[name="color-scheme"][content="light"])) #lokasi .lk-map-float:hover { background: #2a2732; border-color: #a391f7; box-shadow: 0 0 18px -4px rgba(163, 145, 247, 0.55); }
:root:not(:has(> head > meta[name="color-scheme"][content="light"])) #lokasi .lk-info-card { background: #1d1b21; border-color: #363342; }
:root:not(:has(> head > meta[name="color-scheme"][content="light"])) #lokasi .lk-sub { color: #8fd4c1; }
:root:not(:has(> head > meta[name="color-scheme"][content="light"])) #lokasi .lk-box { background: #25232a; border-color: #3a3745; }
:root:not(:has(> head > meta[name="color-scheme"][content="light"])) #lokasi .lk-box dt { color: #c4b5fd; }
:root:not(:has(> head > meta[name="color-scheme"][content="light"])) #lokasi .lk-landmark,
:root:not(:has(> head > meta[name="color-scheme"][content="light"])) #lokasi .lk-service-sub { color: #b7b1c8; }
:root:not(:has(> head > meta[name="color-scheme"][content="light"])) #lokasi .lk-service-dot { background: #a391f7; }
:root:not(:has(> head > meta[name="color-scheme"][content="light"])) #lokasi .lk-sched-row { color: #c2bdd1; }
:root:not(:has(> head > meta[name="color-scheme"][content="light"])) #lokasi .lk-sched-link { color: #c4b5fd; }
:root:not(:has(> head > meta[name="color-scheme"][content="light"])) #lokasi .lk-note { color: #c2bdd1; }

  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #cara-kerja,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #patients,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #faq,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .cc-band--comb,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .cc-band--relief { background-color: #18171c; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #tim { background-color: #131215; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #tim .tim-ribbon .tim-guide { stroke: rgba(163, 145, 247, 0.34); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #tim .tim-badge__card {
    background: #25232a;
    border-color: rgba(255, 255, 255, 0.12);
    color: #f4f2f7;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08), 0 26px 52px -28px rgba(0, 0, 0, 0.72);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #tim .tim-badge__card::after { opacity: 0.3; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #tim .tim-badge__card:hover {
    border-color: #a391f7;
    box-shadow: 0 0 26px -6px rgba(143, 121, 245, 0.45), 0 26px 52px -28px rgba(0, 0, 0, 0.72);
  }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #tim .tim-badge__band::before { background: #131215; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #tim .tim-badge__strap { border-color: rgba(255, 255, 255, 0.25); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #tim .tim-badge__photo { background: var(--tone-d, #2e2a3c); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #tim .tim-badge__pill { background: var(--pill-bg-d, rgba(255, 255, 255, 0.08)); color: var(--pill-fg-d, #9be2cf); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #tim .tim-badge__foot { border-top-color: rgba(255, 255, 255, 0.14); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #tim .tim-badge__qr { color: #f4f2f7; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #jadwal { background-color: #1d1b21; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket { background: #25232a; border-color: rgba(255, 255, 255, 0.12); box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket:hover { border-color: rgba(163, 145, 247, 0.5); box-shadow: 0 0 22px -6px rgba(143, 121, 245, 0.38); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #biaya .bi-ticket__canvas { background: #1d1b21; border: 1px solid rgba(255, 255, 255, 0.06); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #patients .pt-action { background: #25232a; border-color: rgba(255, 255, 255, 0.14); color: #d8cffc; box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #patients .pt-action:hover { background: #6e56cf; border-color: #a391f7; color: #ffffff; box-shadow: 0 0 20px -4px rgba(143, 121, 245, 0.55); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .lk-box-action { border-top-color: #3a3745; color: #c4b5fd; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .lk-box-action__ic { background: #312b42; color: #c4b5fd; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .lk-box-action:hover { color: #f4f2f7; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .lk-box-action:hover .lk-box-action__ic { background: #8f79f5; color: #131215; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .pr-note-action { background: #1d1b21; border-color: rgba(255, 255, 255, 0.13); color: #f4f2f7; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .pr-note-action__disc { background: #322b46; color: #d8cffc; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .pr-note-action:hover { border-color: #a391f7; background: #282433; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .pr-note-action:hover .pr-note-action__disc { background: #8f79f5; color: #131215; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .fq-ref { background: #25232a; border-color: rgba(255, 255, 255, 0.12); color: #f4f2f7; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .fq-ref__glyph,
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .fq-ref svg { color: #c4b5fd; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .fq-ref:hover { background: #302b3d; border-color: #a391f7; color: #ffffff; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #contact .ct-fact--link { border-top-color: rgba(255, 255, 255, 0.14); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #contact .ct-fact--link:hover { background: rgba(143, 121, 245, 0.14); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #contact .ct-fact__disc { background: rgba(255, 255, 255, 0.09); color: #f4f2f7; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #contact .ct-fact--link:hover .ct-fact__disc { background: #8f79f5; color: #131215; }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) .vstep__tick { background: #20312d; color: #9be2cf; box-shadow: inset 0 0 0 1px rgba(143, 212, 193, 0.28); }
  :root:not(:has(> head > meta[name="color-scheme"][content="light"])) #tips .tp-stamp { opacity: 0.92; outline-color: rgba(35, 33, 66, 0.35); }
}

:root:has(> head > meta[name="color-scheme"][content="dark"]) body { background-color: #131215; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .m-btn {
  background: #6e56cf;
  color: #ffffff;
  font-weight: 600;
  box-shadow: none;
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) .m-btn::before { background: #f4f2f7; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .m-btn:hover { box-shadow: 0 0 22px -2px rgba(163, 145, 247, 0.55); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .m-btn:hover .m-btn__label { color: #131215; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .m-btn-2 {
  background: rgba(255, 255, 255, 0.06);
  color: #f4f2f7;
  border-color: rgba(255, 255, 255, 0.16);
  box-shadow: none;
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) .m-btn-2::before { background: #8f79f5; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .m-btn-2:hover { border-color: #a391f7; box-shadow: 0 0 20px -2px rgba(143, 121, 245, 0.5); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .m-btn-2:hover .m-btn__label { color: #131215; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .m-btn-3 { background: #f4f2f7; color: #131215; font-weight: 600; box-shadow: none; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .m-btn-3::before { background: #8f79f5; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .m-btn-3:hover { box-shadow: 0 0 20px -2px rgba(143, 121, 245, 0.55); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .m-btn-3:hover .m-btn__label { color: #131215; }

:root:has(> head > meta[name="color-scheme"][content="dark"]) .btn-sel {
  border-color: rgba(255, 255, 255, 0.34);
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.35);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) .btn-sel--pink { --sel-frame: #818cf8; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .btn-sel--pink:hover:not(:disabled) { background: #e893ce; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .btn-sel--violet { background: #6e56cf; color: #ffffff; --sel-frame: #fcd34d; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .btn-sel--violet:hover:not(:disabled) { background: #7d66e8; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .btn-sel--mint { --sel-frame: #a391f7; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .btn-sel--mint:hover:not(:disabled) { background: #6ec4ad; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .btn-sel--amber { --sel-frame: #60a5fa; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .btn-sel--amber:hover:not(:disabled) { background: #f5bf24; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .btn-sel--white { background: #25232a; color: #f4f2f7; --sel-frame: #60a5fa; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .btn-sel--white:hover:not(:disabled) { background: #312e3d; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .btn-sel:hover:not(:disabled) {
  box-shadow:
    0 0 0 1px color-mix(in srgb, var(--sel-frame) 45%, transparent),
    0 0 24px color-mix(in srgb, var(--sel-frame) 62%, transparent),
    0 12px 30px -6px color-mix(in srgb, var(--sel-frame) 50%, rgba(0, 0, 0, 0.7));
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) .btn-sel:hover:not(:disabled)::before {
  box-shadow: 0 0 16px color-mix(in srgb, var(--sel-frame) 75%, transparent);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) .btn-sel .sel-h { background: #1a191e; }

:root:has(> head > meta[name="color-scheme"][content="dark"]) #opening {
  background-image:
    radial-gradient(ellipse 56% 42% at 14% 16%, rgba(143, 121, 245, 0.22), transparent 68%),
    radial-gradient(ellipse 46% 38% at 86% 20%, rgba(242, 182, 223, 0.14), transparent 65%),
    radial-gradient(ellipse 44% 32% at 52% 58%, rgba(143, 212, 193, 0.10), transparent 66%);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) #kuis,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #prices,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #bawa {
  background-color: #1d1b21;
  background-image:
    linear-gradient(to bottom, #1d1b21 0%, transparent 18%),
    radial-gradient(ellipse 48% 55% at 92% 32%, rgba(143, 121, 245, 0.15), transparent 68%),
    radial-gradient(ellipse 42% 48% at 6% 88%, rgba(242, 182, 223, 0.09), transparent 65%);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) #tips,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #lokasi {
  background-color: #131215;
  background-image:
    radial-gradient(ellipse 46% 48% at 10% 18%, rgba(143, 212, 193, 0.08), transparent 66%),
    radial-gradient(ellipse 42% 42% at 90% 82%, rgba(143, 121, 245, 0.10), transparent 66%);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya { background-color: #18171c; }

:root:has(> head > meta[name="color-scheme"][content="dark"]) #navigation {
  background: rgba(19, 18, 21, 0.78);
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) .ruler__thumb {
  background: #25232a;
  color: #f4f2f7;
  box-shadow: 0 6px 18px -6px rgba(0, 0, 0, 0.65), inset 0 0 0 1px rgba(255, 255, 255, 0.16);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) #navigation .nav__logo {
  background: rgba(37, 35, 42, 0.86);
  border-color: rgba(255, 255, 255, 0.12);
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.09), 0 10px 26px rgba(0, 0, 0, 0.45);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) #navigation .nav__menu {
  background: rgba(31, 29, 36, 0.88);
  border-color: rgba(255, 255, 255, 0.11);
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.07);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) #navigation .nav__menu .m-link-2 {
  background-image: linear-gradient(rgba(143, 121, 245, 0.34), rgba(143, 121, 245, 0.34));
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) #navigation .nav__toggle,
:root:has(> head > meta[name="color-scheme"][content="dark"]) .theme-toggle {
  background: rgba(37, 35, 42, 0.9);
  border-color: rgba(255, 255, 255, 0.14);
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) .theme-toggle:hover {
  background: #302d38;
  border-color: #a391f7;
  box-shadow: 0 0 0 3px rgba(143, 121, 245, 0.22);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) #opening .op-studio {
  background: rgba(37, 35, 42, 0.88);
  border-color: rgba(255, 255, 255, 0.13);
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.10), 0 28px 60px -22px rgba(0, 0, 0, 0.7);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) #opening .op-studio:focus-within {
  border-color: #a391f7;
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12), 0 26px 58px -20px rgba(143, 121, 245, 0.28), 0 0 0 3px rgba(143, 121, 245, 0.22);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) #opening .op-studio__bar { background: rgba(45, 42, 52, 0.72); border-bottom-color: rgba(255, 255, 255, 0.09); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #opening .op-species { background: rgba(19, 18, 21, 0.72); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #opening .op-species__btn[aria-pressed="true"] { background: #373342; color: #f4f2f7; box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #opening .op-prompt-chip { background: #2d2a34; border-color: rgba(255, 255, 255, 0.13); color: #f4f2f7; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #opening .op-prompt-chip:hover { background: #3a3546; border-color: #a391f7; color: #ffffff; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #opening .op-studio__foot { background: rgba(23, 22, 27, 0.78); border-top-color: rgba(255, 255, 255, 0.09); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #prices .pr-card,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #prices .pr-note,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #prices .pr-empty,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #prices .pr-chip,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #kuis .ku-step,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #tips .tp-card,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #jadwal .jd-card,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #bawa .bw-side,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #bawa .bw-item,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #faq .tanya-speech,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #faq .tanya-pill,
:root:has(> head > meta[name="color-scheme"][content="dark"]) .pk-ban__chip,
:root:has(> head > meta[name="color-scheme"][content="dark"]) .pk-ban__toggle,
:root:has(> head > meta[name="color-scheme"][content="dark"]) .pk-tab,
:root:has(> head > meta[name="color-scheme"][content="dark"]) .m-field__input,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #kuis .ku-reset {
  background: #25232a;
  border-color: rgba(255, 255, 255, 0.11);
  color: #f4f2f7;
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08), 0 16px 36px -20px rgba(0, 0, 0, 0.65);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) #prices .pr-card:hover,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #bawa .bw-item:hover {
  background: #2c2933;
  border-color: #a391f7;
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.14), 0 20px 38px -14px rgba(143, 121, 245, 0.28);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) #prices .pr-chip:hover,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #kuis .ku-opt:hover,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #kuis .ku-reset:hover,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #faq .tanya-pill:hover,
:root:has(> head > meta[name="color-scheme"][content="dark"]) .pk-tab:hover,
:root:has(> head > meta[name="color-scheme"][content="dark"]) .pk-ban__toggle:hover {
  background: #332f3c;
  border-color: #a391f7;
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) #prices .pr-chip[aria-pressed="true"],
:root:has(> head > meta[name="color-scheme"][content="dark"]) #faq .tanya-pill[aria-pressed="true"],
:root:has(> head > meta[name="color-scheme"][content="dark"]) .pk-tab[aria-pressed="true"],
:root:has(> head > meta[name="color-scheme"][content="dark"]) .pk-tab[aria-selected="true"] {
  background: #8f79f5;
  border-color: #8f79f5;
  color: #131215;
  font-weight: 700;
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) #kuis .ku-opt { background: #2e2b35; border-color: rgba(255, 255, 255, 0.12); color: #f4f2f7; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #kuis .ku-opt:has(:checked) { background: #8f79f5; border-color: #a391f7; color: #131215; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #kuis .ku-result { background: #25232a; border-color: rgba(255, 255, 255, 0.13); box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.1), 0 22px 46px -20px rgba(0, 0, 0, 0.7); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #kuis .ku-result[data-level="darurat"] { background: #2d2024; border-color: rgba(244, 114, 134, 0.35); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #kuis .ku-result[data-level="segera"] { background: #2c271d; border-color: rgba(252, 211, 77, 0.32); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #kuis .ku-result[data-level="pantau"] { background: #212a28; border-color: rgba(143, 212, 193, 0.34); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #kuis .ku-result[data-level="rutin"] { background: #272333; border-color: rgba(163, 145, 247, 0.34); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket { background: #25232a !important; border: 1px solid rgba(255, 255, 255, 0.12); box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket:hover { border-color: rgba(163, 145, 247, 0.42); box-shadow: 0 0 22px -6px rgba(143, 121, 245, 0.35); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket__canvas { background: #1d1b21; border: 1px solid rgba(255, 255, 255, 0.06); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #bawa .bw-item:has(:checked) { background: #222d2a; border-color: #8fd4c1; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .jejak { background: rgba(19, 18, 21, 0.92); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #contact .ct-panel {
  background: #2b2538;
  background-image: radial-gradient(ellipse 65% 45% at 50% 0%, rgba(143, 121, 245, 0.28), transparent 70%);
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.12);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) #contact .ct-form { background: #1d1b21; color: #f4f2f7; box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #footer .ft-panel {
  background-color: #1f1d24;
  background-image: radial-gradient(ellipse 46% 65% at 96% 10%, rgba(143, 121, 245, 0.14), transparent 70%);
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) #prices .pr-ptag { background: #1d1b21; color: #f4f2f7; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #prices .pr-media img,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #prices .pr-media__fallback { background: #1d1b21; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .pk-status-pill,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #prices .pr-stock,
:root:has(> head > meta[name="color-scheme"][content="dark"]) .pk-ban__chip--mint small { background: #21302c; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #kuis .ku-level { color: #9be2cf; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #kuis .ku-result[data-level="darurat"] .ku-level { color: #fda4af; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #kuis .ku-result[data-level="segera"] .ku-level { color: #fde68a; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #kuis .ku-result[data-level="rutin"] .ku-level { color: #d8cffc; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .pk-ban__chip small { background: #322f3a; color: #d8cffc; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .nav-drawer__sheet {
  background: rgba(38, 30, 62, 0.86);
  border-color: rgba(163, 145, 247, 0.36);
  box-shadow: 0 -22px 54px rgba(0, 0, 0, 0.48), inset 0 1px 0 rgba(255, 255, 255, 0.14);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) .nav-drawer__tile {
  background: rgba(255, 255, 255, 0.08);
  border-color: rgba(163, 145, 247, 0.24);
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) .nav-drawer__qbtn--chat {
  background: #6e56cf;
  color: #ffffff;
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) .nav-drawer__actions .m-btn-3 {
  background: #6e56cf;
  color: #ffffff;
}
:root:has(> head > meta[name="color-scheme"][content="dark"]) .fx-ticket__in { color: #232142; border-color: #232142; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket--100 .bi-ticket__svg path[fill="#FFFFFF"] { fill: #232a29; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket--100 .bi-ticket__svg path[fill="#E4F6F0"] { fill: #1e2e2b; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket--100 .bi-ticket__svg path[fill="#8FD4C1"] { fill: #2d4d46; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket--100 .bi-ticket__svg path[fill="#134E4A"] { fill: #9be2cf; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket--100 .bi-ticket__svg path[stroke="#134E4A"] { stroke: #8fd4c1; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket--50 .bi-ticket__svg path[fill="#FFFFFF"] { fill: #2b2720; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket--50 .bi-ticket__svg path[fill="#FEF3C7"] { fill: #352e1e; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket--50 .bi-ticket__svg path[fill="#FDE68A"] { fill: #2c2519; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket--50 .bi-ticket__svg path[fill="#92400E"] { fill: #fde68a; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket--50 .bi-ticket__svg path[stroke="#92400E"] { stroke: #fcd34d; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket--0 .bi-ticket__svg path[fill="#E9E5FF"] { fill: #2d283d; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket--0 .bi-ticket__svg path[fill="#F5F5FF"] { fill: #222029; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket--0 .bi-ticket__svg path[fill="#4C35B0"] { fill: #d8cffc; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket--0 .bi-ticket__svg path[stroke="#4C35B0"] { stroke: #a391f7; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #lokasi .lk-map-card { background: #1d1b21; border-color: #363342; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #lokasi .lk-map-card iframe { filter: invert(0.92) hue-rotate(180deg) brightness(0.90) contrast(0.95) saturate(0.75); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #lokasi .lk-map-float { background: rgba(29, 27, 33, 0.94); color: #f4f2f7; border-color: #3f3b4d; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #lokasi .lk-map-float:hover { background: #2a2732; border-color: #a391f7; box-shadow: 0 0 18px -4px rgba(163, 145, 247, 0.55); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #lokasi .lk-info-card { background: #1d1b21; border-color: #363342; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #lokasi .lk-sub { color: #8fd4c1; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #lokasi .lk-box { background: #25232a; border-color: #3a3745; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #lokasi .lk-box dt { color: #c4b5fd; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #lokasi .lk-landmark,
:root:has(> head > meta[name="color-scheme"][content="dark"]) #lokasi .lk-service-sub { color: #b7b1c8; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #lokasi .lk-service-dot { background: #a391f7; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #lokasi .lk-sched-row { color: #c2bdd1; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #lokasi .lk-sched-link { color: #c4b5fd; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #lokasi .lk-note { color: #c2bdd1; }

  :root:has(> head > meta[name="color-scheme"][content="dark"]) #cara-kerja,
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #patients,
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya,
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #faq,
  :root:has(> head > meta[name="color-scheme"][content="dark"]) .cc-band--comb,
  :root:has(> head > meta[name="color-scheme"][content="dark"]) .cc-band--relief { background-color: #18171c; }
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #tim { background-color: #131215; }
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #tim .tim-ribbon .tim-guide { stroke: rgba(163, 145, 247, 0.34); }
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #tim .tim-badge__card {
    background: #25232a;
    border-color: rgba(255, 255, 255, 0.12);
    color: #f4f2f7;
    box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08), 0 26px 52px -28px rgba(0, 0, 0, 0.72);
  }
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #tim .tim-badge__card::after { opacity: 0.3; }
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #tim .tim-badge__card:hover {
    border-color: #a391f7;
    box-shadow: 0 0 26px -6px rgba(143, 121, 245, 0.45), 0 26px 52px -28px rgba(0, 0, 0, 0.72);
  }
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #tim .tim-badge__band::before { background: #131215; }
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #tim .tim-badge__strap { border-color: rgba(255, 255, 255, 0.25); }
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #tim .tim-badge__photo { background: var(--tone-d, #2e2a3c); }
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #tim .tim-badge__pill { background: var(--pill-bg-d, rgba(255, 255, 255, 0.08)); color: var(--pill-fg-d, #9be2cf); }
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #tim .tim-badge__foot { border-top-color: rgba(255, 255, 255, 0.14); }
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #tim .tim-badge__qr { color: #f4f2f7; }
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #jadwal { background-color: #1d1b21; }
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket { background: #25232a; border-color: rgba(255, 255, 255, 0.12); box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket:hover { border-color: rgba(163, 145, 247, 0.5); box-shadow: 0 0 22px -6px rgba(143, 121, 245, 0.38); }
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #biaya .bi-ticket__canvas { background: #1d1b21; border: 1px solid rgba(255, 255, 255, 0.06); }
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #patients .pt-action { background: #25232a; border-color: rgba(255, 255, 255, 0.14); color: #d8cffc; box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08); }
  :root:has(> head > meta[name="color-scheme"][content="dark"]) #patients .pt-action:hover { background: #6e56cf; border-color: #a391f7; color: #ffffff; box-shadow: 0 0 20px -4px rgba(143, 121, 245, 0.55); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .lk-box-action { border-top-color: #3a3745; color: #c4b5fd; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .lk-box-action__ic { background: #312b42; color: #c4b5fd; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .lk-box-action:hover { color: #f4f2f7; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .lk-box-action:hover .lk-box-action__ic { background: #8f79f5; color: #131215; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .pr-note-action { background: #1d1b21; border-color: rgba(255, 255, 255, 0.13); color: #f4f2f7; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .pr-note-action__disc { background: #322b46; color: #d8cffc; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .pr-note-action:hover { border-color: #a391f7; background: #282433; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .pr-note-action:hover .pr-note-action__disc { background: #8f79f5; color: #131215; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .fq-ref { background: #25232a; border-color: rgba(255, 255, 255, 0.12); color: #f4f2f7; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .fq-ref__glyph,
:root:has(> head > meta[name="color-scheme"][content="dark"]) .fq-ref svg { color: #c4b5fd; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .fq-ref:hover { background: #302b3d; border-color: #a391f7; color: #ffffff; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #contact .ct-fact--link { border-top-color: rgba(255, 255, 255, 0.14); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #contact .ct-fact--link:hover { background: rgba(143, 121, 245, 0.14); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #contact .ct-fact__disc { background: rgba(255, 255, 255, 0.09); color: #f4f2f7; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #contact .ct-fact--link:hover .ct-fact__disc { background: #8f79f5; color: #131215; }
:root:has(> head > meta[name="color-scheme"][content="dark"]) .vstep__tick { background: #20312d; color: #9be2cf; box-shadow: inset 0 0 0 1px rgba(143, 212, 193, 0.28); }
:root:has(> head > meta[name="color-scheme"][content="dark"]) #tips .tp-stamp { opacity: 0.92; outline-color: rgba(35, 33, 66, 0.35); }
}

/* Circular View Transition reveal (matching AdminWorkspace.tsx) */
::view-transition-old(root),
::view-transition-new(root) {
  animation: none;
  mix-blend-mode: normal;
}
::view-transition-old(root) { z-index: 1; }
::view-transition-new(root) { z-index: 2; }
</style>
<style data-8b-part="motion">
@layer scenes {
[data-8b-live] { --ease-power3-out: linear(0, 0.0963, 0.1855, 0.2679, 0.3439, 0.4138, 0.478, 0.5367, 0.5904, 0.6392, 0.6836, 0.7237, 0.7599, 0.7924, 0.8215, 0.8474, 0.8704, 0.8907, 0.9085, 0.924, 0.9375, 0.9491, 0.959, 0.9674, 0.9744, 0.9802, 0.985, 0.9888, 0.9919, 0.9943, 0.9961, 0.9974, 0.9984, 0.9991, 0.9995, 0.9998, 0.9999, 1, 1, 1, 1); }
[data-8b-live] [data-8b-motion~="rise"] .line__in { animation-name: motion-rise-line-in-translate; animation-duration: 0.95s; animation-delay: calc(0s + 0.09s * var(--i)); animation-timing-function: var(--ease-power3-out); animation-fill-mode: both; animation-play-state: paused; transform: none; }
[data-8b-live] [data-8b-motion~="rise"].is-in .line__in { animation-play-state: running; }
[data-8b-live] #footer .ft-panel { overflow-x: clip; overflow-y: clip; }
[data-8b-live] [data-8b-motion~="drift"] { view-timeline: --motion-drift block; view-timeline-inset: 0; animation-name: motion-drift-translate, motion-drift-rotate; animation-timeline: --motion-drift; animation-range: cover 0% cover 100%; animation-timing-function: linear; animation-fill-mode: both; transform: none; }
[data-8b-live] [data-8b-motion~="reshape"] { --motion-reshape-from: inset(9% 9% 9% 9% round 50% 50% 50% 50%); animation-name: motion-reshape-clip; animation-duration: 1.15s; animation-timing-function: cubic-bezier(0.76, 0, 0.24, 1); animation-fill-mode: backwards; animation-play-state: paused; }
[data-8b-live] [data-8b-motion~="reshape"][data-from="arch"] { --motion-reshape-from: inset(10% 6% 0% 6% round 50% 50% 0% 0%); }
[data-8b-live] [data-8b-motion~="reshape"] img { animation-name: motion-reshape-image; animation-duration: 1.4s; animation-timing-function: cubic-bezier(0.25, 1, 0.5, 1); animation-fill-mode: backwards; animation-play-state: paused; }
[data-8b-live] [data-8b-motion~="reshape"].is-in, [data-8b-live] [data-8b-motion~="reshape"].is-in img { animation-play-state: running; }
@keyframes motion-reshape-clip { 0% { clip-path: var(--motion-reshape-from); } 100% { clip-path: inset(0% 0% 0% 0% round 0% 0% 0% 0%); } }
@keyframes motion-reshape-image { 0% { scale: 1.22; } 100% { scale: 1; } }
@keyframes motion-rise-line-in-translate { 0% { translate: 0px calc(105% + 0.126em); } 100% { translate: 0px 0px; } }
@keyframes motion-drift-translate { 0% { translate: 0px var(--drift-translate-y-from, 70px); animation-timing-function: cubic-bezier(0.3333, 0.6667, 0.6667, 1); } 42% { translate: 0px 0px; animation-timing-function: linear(0, 0.0494, 0.0975, 0.1444, 0.19, 0.2344, 0.2775, 0.3194, 0.36, 0.3994, 0.4375, 0.4744, 0.51, 0.5444, 0.5775, 0.6094, 0.64, 0.6694, 0.6975, 0.7244, 0.75, 0.7744, 0.7975, 0.8194, 0.84, 0.8594, 0.8775, 0.8944, 0.91, 0.9244, 0.9375, 0.9494, 0.96, 0.9694, 0.9775, 0.9844, 0.99, 0.9944, 0.9975, 0.9994, 1); } 58% { translate: 0px 0px; animation-timing-function: cubic-bezier(0.3333, 0, 0.6667, 0.3333); } 100% { translate: 0px var(--drift-translate-y-to, -70px); } }
@keyframes motion-drift-rotate { 0% { rotate: var(--drift-rotate-from, -40deg); animation-timing-function: cubic-bezier(0.3333, 0.6667, 0.6667, 1); } 42% { rotate: 0deg; } 58% { rotate: 0deg; animation-timing-function: cubic-bezier(0.3333, 0, 0.6667, 0.3333); } 100% { rotate: var(--drift-rotate-to, 40deg); } }
}
</style>
<style data-8b-part="scene:opening-door">
@layer scenes {
[data-8b-live] #opening { view-timeline: --opening-t1 block; view-timeline-inset: 0; }
[data-8b-live] #opening .op-photo { animation-name: opening-photo; animation-timeline: --opening-t1; animation-range: cover 100vh cover 195vh; animation-timing-function: cubic-bezier(0.3333, 0, 0.6667, 0.3333); animation-fill-mode: both; transform: none; }
@keyframes opening-photo { 0% { scale: 1; translate: 0px 0px; } 100% { scale: 0.9; translate: 0px -4%; } }
}
</style>
<style data-8b-part="scene:patients-track">
@layer scenes {
@media (min-width: 721px) {
  [data-8b-live] #patients { padding-block: 0; view-timeline: --patients-hold block; view-timeline-inset: 0; }
  [data-8b-live] #patients::after { content: ""; display: block; height: var(--patients-distance, 0px); }
  [data-8b-live] #patients .pt-pin { position: sticky; top: 0; min-height: 100svh; padding-block: calc(var(--navigation-height, 88px) + 18px) 24px; }
  [data-8b-live] #patients .pt-viewport { overflow: visible; scroll-snap-type: none; }
  [data-8b-live] #patients .pt-track { padding-inline: calc(50vw - clamp(240px, 22vw, 295px) / 2); animation-name: patients-slide; animation-timeline: --patients-hold; animation-range: cover 100vh cover calc(100vh + var(--patients-distance, 0px)); animation-timing-function: linear; animation-fill-mode: both; }
}
@keyframes patients-slide { 0% { translate: 0px 0px; } 100% { translate: calc(-1 * var(--patients-distance, 0px)) 0px; } }
}
</style>
<style data-8b-part="scene:contact-arch">
@layer scenes {
[data-8b-live] #contact { --contact-corner: 32px; view-timeline: --contact-t1 block; view-timeline-inset: 0; }
[data-8b-live] #contact .ct-panel { animation-name: contact-arch; animation-timeline: --contact-t1; animation-range: cover 5vh cover 85vh; animation-timing-function: cubic-bezier(0.3333, 1, 0.6667, 1); animation-fill-mode: both; transform: none; }
@media (max-width: 900px) {
  [data-8b-live] #contact { --contact-corner: 14px; }
}
@keyframes contact-arch { 0% { scale: 0.9; translate: 0px 60px; border-radius: var(--contact-corner); } 100% { scale: 1; translate: 0px 0px; border-radius: var(--contact-half, 50%) var(--contact-half, 50%) var(--contact-corner) var(--contact-corner); } }
}
</style>
<script data-8b-part="motion-gate">
if (matchMedia('(prefers-reduced-motion: no-preference)').matches && CSS.supports('(animation-timeline: view()) and (animation-range: 0% 100%)')) {
  document.documentElement.setAttribute('data-8b-live', '');
}
</script>
</head>
<body class="m-text">
<a class="skip m-link-2" href="#main">Langsung ke konten utama</a>

<header id="navigation" data-8b-section="navigation">
  <a class="nav__logo" href="{{ route('home') }}" aria-label="BCR Petcare, kembali ke atas">
    <span class="nav__mark" aria-hidden="true">
      <x-application-logo class="w-8 h-8" />
    </span>
    <span class="nav__word" aria-hidden="true">BCR <span>Petcare</span></span>
  </a>

  <nav class="nav__menu" aria-label="Navigasi utama">
    <a class="m-link-2" href="#cara-kerja">Cara Kerja</a>
    <a class="m-link-2" href="#kuis">Cek Keluhan</a>
    <a class="m-link-2" href="#tim">Tim</a>
    <a class="m-link-2" href="#jadwal">Jadwal</a>
    <a class="m-link-2" href="#lokasi">Lokasi</a>
    <a class="m-link-2" href="#biaya">Biaya</a>
    <a class="m-link-2" href="#prices">Produk</a>
    <a class="m-link-2" href="#faq">FAQ</a>
  </nav>

  <div class="nav__cta-group">
    <button type="button" class="theme-toggle" data-theme-toggle aria-label="Ganti tema terang atau gelap">
      <span class="theme-toggle__opt theme-toggle__opt--dark">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
        <span class="visually-hidden">Aktifkan mode gelap</span>
      </span>
      <span class="theme-toggle__opt theme-toggle__opt--light">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
        <span class="visually-hidden">Aktifkan mode terang</span>
      </span>
    </button>
    @auth
      @if (Auth::user()->isDokter())
        <a href="{{ route('dokter.index') }}" class="m-btn-2"><span class="m-btn__label">Panel Dokter</span></a>
      @elseif (Auth::user()->isAdmin())
        <a href="{{ route('admin.dashboard') }}" class="m-btn-2"><span class="m-btn__label">Panel Admin</span></a>
      @else
        <a href="{{ route('dashboard') }}" class="m-btn-2"><span class="m-btn__label">Beranda</span></a>
      @endif
      <a href="{{ route('chat.index') }}" class="m-btn"><span class="m-btn__label">Buka Konsultasi</span></a>
    @else
      <a href="{{ route('login') }}" class="m-btn-2"><span class="m-btn__label">Masuk</span></a>
      <a href="{{ route('register') }}" class="m-btn"><span class="m-btn__label">Daftar</span></a>
    @endauth
  </div>

  <button class="nav__toggle" id="nav-open" type="button" aria-expanded="false" aria-controls="nav-drawer">
    <span class="nav__bars" aria-hidden="true"><i></i><i></i></span>
    <span>Menu</span>
  </button>
</header>

<dialog class="nav-drawer" id="nav-drawer" closedby="any" aria-label="Menu navigasi">
  <nav class="nav-drawer__sheet" aria-label="Navigasi seluler">
    <div class="nav-drawer__handle" aria-hidden="true"></div>
    <div class="nav-drawer__top">
      <span class="nav-drawer__brand">BCR Petcare</span>
      <button class="nav-drawer__close" id="nav-close" type="button" aria-label="Tutup menu" autofocus>Tutup ✕</button>
    </div>
    <div class="nav-drawer__quick">
      <a href="{{ route('chat.index') }}" class="nav-drawer__qbtn nav-drawer__qbtn--chat">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        <span>Konsultasi Sekarang</span>
      </a>
      <a href="{{ route('reservations.create') }}" class="nav-drawer__qbtn nav-drawer__qbtn--reserve">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        <span>Buat Reservasi</span>
      </a>
    </div>
    <div class="nav-drawer__bento" aria-label="Navigasi section">
      <a href="#cara-kerja" class="nav-drawer__tile">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="6" cy="6" r="2.5"/><circle cx="18" cy="18" r="2.5"/><path d="M8.5 6H14a3 3 0 0 1 0 6h-4a3 3 0 0 0 0 6h5.5"/></svg>
        <span>Alur</span>
      </a>
      <a href="#kuis" class="nav-drawer__tile">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        <span>Kuis</span>
      </a>
      <a href="#tim" class="nav-drawer__tile">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/></svg>
        <span>Tim</span>
      </a>
      <a href="#jadwal" class="nav-drawer__tile">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15 14"/></svg>
        <span>Jadwal</span>
      </a>
      <a href="#lokasi" class="nav-drawer__tile">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        <span>Lokasi</span>
      </a>
      <a href="#biaya" class="nav-drawer__tile">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="3"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
        <span>Biaya</span>
      </a>
      <a href="#prices" class="nav-drawer__tile">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/></svg>
        <span>Produk</span>
      </a>
      <a href="#faq" class="nav-drawer__tile">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M9.5 9a2.5 2.5 0 0 1 5 0c0 1.5-2.5 2-2.5 4"/><circle cx="12" cy="16.8" r=".7" fill="currentColor"/></svg>
        <span>FAQ</span>
      </a>
    </div>
    <div class="nav-drawer__actions">
      <button type="button" class="theme-toggle nav-drawer__theme" data-theme-toggle>
        <span class="theme-toggle__opt theme-toggle__opt--dark">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
          <span>Gelap</span>
        </span>
        <span class="theme-toggle__opt theme-toggle__opt--light">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
          <span>Terang</span>
        </span>
      </button>
      @auth
        @if (Auth::user()->isDokter())
          <a href="{{ route('dokter.index') }}" class="m-btn-2"><span class="m-btn__label">Dokter</span></a>
        @elseif (Auth::user()->isAdmin())
          <a href="{{ route('admin.dashboard') }}" class="m-btn-2"><span class="m-btn__label">Admin</span></a>
        @else
          <a href="{{ route('dashboard') }}" class="m-btn-2"><span class="m-btn__label">Beranda</span></a>
        @endif
        <a href="{{ route('chat.index') }}" class="m-btn-3"><span class="m-btn__label">Buka Konsultasi</span></a>
      @else
        <a href="{{ route('login') }}" class="m-btn-2"><span class="m-btn__label">Masuk</span></a>
        <a href="{{ route('register') }}" class="m-btn-3"><span class="m-btn__label">Daftar Gratis</span></a>
      @endauth
    </div>
  </nav>
</dialog>

<main id="main">
  <section id="opening" data-8b-section="opening">
    <div class="op-first">
      <div class="op-intro">
        <h1 class="m-text-2 op-title">
          <span class="op-title__line">Skrining <em class="catcare-accent-word">awal</em> untuk</span>
          <span class="op-title__line">kucing &amp; anjing</span>
        </h1>
        <p class="m-text op-lede">
          Ceritakan keluhan hewan peliharaanmu. Asisten BCR Petcare membantu menilai kondisi awal dan memberi panduan aman sebelum ke dokter hewan.
        </p>

        <form id="hero-triage-form" class="op-studio" action="{{ route('chat.index') }}" method="get">
          <div class="op-studio__bar">
            <div class="op-species" role="group" aria-label="Pilih fokus hewan">
              <button type="button" class="op-species__btn" data-species-btn="semua" aria-pressed="true">
                <svg width="20" height="20" viewBox="0 0 64 64" aria-hidden="true">
                  <ellipse cx="32" cy="40.5" rx="12" ry="9.5" fill="#6e56cf" stroke="#232142" stroke-width="3"/>
                  <ellipse cx="16.5" cy="25.5" rx="4.5" ry="5.5" fill="#8fd4c1" stroke="#232142" stroke-width="2.6"/>
                  <ellipse cx="26.5" cy="17.5" rx="4.5" ry="5.5" fill="#8fd4c1" stroke="#232142" stroke-width="2.6"/>
                  <ellipse cx="38.5" cy="17.5" rx="4.5" ry="5.5" fill="#8fd4c1" stroke="#232142" stroke-width="2.6"/>
                  <ellipse cx="48.5" cy="25.5" rx="4.5" ry="5.5" fill="#8fd4c1" stroke="#232142" stroke-width="2.6"/>
                </svg>
                Semua
              </button>
              <button type="button" class="op-species__btn" data-species-btn="kucing" aria-pressed="false">
                <svg width="22" height="22" viewBox="0 0 64 64" aria-hidden="true">
                  <path d="M14 26 L12 10 L25 18 Q32 16 39 18 L52 10 L50 26 C55 32 54 46 44 51 C38 54 26 54 20 51 C10 46 9 32 14 26 Z" fill="#ffffff" stroke="#232142" stroke-width="3.2" stroke-linejoin="round"/>
                  <path d="M16 23 L15 14 L23 19 Z" fill="#f2b6df"/>
                  <path d="M48 23 L49 14 L41 19 Z" fill="#f2b6df"/>
                  <ellipse cx="23" cy="32.5" rx="3.2" ry="3.8" fill="#232142"/>
                  <ellipse cx="41" cy="32.5" rx="3.2" ry="3.8" fill="#232142"/>
                  <path d="M29 37 L35 37 L32 41 Z" fill="#ec7ea6"/>
                  <path d="M8 35 L16 36 M8 41 L16 40 M56 35 L48 36 M56 41 L48 40" stroke="#6e56cf" stroke-width="2.4" stroke-linecap="round"/>
                </svg>
                Kucing
              </button>
              <button type="button" class="op-species__btn" data-species-btn="anjing" aria-pressed="false">
                <svg width="22" height="22" viewBox="0 0 64 64" aria-hidden="true">
                  <path d="M17 19 C7 22 6 40 12 44 C18 47 21 36 21 26 Z" fill="#d8cffc" stroke="#232142" stroke-width="3" stroke-linejoin="round"/>
                  <path d="M47 19 C57 22 58 40 52 44 C46 47 43 36 43 26 Z" fill="#6e56cf" stroke="#232142" stroke-width="3" stroke-linejoin="round"/>
                  <ellipse cx="32" cy="31.5" rx="16" ry="18.5" fill="#fffbeb" stroke="#232142" stroke-width="3.2"/>
                  <ellipse cx="25.5" cy="26.5" rx="5.5" ry="5.5" fill="#e9e5ff"/>
                  <ellipse cx="32" cy="39" rx="8" ry="6" fill="#ffffff"/>
                  <ellipse cx="25.5" cy="29.5" rx="2.8" ry="3.5" fill="#232142"/>
                  <ellipse cx="38.5" cy="29.5" rx="2.8" ry="3.5" fill="#232142"/>
                  <ellipse cx="32" cy="36.8" rx="4" ry="2.8" fill="#232142"/>
                  <path d="M29 41 Q32 48 35 41 Z" fill="#ec7ea6" stroke="#232142" stroke-width="1.6"/>
                </svg>
                Anjing
              </button>
            </div>
          </div>

          <div class="op-studio__body">
            <label for="landing-message" class="visually-hidden">Ceritakan keluhan hewan peliharaanmu</label>
            <textarea
              id="landing-message"
              name="q"
              rows="2"
              enterkeyhint="send"
              placeholder="Ceritakan keluhan kucing atau anjingmu, misalnya nafsu makan turun, muntah, bersin, atau gatal sejak kapan..."
            ></textarea>
          </div>

          <div class="op-chips" id="hero-prompt-chips" role="group" aria-label="Contoh keluhan cepat">
            <span class="op-chips__label">Coba cepat:</span>
            <button type="button" class="op-prompt-chip" data-fill="Kucing saya muntah dan tidak mau makan sejak kemarin">+ Kucing muntah &amp; lesu</button>
            <button type="button" class="op-prompt-chip" data-fill="Anjing saya garuk-garuk terus dan bulunya rontok">+ Anjing garuk &amp; rontok</button>
            <button type="button" class="op-prompt-chip" data-fill="Kucing saya bersin-bersin dan matanya berair">+ Kucing bersin &amp; berair</button>
          </div>

          <div class="op-studio__foot">
            <p role="note" class="op-studio__note">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="flex: none;">
                <circle cx="12" cy="12" r="9"/><path d="M12 16v-4M12 8h.01"/>
              </svg>
              <span>Skrining awal non-diagnosis — konsultasikan ke dokter hewan.</span>
            </p>
            <button type="submit" id="landing-send" class="btn-sel btn-sel--violet">
              <span class="sel-h sel-h--tl" aria-hidden="true"></span>
              <span class="sel-h sel-h--tr" aria-hidden="true"></span>
              <span class="sel-h sel-h--bl" aria-hidden="true"></span>
              <span class="sel-h sel-h--br" aria-hidden="true"></span>
              <span>Mulai Skrining</span>
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
              </svg>
            </button>
          </div>
        </form>

        <div class="op-actions">
          <a class="btn-sel btn-sel--pink" href="#prices">
            <span class="sel-h sel-h--tl" aria-hidden="true"></span>
            <span class="sel-h sel-h--tr" aria-hidden="true"></span>
            <span class="sel-h sel-h--bl" aria-hidden="true"></span>
            <span class="sel-h sel-h--br" aria-hidden="true"></span>
            <span>Lihat Produk</span>
          </a>
          <a class="m-btn-2 op-chat-btn" href="{{ route('chat.index') }}"><span class="m-btn__label">Buka Ruang Konsultasi</span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" style="position:relative;z-index:1;transition:transform .2s ease;"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a>
        </div>
      </div>

      <div class="hero__fx" data-hero-fx aria-hidden="true">
        <div class="fx-item fx-rings" data-depth=".012"></div>

        <div class="fx-item fx-mascot fx-cat" data-depth=".03" title="Meow! Maskot kucing BCR Petcare">
          <div class="fx-cat__in">
            <svg viewBox="0 0 220 220" width="136" height="136">
              <defs>
                <clipPath id="cc-cat-clip">
                  <path d="M50 74 L38 24 L88 52 Q110 46 132 52 L182 24 L170 74 C190 96 192 134 176 158 C160 180 136 190 110 190 C84 190 60 180 44 158 C28 134 30 96 50 74 Z"/>
                </clipPath>
              </defs>
              <path d="M50 74 L38 24 L88 52 Q110 46 132 52 L182 24 L170 74 C190 96 192 134 176 158 C160 180 136 190 110 190 C84 190 60 180 44 158 C28 134 30 96 50 74 Z" fill="#ffffff"/>
              <g clip-path="url(#cc-cat-clip)" opacity=".75">
                <line x1="128" y1="66" x2="150" y2="148" stroke="#d8cffc" stroke-width="1.5" stroke-linecap="round"/>
                <line x1="137" y1="66" x2="159" y2="148" stroke="#d8cffc" stroke-width="1.5" stroke-linecap="round"/>
                <line x1="146" y1="66" x2="168" y2="148" stroke="#d8cffc" stroke-width="1.5" stroke-linecap="round"/>
                <line x1="155" y1="66" x2="177" y2="148" stroke="#d8cffc" stroke-width="1.5" stroke-linecap="round"/>
                <line x1="164" y1="66" x2="186" y2="148" stroke="#d8cffc" stroke-width="1.5" stroke-linecap="round"/>
              </g>
              <path d="M54 84 C44 102 44 126 54 146" fill="none" stroke="#8fd4c1" stroke-width="5" stroke-linecap="round"/>
              <path d="M50 74 L38 24 L88 52 Q110 46 132 52 L182 24 L170 74 C190 96 192 134 176 158 C160 180 136 190 110 190 C84 190 60 180 44 158 C28 134 30 96 50 74 Z" fill="none" stroke="#232142" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M52 66 L46 37 L78 54 Z" fill="#f2b6df" stroke="#232142" stroke-width="1.8" stroke-linejoin="round"/>
              <path d="M168 66 L174 37 L142 54 Z" fill="#f2b6df" stroke="#232142" stroke-width="1.8" stroke-linejoin="round"/>
              <path d="M72 182 Q110 198 148 182" fill="none" stroke="#6e56cf" stroke-width="7" stroke-linecap="round"/>
              <ellipse cx="110" cy="195" rx="10" ry="10" fill="#8fd4c1" stroke="#232142" stroke-width="2.5"/>
              <ellipse cx="65" cy="130.5" rx="11" ry="6.5" fill="#f2b6df" opacity=".65"/>
              <ellipse cx="155" cy="130.5" rx="11" ry="6.5" fill="#f2b6df" opacity=".65"/>
              <g class="fx-eyes">
                <g class="fx-pupil">
                  <ellipse cx="80.5" cy="107" rx="8.5" ry="11" fill="#232142"/>
                  <ellipse cx="78" cy="103.5" rx="3" ry="3.5" fill="#ffffff"/>
                  <ellipse cx="139.5" cy="107" rx="8.5" ry="11" fill="#232142"/>
                  <ellipse cx="137" cy="103.5" rx="3" ry="3.5" fill="#ffffff"/>
                </g>
              </g>
              <path d="M22 114 L48 119 M20 128 L48 128" fill="none" stroke="#55527a" stroke-width="2" stroke-linecap="round"/>
              <path d="M198 114 L172 119 M200 128 L172 128" fill="none" stroke="#55527a" stroke-width="2" stroke-linecap="round"/>
              <path d="M103 118 L117 118 L110 126 Z" fill="#ec7ea6" stroke="#232142" stroke-width="2" stroke-linejoin="round"/>
              <path class="fx-smile" d="M94 132 Q102 141 110 132 Q118 141 126 132" fill="none" stroke="#232142" stroke-width="3" stroke-linecap="round"/>
              <path class="fx-grin" d="M92 132 Q110 156 128 132 Z" fill="#ec7ea6" stroke="#232142" stroke-width="2.8" stroke-linejoin="round"/>
              <g class="fx-twinkle">
                <path d="M192 22 L195 36 L209 39 L195 42 L192 56 L189 42 L175 39 L189 36 Z" fill="#fcd34d" stroke="#232142" stroke-width="1.6" stroke-linejoin="round"/>
              </g>
            </svg>
          </div>
        </div>

        <div class="fx-item fx-ticket" data-depth=".035">
          <div class="fx-ticket__in">
            <span>BCR Petcare</span>
            <b>Skrining &amp; Reservasi</b>
          </div>
        </div>

        <div class="fx-item fx-mascot fx-dog" data-depth=".032" title="Woof! Maskot anjing BCR Petcare">
          <div class="fx-dog__in">
            <svg viewBox="0 0 220 220" width="132" height="132">
              <path d="M52 68 C24 70 16 124 32 142 C44 154 58 136 58 106 Z" fill="#d8cffc" stroke="#232142" stroke-width="3.2" stroke-linejoin="round"/>
              <path d="M168 68 C196 70 204 124 188 142 C176 154 162 136 162 106 Z" fill="#6e56cf" stroke="#232142" stroke-width="3.2" stroke-linejoin="round"/>
              <path d="M110 46 C72 46 46 74 46 116 C46 158 72 186 110 186 C148 186 174 158 174 116 C174 74 148 46 110 46 Z" fill="#fffbeb"/>
              <ellipse cx="81" cy="99" rx="21" ry="21" fill="#e9e5ff"/>
              <path d="M62 72 C72 58 90 54 106 54" fill="none" stroke="#9ec2ff" stroke-width="4.5" stroke-linecap="round"/>
              <path d="M110 46 C72 46 46 74 46 116 C46 158 72 186 110 186 C148 186 174 158 174 116 C174 74 148 46 110 46 Z" fill="none" stroke="#232142" stroke-width="3.5" stroke-linejoin="round"/>
              <ellipse cx="110" cy="133" rx="28" ry="19" fill="#ffffff" stroke="#e9e5ff" stroke-width="1.5"/>
              <ellipse cx="65" cy="131.5" rx="9" ry="5.5" fill="#f2b6df" opacity=".7"/>
              <ellipse cx="155" cy="131.5" rx="9" ry="5.5" fill="#f2b6df" opacity=".7"/>
              <g class="fx-eyes">
                <g class="fx-pupil">
                  <ellipse cx="82.5" cy="103" rx="8.5" ry="11" fill="#232142"/>
                  <ellipse cx="80" cy="99.5" rx="3" ry="3.5" fill="#ffffff"/>
                  <ellipse cx="137.5" cy="103" rx="8.5" ry="11" fill="#232142"/>
                  <ellipse cx="135" cy="99.5" rx="3" ry="3.5" fill="#ffffff"/>
                </g>
              </g>
              <ellipse cx="110" cy="119" rx="10" ry="7" fill="#232142"/>
              <ellipse cx="107" cy="116" rx="3" ry="1.5" fill="#ffffff" opacity=".75"/>
              <path d="M76 178 Q110 198 144 178 L110 202 Z" fill="#8fd4c1" stroke="#232142" stroke-width="2.5" stroke-linejoin="round"/>
              <path class="fx-smile" d="M95 133 Q102 141 110 131 Q118 141 125 133" fill="none" stroke="#232142" stroke-width="3" stroke-linecap="round"/>
              <path class="fx-grin" d="M92 132 Q110 154 128 132 Z" fill="#ffffff" stroke="#232142" stroke-width="2.6" stroke-linejoin="round"/>
              <path class="fx-tongue" d="M103 142 C103 156 117 156 117 142 Z" fill="#ec7ea6" stroke="#232142" stroke-width="2" stroke-linejoin="round"/>
              <g class="fx-twinkle">
                <path d="M22 28 L25 40 L37 43 L25 46 L22 58 L19 46 L7 43 L19 40 Z" fill="#8fd4c1" stroke="#232142" stroke-width="1.5" stroke-linejoin="round"/>
              </g>
            </svg>
          </div>
        </div>

        <div class="fx-item fx-slicker" data-depth=".045" title="Sisir slicker grooming BCR Petcare">
          <div class="fx-slicker__in">
            <svg viewBox="0 0 210 150" width="174" height="124">
              <!-- Contoured slicker brush handle with grip ribs and hanging hole -->
              <path d="M76 80 L24 126 C18 131 24 140 33 135 L86 90 Z" fill="#6e56cf" stroke="#232142" stroke-width="2.8" stroke-linejoin="round"/>
              <path d="M48 106 L55 113 M58 97 L65 104" fill="none" stroke="#8fd4c1" stroke-width="3.2" stroke-linecap="round"/>
              <circle cx="30" cy="127" r="3" fill="#ffffff" stroke="#232142" stroke-width="1.5"/>
              <!-- Wide curved rectangular paddle shell & rubber cushion -->
              <path d="M68 42 C68 24 88 18 134 18 C176 18 190 28 190 52 C190 78 176 94 132 94 C86 94 68 80 68 42 Z" fill="#d8cffc" stroke="#232142" stroke-width="3" stroke-linejoin="round"/>
              <path d="M78 44 C78 30 96 26 134 26 C168 26 180 34 180 52 C180 72 168 84 132 84 C94 84 78 72 78 44 Z" fill="#e9e5ff" stroke="#6e56cf" stroke-width="2"/>
              <circle cx="168.5" cy="68.5" r="2.6" fill="#55527a"/>
              <!-- 3 staggered rows of 45deg bent fine wire pins -->
              <g fill="none" stroke="#232142" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M92 36l4-10 5-2M105 36l4-10 5-2M118 36l4-10 5-2M131 36l4-10 5-2M144 36l4-10 5-2M157 36l4-10 5-2"/>
                <path d="M86 50l4-10 5-2M99 50l4-10 5-2M112 50l4-10 5-2M125 50l4-10 5-2M138 50l4-10 5-2M151 50l4-10 5-2M164 50l4-10 5-2"/>
                <path d="M92 64l4-10 5-2M105 64l4-10 5-2M118 64l4-10 5-2M131 64l4-10 5-2M144 64l4-10 5-2M157 64l4-10 5-2"/>
              </g>
              <!-- Soft brushed fur fluff cloud (replaces toothpaste cloud) -->
              <g class="fx-fluff">
                <path d="M104 24 C100 14 114 8 122 15 C130 6 146 10 144 20 C154 19 156 28 148 31 L106 31 Z" fill="#fffbeb" stroke="#232142" stroke-width="2.2" stroke-linejoin="round"/>
                <path d="M113 21 Q124 14 136 21" fill="none" stroke="#f2b6df" stroke-width="2.5" stroke-linecap="round"/>
              </g>
            </svg>
          </div>
        </div>

        <div class="fx-item fx-spark fx-spark--1" data-depth=".06">
          <svg viewBox="0 0 28 28"><path d="M14 2 L17 11 L26 14 L17 17 L14 26 L11 17 L2 14 L11 11 Z" fill="currentColor" stroke="#232142" stroke-width="1.4" stroke-linejoin="round"/></svg>
        </div>
        <div class="fx-item fx-spark fx-spark--2" data-depth=".07">
          <svg viewBox="0 0 22 22"><path d="M11 2 L13 9 L20 11 L13 13 L11 20 L9 13 L2 11 L9 9 Z" fill="currentColor"/></svg>
        </div>
        <div class="fx-item fx-spark fx-spark--3" data-depth=".05">
          <svg viewBox="0 0 20 20"><path d="M10 2 L12 8 L18 10 L12 12 L10 18 L8 12 L2 10 L8 8 Z" fill="currentColor"/></svg>
        </div>
      </div>

      <figure class="op-photo">
        <div class="op-photo__in">
          <img
            src="{{ asset('images/pets/unsplash/scene_hero_hands_cat.jpg') }}"
            width="1400" height="800"
            alt="Dua tangan menopang dan membelai kucing tabby dengan lembut dalam cahaya hangat"
            fetchpriority="high">
        </div>
      </figure>
    </div>
  </section>

  <section id="cara-kerja" data-cc-visit aria-labelledby="cara-kerja-heading">
    <div class="wrap">
      <div class="cc-visit__head">
        <h2 id="cara-kerja-heading" class="m-text-2" data-8b-motion="rise" data-8b-split="lines">Dari keluhan hingga rencana jelas.</h2>
        <div>
          <p class="m-text">Tanpa bingung dan tanpa menebak-nebak. Anda langsung memahami prioritas kondisi hewan kesayangan serta langkah perawatan aman berikutnya.</p>
          <p class="cc-visit__scope">Khusus kucing &amp; anjing · Bukan pengganti dokter hewan.</p>
        </div>
      </div>

      <div class="cc-visit__in">
        <div class="cc-visit__media">
          <figure class="cc-visit__img">
            <img src="{{ asset('images/pets/unsplash/scene_step1_cat_laptop.jpg') }}" width="800" height="1000" alt="Kucing tabby mengamati layar laptop sambil duduk di meja" loading="lazy" decoding="async">
          </figure>
          <figure class="cc-visit__img">
            <img src="{{ asset('images/pets/unsplash/scene_step2_cat_drink.jpg') }}" width="800" height="1000" alt="Kucing abu-abu minum air dari mangkuk biru untuk menggambarkan pemantauan pola minum dan nafsu makan" loading="lazy" decoding="async">
          </figure>
          <figure class="cc-visit__img">
            <img src="{{ asset('images/pets/visit-step3-triage.jpg') }}" width="1200" height="900" alt="Anjing duduk tenang di atas meja pemeriksaan klinik hewan modern" loading="lazy" decoding="async">
          </figure>
          <figure class="cc-visit__img">
            <img src="{{ asset('images/pets/unsplash/scene_step4_cat_carrier.jpg') }}" width="800" height="1000" alt="Kucing di dalam tas carrier oranye siap dibawa menuju klinik hewan" loading="lazy" decoding="async">
          </figure>
          <div class="cc-visit__scrim" aria-hidden="true"></div>
          <div class="ruler" aria-hidden="true">
            <span class="ruler__ticks"></span>
            <span class="ruler__fill"></span>
            <span class="ruler__thumb">0%</span>
          </div>
          <p class="cc-visit__num" aria-hidden="true"><span class="cc-visit__now">01</span><small>/ 04</small></p>
        </div>

        <ol class="cc-visit__steps">
          <li class="vstep is-on">
            <h3 class="vstep__title">Ceritakan keluhan</h3>
            <p>Ketik kondisi kucing atau anjing Anda lewat kolom skrining di atas, lengkap dengan gejala yang terlihat dan sudah berapa lama dialami.</p>
            <ul class="vstep__list">
              <li>
                <span class="vstep__tick" aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
                Bisa langsung dimulai dari halaman utama
              </li>
              <li>
                <span class="vstep__tick" aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
                Khusus keluhan kucing &amp; anjing peliharaan
              </li>
            </ul>
          </li>

          <li class="vstep">
            <h3 class="vstep__title">Jawab pertanyaan lanjutan</h3>
            <p>Asisten menggali detail penting secara terstruktur tanpa membebani—mulai dari nafsu makan, pola minum, BAB/BAK, hingga riwayat vaksinasi.</p>
            <ul class="vstep__list">
              <li>
                <span class="vstep__tick" aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
                1–2 pertanyaan singkat di setiap giliran
              </li>
              <li>
                <span class="vstep__tick" aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
                Tersimpan otomatis ke riwayat akun Anda
              </li>
            </ul>
          </li>

          <li class="vstep">
            <h3 class="vstep__title">Terima status urgensi</h3>
            <p>Dapatkan saran pertolongan pertama yang aman dilakukan di rumah bersama pengelompokan prioritas DARURAT, SEGERA, atau PANTAU.</p>
            <ul class="vstep__list">
              <li>
                <span class="vstep__tick" aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
                Panduan aman tanpa dosis obat keras
              </li>
              <li>
                <span class="vstep__tick" aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
                Tanda bahaya dijelaskan dengan bahasa jelas
              </li>
            </ul>
          </li>

          <li class="vstep">
            <h3 class="vstep__title">Lanjut ke dokter &amp; katalog</h3>
            <p>Bawa ringkasan keluhan saat berkonsultasi langsung dengan dokter hewan, buat reservasi kunjungan, atau cek kebutuhan harian di BCR Petcare.</p>
            <ul class="vstep__list">
              <li>
                <span class="vstep__tick" aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
                Terhubung ke konsultasi dokter &amp; reservasi klinik
              </li>
              <li>
                <span class="vstep__tick" aria-hidden="true"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></span>
                Cek stok makanan &amp; perlengkapan grooming
              </li>
            </ul>
          </li>
        </ol>
      </div>
    </div>
  </section>

  <div class="cc-band cc-band--comb" data-cc-comb aria-hidden="true">
    <div class="cc-band__inner">
      <svg viewBox="0 0 1440 230" width="1440" height="230">
        <!-- Wavy top edge merged seamlessly into #kuis below -->
        <path class="cc-wave-fill" d="M-80 116 C120 42 270 52 440 122 S720 208 895 124 1085 50 1320 114 S1440 142 1520 112 L1520 238 L-80 238 Z"/>
        <!-- Subtle uncombed wavy guide trail ahead of the grooming comb -->
        <path d="M-80 116 C120 42 270 52 440 122 S720 208 895 124 1085 50 1320 114 S1440 142 1520 112" fill="none" stroke="#d8cffc" stroke-width="5" stroke-dasharray="10 10" stroke-linecap="round"/>
        <path class="paste__l" pathLength="1" d="M-80 116 C120 42 270 52 440 122 S720 208 895 124 1085 50 1320 114 S1440 142 1520 112" stroke-width="42" stroke="#232142"/>
        <path class="paste__l" pathLength="1" d="M-80 116 C120 42 270 52 440 122 S720 208 895 124 1085 50 1320 114 S1440 142 1520 112" stroke-width="36" stroke="#ffffff"/>
        <path class="paste__l" pathLength="1" d="M-80 116 C120 42 270 52 440 122 S720 208 895 124 1085 50 1320 114 S1440 142 1520 112" stroke-width="22" stroke="#6e56cf"/>
        <path class="paste__l" pathLength="1" d="M-80 116 C120 42 270 52 440 122 S720 208 895 124 1085 50 1320 114 S1440 142 1520 112" stroke-width="12" stroke="#8fd4c1"/>
        <path class="paste__l" pathLength="1" d="M-80 116 C120 42 270 52 440 122 S720 208 895 124 1085 50 1320 114 S1440 142 1520 112" stroke-width="5" stroke="#f2b6df"/>
        <!-- Greyhound Dual-Density Pet Grooming Comb (center pin bottom near origin (0, 0) for curve tracking) -->
        <g class="cc-comb__tool" transform="translate(1225 114) rotate(8)">
          <g transform="translate(-76 -40)">
            <!-- Fine tight-spaced steel pins (trailing left half finishing the silky ribbon) -->
            <g fill="none" stroke-linecap="round">
              <path d="M16-24L10 48M23-24L17 48M30-24L24 48M37-24L31 48M44-24L38 48M51-24L45 48M58-24L52 48M65-24L59 48" stroke="#232142" stroke-width="2.3"/>
              <path d="M10 46L10 48M17 46L17 48M24 46L24 48M31 46L31 48M38 46L38 48M45 46L45 48M52 46L52 48M59 46L59 48" stroke="#8fd4c1" stroke-width="2.8"/>
              <!-- Coarse wide-spaced steel pins (leading right half opening tangles) -->
              <path d="M78-24L72 48M90-24L84 48M102-24L96 48M114-24L108 48M126-24L120 48M138-24L132 48" stroke="#232142" stroke-width="3.2"/>
              <path d="M78-24L72 46M90-24L84 46M102-24L96 46M114-24L108 46M126-24L120 46M138-24L132 46" stroke="#e9e5ff" stroke-width="1.4"/>
            </g>
            <!-- Solid sculpted spine bar -->
            <path d="M4-44 L148-44 A11 11 0 0 1 148-22 L4-22 A11 11 0 0 1 4-44 Z" fill="#6e56cf" stroke="#232142" stroke-width="3"/>
            <path d="M14-38 L138-38" fill="none" stroke="#ffffff" stroke-width="2.8" stroke-linecap="round" opacity=".55"/>
            <path d="M114-30 L138-30" fill="none" stroke="#8fd4c1" stroke-width="3.8" stroke-linecap="round"/>
            <text x="36" y="-29" fill="#ffffff" font-family="Google Sans, Arial, sans-serif" font-weight="700" font-size="11.5" letter-spacing="-0.02em">bcr petcare</text>
            <!-- Soft grooming sparkles trailing behind -->
            <path d="M-24-40 L-21-32 L-13-29 L-21-26 L-24-18 L-27-26 L-35-29 L-27-32 Z" fill="#f2b6df"/>
            <path d="M-12 52 L-10 58 L-4 60 L-10 62 L-12 68 L-14 62 L-20 60 L-14 58 Z" fill="#8fd4c1"/>
          </g>
        </g>
      </svg>
    </div>
  </div>

  <section id="kuis" aria-labelledby="kuis-heading">
    <div class="wrap">
      <div class="section-head">
        <h2 id="kuis-heading" class="m-text-2" data-8b-motion="rise" data-8b-split="lines">Cek langkah awal yang paling pas.</h2>
        <p class="m-text">Pilih tiga jawaban singkat untuk mendapat saran alur — lanjut ke skrining AI, reservasi klinik, atau langsung ke katalog perawatan.</p>
      </div>

      <div class="ku-shell">
        <form id="kuis-form" class="ku-form" aria-label="Pencocok kebutuhan layanan BCR Petcare">
          <fieldset class="ku-step">
            <legend>1. Hewan peliharaanmu?</legend>
            <div class="ku-opts">
              <label class="ku-opt">
                <input type="radio" name="pet" value="Kucing" checked>
                <span>Kucing</span>
              </label>
              <label class="ku-opt">
                <input type="radio" name="pet" value="Anjing">
                <span>Anjing</span>
              </label>
            </div>
          </fieldset>

          <fieldset class="ku-step">
            <legend>2. Kondisi atau kebutuhan utama?</legend>
            <div class="ku-opts">
              <label class="ku-opt">
                <input type="radio" name="kondisi" value="darurat">
                <span>Sesak, kejang, berdarah, atau diduga keracunan</span>
              </label>
              <label class="ku-opt">
                <input type="radio" name="kondisi" value="keluhan" checked>
                <span>Muntah, diare, lesu, gatal, atau bersin</span>
              </label>
              <label class="ku-opt">
                <input type="radio" name="kondisi" value="rutin">
                <span>Cek rutin, vaksin, grooming, atau perlengkapan</span>
              </label>
            </div>
          </fieldset>

          <fieldset class="ku-step">
            <legend>3. Sudah berapa lama berlangsung?</legend>
            <div class="ku-opts">
              <label class="ku-opt">
                <input type="radio" name="lama" value="hari-ini" checked>
                <span>Baru hari ini</span>
              </label>
              <label class="ku-opt">
                <input type="radio" name="lama" value="1-3-hari">
                <span>1–3 hari</span>
              </label>
              <label class="ku-opt">
                <input type="radio" name="lama" value="lebih-3">
                <span>Lebih dari 3 hari</span>
              </label>
            </div>
          </fieldset>
        </form>

        <aside id="kuis-result" class="ku-result" data-level="pantau" aria-live="polite">
          <div class="ku-dots" aria-hidden="true">
            <span class="ku-dot is-filled"></span>
            <span class="ku-dot is-filled"></span>
            <span class="ku-dot is-filled"></span>
          </div>
          <div class="ku-head-row">
            <button id="kuis-mascot" type="button" class="ku-mascot" aria-label="Sapa maskot Mochi" title="Klik maskot Mochi!"></button>
            <div class="ku-head-copy">
              <span id="kuis-level" class="ku-level">PANTAU &amp; SKRINING</span>
              <span id="kuis-level-sub" class="ku-level-sub">Maskot Mochi siap menemani</span>
            </div>
          </div>
          <h3 id="kuis-title" class="m-text-3">Mulai skrining AI dan pantau kondisi di rumah</h3>
          <p id="kuis-desc" class="m-text">Ceritakan gejala kucingmu secara lengkap di ruang chat AI agar kamu tahu tanda bahaya apa yang perlu diawasi selama 24 jam ke depan.</p>
          <div class="ku-actions">
            <a id="kuis-cta" class="btn-sel btn-sel--pink" href="{{ route('chat.index') }}"><span class="sel-h sel-h--tl" aria-hidden="true"></span><span class="sel-h sel-h--tr" aria-hidden="true"></span><span class="sel-h sel-h--bl" aria-hidden="true"></span><span class="sel-h sel-h--br" aria-hidden="true"></span><span class="m-btn__label">Mulai Skrining AI</span></a>
            <button id="kuis-reset" type="button" class="ku-reset">Ulangi</button>
          </div>
          <p class="ku-caveat">Bukan diagnosis medis. Jangan memberi obat manusia seperti paracetamol atau ibuprofen kepada kucing maupun anjing.</p>
        </aside>
      </div>
    </div>
  </section>

  <section id="patients" data-8b-section="patients">
    <div class="pt-pin">
      <div class="wrap pt-head">
        <h2 class="m-text-2">Contoh keluhan umum.</h2>
        <p class="m-text">Klik salah satu contoh situasi di bawah ini untuk langsung memulai skrining awal di ruang konsultasi AI BCR Petcare.</p>
      </div>
      <div class="pt-viewport">
        <ul class="pt-track" data-8b-items=":scope > li">
          <li class="pt-card">
            <div class="pt-frame">
              <img
                src="{{ asset('images/pets/unsplash/scene_muntah_cat_tired.jpg') }}"
                width="800" height="1000"
                alt="Kucing oren tabby berbaring lemas dengan mata terpejam di atas selimut"
                loading="lazy" decoding="async">
            </div>
            <div class="pt-body">
              <p class="pt-meta"><span class="m-text-3">Muntah &amp; Lesu</span></p>
              <p class="m-text">Tidak mau makan sejak kemarin dan sempat muntah cairan bening atau makanan.</p>
              <button type="button" class="pt-action chip-example" data-teks="Kucing saya muntah dan tidak mau makan sejak kemarin"><span>Tanyakan keluhan ini</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></button>
            </div>
          </li>

          <li class="pt-card">
            <div class="pt-frame">
              <img
                src="{{ asset('images/pets/unsplash/scene_gatal_dog_groom.jpg') }}"
                width="800" height="1000"
                alt="Pemeriksaan dan perawatan bulu pada anjing Golden Retriever saat grooming"
                loading="lazy" decoding="async">
            </div>
            <div class="pt-body">
              <p class="pt-meta"><span class="m-text-3">Gatal &amp; Rontok</span></p>
              <p class="m-text">Sering menggaruk telinga atau punggung disertai kemerahan dan bulu rontok.</p>
              <button type="button" class="pt-action chip-example" data-teks="Anjing saya garuk-garuk terus dan bulunya rontok"><span>Tanyakan keluhan ini</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></button>
            </div>
          </li>

          <li class="pt-card">
            <div class="pt-frame">
              <img
                src="{{ asset('images/pets/unsplash/scene_bersin_cat_blanket.jpg') }}"
                width="800" height="1000"
                alt="Kucing tabby dibungkus selimut hangat sambil beristirahat di dalam ruangan"
                loading="lazy" decoding="async">
            </div>
            <div class="pt-body">
              <p class="pt-meta"><span class="m-text-3">Bersin &amp; Berair</span></p>
              <p class="m-text">Bersin berulang dengan mata berair atau hidung tampak sedikit mampet.</p>
              <button type="button" class="pt-action chip-example" data-teks="Kucing saya bersin-bersin dan matanya berair"><span>Tanyakan keluhan ini</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></button>
            </div>
          </li>

          <li class="pt-card">
            <div class="pt-frame">
              <img
                src="{{ asset('images/pets/unsplash/scene_diare_dog_tired.jpg') }}"
                width="800" height="1000"
                alt="Anjing cokelat berbaring lemas di lantai dengan tatapan letih"
                loading="lazy" decoding="async">
            </div>
            <div class="pt-body">
              <p class="pt-meta"><span class="m-text-3">Diare Mendadak</span></p>
              <p class="m-text">Feses lebih encer dari biasanya dan perlu cek tanda dehidrasi awal.</p>
              <button type="button" class="pt-action chip-example" data-teks="Hewan peliharaan saya mengalami diare sejak pagi, bagaimana tanda dehidrasi yang harus diwaspadai?"><span>Tanyakan keluhan ini</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></button>
            </div>
          </li>

          <li class="pt-card">
            <div class="pt-frame">
              <img
                src="{{ asset('images/pets/unsplash/scene_pipis_cat_litter.jpg') }}"
                width="800" height="1000"
                alt="Kucing domestik berada di dalam kotak pasir litter box"
                loading="lazy" decoding="async">
            </div>
            <div class="pt-body">
              <p class="pt-meta"><span class="m-text-3">Susah Pipis</span></p>
              <p class="m-text">Sering bolak-balik ke kotak pasir namun urin tidak keluar atau mengeong kesakitan.</p>
              <button type="button" class="pt-action chip-example" data-teks="Kucing saya sering ke litter box tapi susah buang air kecil dan tampak mengejan"><span>Tanyakan keluhan ini</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></button>
            </div>
          </li>

          <li class="pt-card">
            <div class="pt-frame">
              <img
                src="{{ asset('images/pets/unsplash/scene_senior_dog_grey.jpg') }}"
                width="800" height="1000"
                alt="Anjing senior dengan moncong beruban abu-abu menatap lembut"
                loading="lazy" decoding="async">
            </div>
            <div class="pt-body">
              <p class="pt-meta"><span class="m-text-3">Hewan Senior</span></p>
              <p class="m-text">Aktivitas mulai melambat, kaku saat bangun tidur, atau perubahan pola minum.</p>
              <button type="button" class="pt-action chip-example" data-teks="Anjing senior saya mulai tampak kaku saat bangun tidur dan nafsu makannya menurun"><span>Tanyakan keluhan ini</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></button>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </section>

  <section id="tips" aria-labelledby="tips-heading">
    <div class="wrap tp-grid">
      <header class="tp-head">
        <h2 id="tips-heading" class="m-text-2" data-8b-motion="rise" data-8b-split="lines">Langkah aman sebelum tiba di klinik.</h2>
        <p class="m-text">Empat prinsip pertolongan pertama yang aman untuk kucing dan anjing sambil menyiapkan konsultasi ke dokter hewan.</p>
      </header>

      <ul class="tp-stack">
        <li class="tp-card" style="--tp-i:0; --tp-bg:#e9e5ff">
          <div>
            <h3>Jauhkan obat manusia</h3>
            <p class="m-text">Hindari paracetamol, ibuprofen, atau obat flu manusia karena beracun.</p>
          </div>
          <div class="tp-stamp" aria-hidden="true">
            <svg viewBox="0 0 80 80" fill="none">
              <circle cx="40" cy="40" r="28" fill="#ffffff" stroke="#232142" stroke-width="3"/>
              <path d="M27 53L53 27" stroke="#be123c" stroke-width="5" stroke-linecap="round"/>
              <rect x="28" y="34" width="24" height="12" rx="6" transform="rotate(-35 40 40)" fill="#f2b6df" stroke="#232142" stroke-width="2.6"/>
            </svg>
          </div>
        </li>
        <li class="tp-card" style="--tp-i:1; --tp-bg:#e4f6f0">
          <div>
            <h3>Foto gejala &amp; catat waktu</h3>
            <p class="m-text">Foto muntahan, ruam, atau video napas agar dokter cepat menilai.</p>
          </div>
          <div class="tp-stamp" aria-hidden="true">
            <svg viewBox="0 0 80 80" fill="none">
              <rect x="14" y="24" width="52" height="36" rx="10" fill="#ffffff" stroke="#232142" stroke-width="3"/>
              <path d="M29 24l4-8h14l4 8" fill="#8fd4c1" stroke="#232142" stroke-width="3" stroke-linejoin="round"/>
              <circle cx="40" cy="42" r="10" fill="#6e56cf" stroke="#232142" stroke-width="3"/>
              <circle cx="56" cy="33" r="3" fill="#232142"/>
            </svg>
          </div>
        </li>
        <li class="tp-card" style="--tp-i:2; --tp-bg:#fef3c7">
          <div>
            <h3>Pantau minum &amp; dehidrasi</h3>
            <p class="m-text">Sediakan air bersih; segera ke klinik jika lemas atau gusi pucat.</p>
          </div>
          <div class="tp-stamp" aria-hidden="true">
            <svg viewBox="0 0 80 80" fill="none">
              <path d="M40 16C40 16 20 38 20 50a20 20 0 0 0 40 0C60 38 40 16 40 16Z" fill="#9ec2ff" stroke="#232142" stroke-width="3" stroke-linejoin="round"/>
              <path d="M31 50a9 9 0 0 0 9 9" stroke="#ffffff" stroke-width="3.5" stroke-linecap="round"/>
            </svg>
          </div>
        </li>
        <li class="tp-card" style="--tp-i:3; --tp-bg:#fce7f3">
          <div>
            <h3>Gunakan carrier atau harness</h3>
            <p class="m-text">Bawa kucing pakai carrier dan anjing pakai harness saat bepergian.</p>
          </div>
          <div class="tp-stamp" aria-hidden="true">
            <svg viewBox="0 0 80 80" fill="none">
              <rect x="14" y="28" width="52" height="34" rx="10" fill="#ffffff" stroke="#232142" stroke-width="3"/>
              <path d="M30 28v-6a10 10 0 0 1 20 0v6" stroke="#232142" stroke-width="3" stroke-linecap="round"/>
              <rect x="26" y="38" width="28" height="14" rx="5" fill="#f2b6df" stroke="#232142" stroke-width="2.5"/>
              <path d="M35 38v14M45 38v14" stroke="#232142" stroke-width="2.2"/>
            </svg>
          </div>
        </li>
      </ul>
    </div>
  </section>

  @php
    $timDayNames = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
    $summarizeDoc = function (string $keyword, string $fallbackName, string $fallbackHours) use ($practiceSchedules, $timDayNames) {
        $rows = $practiceSchedules->filter(fn ($s) => stripos((string) ($s->doctor?->name ?? ''), $keyword) !== false);
        if ($rows->isEmpty()) {
            return ['name' => $fallbackName, 'hours' => $fallbackHours];
        }
        $shortDays = [1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min'];
        $days = $rows->pluck('day_of_week')->map(fn ($d) => (int) $d)->unique()->sort()->values();
        $dayStr = $days->count() > 1
            ? $shortDays[$days->first()] . '–' . $shortDays[$days->last()]
            : ($timDayNames[$days->first()] ?? 'Aktif');
        $ranges = $rows->map(fn ($s) => $s->startTimeShort() . '–' . $s->endTimeShort())->unique()->values();
        if ($ranges->count() === 1) {
            $hourLabel = $ranges->first();
        } else {
            $starts = $rows->map(fn ($s) => (int) substr($s->startTimeShort(), 0, 2));
            $ends = $rows->map(fn ($s) => (int) substr($s->endTimeShort(), 0, 2));
            if ($starts->max() < 12 && $ends->max() <= 14) {
                $hourLabel = 'Pagi (' . $rows->map(fn ($s) => $s->startTimeShort())->sort()->first() . '–' . $rows->map(fn ($s) => $s->endTimeShort())->sort()->last() . ')';
            } else {
                $hourLabel = 'Siang & Akhir Pekan';
            }
        }
        return [
            'name' => $rows->first()->doctor?->name ?? $fallbackName,
            'hours' => $dayStr . ' · ' . $hourLabel,
        ];
    };
    $docNadia = $summarizeDoc('nadia', 'drh. Nadia Putri, M.Vet.', 'Sen–Sab · Pagi (08:00–13:00)');
    $docBagas = $summarizeDoc('bagas', 'drh. Bagas Prakoso', 'Sel–Min · Siang & Akhir Pekan');
    $teamCards = [
        [
            'name' => $docNadia['name'],
            'role' => 'Penyakit Dalam Kucing & Nutrisi',
            'kind' => 'DOKTER',
            'id' => 'BCR-DR-01',
            'pill' => $docNadia['hours'],
            'svg' => 'images/staff/DrNadia_StethoscopeCat.svg',
            'alt' => 'Ilustrasi drh. Nadia Putri memeriksa kucing dengan stetoskop',
            'lan' => '#6e56cf',
            'tone' => '#e9e5ff',
            'tone_d' => '#2d2740',
            'pill_bg' => '#e4f6f0',
            'pill_fg' => '#134e4a',
            'pill_bg_d' => '#20312d',
            'pill_fg_d' => '#9be2cf',
        ],
        [
            'name' => $docBagas['name'],
            'role' => 'Dermatologi, Bedah Minor & Anjing',
            'kind' => 'DOKTER',
            'id' => 'BCR-DR-02',
            'pill' => $docBagas['hours'],
            'svg' => 'images/staff/DrBagas_CheckupDog.svg',
            'alt' => 'Ilustrasi drh. Bagas Prakoso memeriksa anjing di klinik',
            'lan' => '#4c35b0',
            'tone' => '#e4f6f0',
            'tone_d' => '#1f2f2b',
            'pill_bg' => '#ede9fe',
            'pill_fg' => '#4c35b0',
            'pill_bg_d' => '#2d2642',
            'pill_fg_d' => '#d8cffc',
        ],
        [
            'name' => 'Admin Reservasi & QR',
            'role' => 'Verifikasi DP & Check-in Pasien',
            'kind' => 'ADMIN',
            'id' => 'BCR-AD-01',
            'pill' => '1 Ruang Pemeriksaan Klinik',
            'svg' => 'images/staff/Admin_QRScanner.svg',
            'alt' => 'Ilustrasi admin memindai QR Code kedatangan pasien',
            'lan' => '#1e7562',
            'tone' => '#fef3c7',
            'tone_d' => '#332c1d',
            'pill_bg' => '#fef3c7',
            'pill_fg' => '#92400e',
            'pill_bg_d' => '#362e1c',
            'pill_fg_d' => '#fde68a',
        ],
        [
            'name' => 'Admin Stok',
            'role' => 'Pakan, Aksesori & Katalog Web',
            'kind' => 'ADMIN',
            'id' => 'BCR-AD-02',
            'pill' => 'Stok Terhubung ke Website',
            'svg' => 'images/staff/Admin_StockCare.svg',
            'alt' => 'Ilustrasi tim admin menyiapkan stok pakan dan aksesoris',
            'lan' => '#9b4b7e',
            'tone' => '#fce7f3',
            'tone_d' => '#352531',
            'pill_bg' => '#fce7f3',
            'pill_fg' => '#831843',
            'pill_bg_d' => '#382332',
            'pill_fg_d' => '#f9a8d4',
        ],
    ];
  @endphp
  <section id="tim" data-cc-tim aria-labelledby="tim-heading">
    <div class="wrap">
      <div class="tim-head">
        <div class="tim-head__copy">
          <h2 id="tim-heading" class="m-text-2" data-8b-motion="rise" data-8b-split="lines">Tim dokter &amp; layanan BCR Petcare.</h2>
          <p class="m-text">Dua dokter hewan terjadwal tetap bersama tim check-in QR dan layanan pakan-aksesori dalam satu ruang klinik di Warujayeng.</p>
        </div>
        <a class="btn-sel btn-sel--violet" href="#jadwal">
          <span class="sel-h sel-h--tl" aria-hidden="true"></span><span class="sel-h sel-h--tr" aria-hidden="true"></span><span class="sel-h sel-h--bl" aria-hidden="true"></span><span class="sel-h sel-h--br" aria-hidden="true"></span>
          <span>Lihat Jadwal Praktik &rarr;</span>
        </a>
      </div>

      <div class="tim-stage" id="tim-stage">
        <div class="cc-band cc-band--walker tim-ribbon" data-cc-walker aria-hidden="true">
          <div class="cc-band__inner">
            <svg viewBox="0 0 1440 225" width="1440" height="225"></svg>
          </div>
        </div>

        <ul class="tim-badges">
          @foreach ($teamCards as $card)
            <li class="tim-badge" style="--lan: {{ $card['lan'] }}; --tone: {{ $card['tone'] }}; --tone-d: {{ $card['tone_d'] }}; --pill-bg: {{ $card['pill_bg'] }}; --pill-fg: {{ $card['pill_fg'] }}; --pill-bg-d: {{ $card['pill_bg_d'] }}; --pill-fg-d: {{ $card['pill_fg_d'] }};">
              <div class="tim-badge__body">
                <span class="tim-badge__strap" aria-hidden="true"></span>
                <svg class="tim-badge__clasp" viewBox="0 0 30 36" fill="none" aria-hidden="true">
                  <rect x="6" y="1" width="18" height="12" rx="4" fill="#d9e0ea" stroke="#232142" stroke-width="2.2"/>
                  <rect x="10" y="11" width="10" height="10" rx="2.5" fill="#94a3b8" stroke="#232142" stroke-width="2"/>
                  <path d="M9 19H21L19 32H11L9 19Z" fill="#cbd5e1" stroke="#232142" stroke-width="2.2" stroke-linejoin="round"/>
                  <line x1="12" y1="24" x2="18" y2="24" stroke="#232142" stroke-width="1.6" stroke-linecap="round"/>
                </svg>
                <article class="tim-badge__card">
                  <div class="tim-badge__band">
                    <span class="tim-badge__org">BCR Petcare</span>
                    <span class="tim-badge__kind">{{ $card['kind'] }}</span>
                  </div>
                  <div class="tim-badge__photo">
                    <img src="{{ asset($card['svg']) }}" width="180" height="180" alt="{{ $card['alt'] }}" loading="lazy" decoding="async">
                  </div>
                  <h3 class="tim-badge__name">{{ $card['name'] }}</h3>
                  <p class="tim-badge__role">{{ $card['role'] }}</p>
                  <span class="tim-badge__pill tabular-nums">{{ $card['pill'] }}</span>
                  <div class="tim-badge__foot">
                    <svg class="tim-badge__qr" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                      <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                      <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="3" height="3"/><rect x="18" y="18" width="3" height="3"/>
                    </svg>
                    <span class="tim-badge__meta">
                      <span class="tim-badge__id">{{ $card['id'] }}</span>
                      <span class="tim-badge__holo" aria-hidden="true">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                      </span>
                    </span>
                  </div>
                </article>
              </div>
            </li>
          @endforeach
        </ul>
      </div>
    </div>
  </section>

  <section id="jadwal" aria-labelledby="jadwal-heading">
    <div class="wrap">
      <div class="jd-head">
        <div>
          <h2 id="jadwal-heading" class="m-text-2" data-8b-motion="rise" data-8b-split="lines">Jadwal praktik klinik.</h2>
          <p class="m-text">Seluruh pemeriksaan berlangsung di {{ $clinicRoomName }}<span class="jd-wib-note"> (WIB)</span>. Pilih jadwal yang sesuai setelah login ke akun customer.</p>
        </div>
        <a class="btn-sel btn-sel--mint" href="{{ route('reservations.create') }}"><span class="sel-h sel-h--tl" aria-hidden="true"></span><span class="sel-h sel-h--tr" aria-hidden="true"></span><span class="sel-h sel-h--bl" aria-hidden="true"></span><span class="sel-h sel-h--br" aria-hidden="true"></span><span>Buat Reservasi</span></a>
      </div>

      <div class="jd-grid">
        @forelse ($practiceSchedules as $schedule)
          <article class="jd-card">
            <div class="jd-top">
              <h3 class="jd-day">{{ $schedule->dayLabel() }}</h3>
              <svg class="jd-clock" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><polyline points="12 7 12 12 15.5 14"/></svg>
            </div>
            <p class="jd-time tabular-nums">{{ $schedule->startTimeShort() }} – {{ $schedule->endTimeShort() }}<span class="jd-wib"> WIB</span></p>
            <p class="jd-meta">
              {{ $schedule->doctor?->name ?? 'Dokter hewan bertugas' }}<span class="jd-room"><br>
              {{ $schedule->room_name ?: $clinicRoomName }}</span>
            </p>
          </article>
        @empty
          <div class="jd-empty">
            <div>
              <h3 class="m-text-3">Jadwal praktik sedang disiapkan</h3>
              <p class="m-text-4">Slot hari dan jam praktik akan tampil otomatis di sini begitu diaktifkan oleh dokter atau admin klinik.</p>
            </div>
            <a class="m-btn-2" href="{{ route('chat.index') }}"><span class="m-btn__label">Skrining Awal AI</span></a>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <section id="lokasi" aria-labelledby="lokasi-heading">
    <div class="wrap">
      <div class="lk-head">
        <div>
          <h2 id="lokasi-heading" class="m-text-2" data-8b-motion="rise" data-8b-split="lines">Lokasi klinik kami.</h2>
          <p class="m-text">Datang langsung ke ruang pemeriksaan BCR Petcare di Warujayeng, Tanjunganom, Kabupaten Nganjuk.</p>
        </div>
      </div>

      <div class="lk-grid">
        <div class="lk-map-card">
          <iframe
            src="https://maps.google.com/maps?q=-7.6047,112.022&amp;t=&amp;z=16&amp;ie=UTF8&amp;iwloc=&amp;output=embed"
            title="Peta lokasi BCR Petshop dan Dokter Hewan di Warujayeng, Tanjunganom, Kabupaten Nganjuk"
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            allowfullscreen></iframe>
        </div>

        <aside class="lk-info-card" aria-label="Informasi alamat dan jadwal BCR Petcare">
          <div>
            <p class="lk-sub">{{ $clinicRoomName }}</p>
            <h3 class="lk-title">BCR Petcare &amp; Shop</h3>
          </div>

          <dl class="lk-box">
            <dt>Alamat &amp; Patokan</dt>
            <dd>
              Jl. R.A. Kartini, Bulakrejo, Warujayeng, Kec. Tanjunganom, Kabupaten Nganjuk, Jawa Timur 64482
              <p class="lk-landmark">Patokan: masuk dari Jl. Raya Madiun–Surabaya, dekat simpang Patung Jagung Warujayeng.</p>
            </dd>
          </dl>

          <dl class="lk-box">
            <dt>Layanan di Lokasi</dt>
            <dd>
              <ul class="lk-services">
                <li class="lk-service-item">
                  <span class="lk-service-dot" aria-hidden="true"></span>
                  <span>Pemeriksaan Dokter<span class="lk-service-sub">Khusus kucing &amp; anjing</span></span>
                </li>
                <li class="lk-service-item">
                  <span class="lk-service-dot" aria-hidden="true"></span>
                  <span>Check-in QR<span class="lk-service-sub">Aktif setelah DP lunas</span></span>
                </li>
                <li class="lk-service-item">
                  <span class="lk-service-dot" aria-hidden="true"></span>
                  <span>Pakan &amp; Aksesori<span class="lk-service-sub">Cek stok lewat website</span></span>
                </li>
                <li class="lk-service-item">
                  <span class="lk-service-dot" aria-hidden="true"></span>
                  <span>1 Ruang Periksa<span class="lk-service-sub">Disarankan reservasi dulu</span></span>
                </li>
              </ul>
            </dd>
          </dl>

          <dl class="lk-box">
            <dt>Jam Operasional Klinik</dt>
            <dd>
              @php
                $dayNames = [1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'];
                $clinicHoursByRange = $practiceSchedules
                    ->groupBy(fn ($s) => (int) $s->day_of_week)
                    ->sortKeys()
                    ->map(function ($items) {
                        $minStart = $items->map(fn ($s) => $s->startTimeShort())->sort()->first();
                        $maxEnd = $items->map(fn ($s) => $s->endTimeShort())->sort()->last();
                        return $minStart . '–' . $maxEnd . ' WIB';
                    });
                $mergedHours = [];
                foreach ($clinicHoursByRange as $dayNum => $rangeStr) {
                    $lastIdx = count($mergedHours) - 1;
                    if ($lastIdx >= 0 && $mergedHours[$lastIdx]['time'] === $rangeStr && $mergedHours[$lastIdx]['end_day'] === $dayNum - 1) {
                        $mergedHours[$lastIdx]['end_day'] = $dayNum;
                    } else {
                        $mergedHours[] = ['start_day' => $dayNum, 'end_day' => $dayNum, 'time' => $rangeStr];
                    }
                }
              @endphp
              @if (!empty($mergedHours))
                <div class="lk-sched-groups">
                  @foreach ($mergedHours as $row)
                    <div class="lk-sched-row">
                      <span>{{ $row['start_day'] === $row['end_day'] ? $dayNames[$row['start_day']] : $dayNames[$row['start_day']] . ' – ' . $dayNames[$row['end_day']] }}</span>
                      <strong>{{ $row['time'] }}</strong>
                    </div>
                  @endforeach
                </div>
                <a class="lk-box-action" href="#jadwal">
                  <span>Lihat jadwal tiap dokter</span>
                  <span class="lk-box-action__ic" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></span>
                </a>
              @else
                Jam operasional mengikuti jadwal praktik aktif di halaman ini.
              @endif
            </dd>
          </dl>

          <div class="lk-actions">
            <a class="btn-sel btn-sel--violet lk-cta-arrow" href="https://maps.app.goo.gl/UTp15JMweZS8YYPX7" target="_blank" rel="noopener noreferrer">
              <span class="sel-h sel-h--tl" aria-hidden="true"></span><span class="sel-h sel-h--tr" aria-hidden="true"></span><span class="sel-h sel-h--bl" aria-hidden="true"></span><span class="sel-h sel-h--br" aria-hidden="true"></span>
              <span>Lihat Lokasi</span>
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
            </a>
          </div>

          <p class="lk-note">Reservasi &amp; check-in QR dilakukan langsung melalui website (tanpa WhatsApp).</p>
        </aside>
      </div>
    </div>
  </section>

  @php
    $dpPercent = (int) round(($dpAmount / max(1, $consultationFee)) * 100);
    $remainingPercent = max(0, 100 - $dpPercent);
    $totalCatalogItems = (int) ($catalogStats['makanan_count'] + $catalogStats['aksesoris_count']);
    $makananPct = $totalCatalogItems > 0 ? (int) round(($catalogStats['makanan_count'] / $totalCatalogItems) * 100) : 50;
    $aksesorisPct = $totalCatalogItems > 0 ? max(0, 100 - $makananPct) : 50;
  @endphp
  <section id="biaya" aria-labelledby="biaya-heading">
    <div class="wrap">
      <div class="bi-head">
        <div>
          <h2 id="biaya-heading" class="m-text-2" data-8b-motion="rise" data-8b-split="lines">Rincian transparan sejak awal.</h2>
          <p class="m-text">Klik tab untuk melihat pembagian estimasi biaya reservasi klinik atau komposisi kategori produk aktif.</p>
        </div>
        <div class="pk-tab-row" role="tablist" aria-label="Pilih rincian data">
          <button type="button" class="pk-tab" role="tab" id="bi-tab-reservasi" aria-selected="true" data-bi-mode="reservasi">Estimasi Reservasi</button>
          <button type="button" class="pk-tab" role="tab" id="bi-tab-katalog" aria-selected="false" data-bi-mode="katalog">Komposisi Produk</button>
        </div>
      </div>

      <div class="bi-total">
        <span id="bi-total-label" class="m-text-3">Total default konsultasi klinik</span>
        <strong id="bi-total-value" class="tabular-nums">Rp {{ number_format($consultationFee, 0, ',', '.') }}</strong>
      </div>

      <div class="bi-bar" id="bi-bar" role="group" aria-label="Proporsi rincian">
        <button type="button" class="bi-seg" id="bi-seg-a" aria-pressed="true"
          style="--bi-p: {{ $dpPercent }}; --bi-bg: #6e56cf; --bi-fg: #ffffff;">
          <span class="bi-seg__name" id="bi-seg-a-name">DP Reservasi (Online)</span>
          <span class="bi-seg__pct tabular-nums" id="bi-seg-a-pct">{{ $dpPercent }}%</span>
          <span class="bi-seg__sub tabular-nums" id="bi-seg-a-sub">Rp {{ number_format($dpAmount, 0, ',', '.') }}</span>
        </button>
        <button type="button" class="bi-seg" id="bi-seg-b" aria-pressed="false"
          style="--bi-p: {{ $remainingPercent }}; --bi-bg: #8fd4c1; --bi-fg: #232142;">
          <span class="bi-seg__name" id="bi-seg-b-name">Sisa Pelunasan</span>
          <span class="bi-seg__pct tabular-nums" id="bi-seg-b-pct">{{ $remainingPercent }}%</span>
          <span class="bi-seg__sub tabular-nums" id="bi-seg-b-sub">Rp {{ number_format($remainingFee, 0, ',', '.') }}</span>
        </button>
      </div>

      <div class="bi-detail" id="bi-detail" role="status" aria-live="polite">
        <span id="bi-detail-text">DP dibayar terlebih dahulu untuk mengamankan jadwal dan menerbitkan QR Code kehadiran.</span>
        <strong id="bi-detail-amount" class="tabular-nums">Rp {{ number_format($dpAmount, 0, ',', '.') }}</strong>
      </div>
      <div class="bi-tickets-stage">
        <div class="bi-tickets" role="group" aria-label="Ilustrasi interaktif contoh aturan pembatalan dan reschedule">
          <button type="button" class="bi-ticket bi-ticket--100" data-bi-ticket="100" aria-pressed="false">
            <span class="bi-ticket__canvas" aria-hidden="true"><svg class="bi-ticket__svg" width="340" height="150" viewBox="0 0 340 150" fill="none" xmlns="http://www.w3.org/2000/svg"><g><g><g clip-path="url(#bt-clip-100)"><path transform="matrix(1 0 0 1 16 14)" d="M0 0L308 0L308 42C298.059 42 290 50.059 290 60C290 69.941 298.059 78 308 78L308 120L0 120L0 78C9.941 78 18 69.941 18 60C18 50.059 9.941 42 0 42L0 0Z" fill="#FFFFFF"/><path transform="matrix(1 0 0 1 16 14)" d="M0 0L308 0L308 42C298.059 42 290 50.059 290 60C290 69.941 298.059 78 308 78L308 120L0 120L0 78C9.941 78 18 69.941 18 60C18 50.059 9.941 42 0 42L0 0Z" fill="none" stroke="#134E4A" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></g><g clip-path="url(#bt-clip-100)"><path transform="matrix(1 0 0 1 28 26)" d="M0 0L284 0L284 24C270.745 24 260 34.745 260 48C260 61.255 270.745 72 284 72L284 96L0 96L0 72C13.255 72 24 61.255 24 48C24 34.745 13.255 24 0 24L0 0Z" fill="#E4F6F0"/><path transform="matrix(1 0 0 1 28 26)" d="M0 0L284 0L284 24C270.745 24 260 34.745 260 48C260 61.255 270.745 72 284 72L284 96L0 96L0 72C13.255 72 24 61.255 24 48C24 34.745 13.255 24 0 24L0 0Z" fill="none" stroke="#134E4A" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="7 6"/></g><g clip-path="url(#bt-clip-100)"><path transform="matrix(0 1 -1 0 230 26)" d="M0 0L96 0" fill="none" stroke="#134E4A" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="6 6" stroke-dashoffset="3"/></g><g clip-path="url(#bt-clip-100)"><path transform="matrix(1 0 0 1 66.5 43.859)" d="M18.891 44.141L12.305 44.141L12.305 19.32Q8.695 22.695 3.797 24.313L3.797 18.336Q6.375 17.492 9.398 15.137Q12.422 12.781 13.547 9.641L18.891 9.641ZM39.891 9.641Q44.883 9.641 47.695 13.203Q51.047 17.422 51.047 27.195Q51.047 36.945 47.672 41.211Q44.883 44.727 39.891 44.727Q34.875 44.727 31.805 40.871Q28.734 37.016 28.734 27.125Q28.734 17.422 32.109 13.156Q34.898 9.641 39.891 9.641ZM39.891 15.102Q38.695 15.102 37.758 15.863Q36.82 16.625 36.305 18.594Q35.625 21.148 35.625 27.195Q35.625 33.242 36.234 35.504Q36.844 37.766 37.77 38.516Q38.695 39.266 39.891 39.266Q41.086 39.266 42.023 38.504Q42.961 37.742 43.477 35.773Q44.156 33.242 44.156 27.195Q44.156 21.148 43.547 18.887Q42.938 16.625 42.012 15.863Q41.086 15.102 39.891 15.102ZM66.609 9.641Q71.602 9.641 74.414 13.203Q77.766 17.422 77.766 27.195Q77.766 36.945 74.391 41.211Q71.602 44.727 66.609 44.727Q61.594 44.727 58.523 40.871Q55.453 37.016 55.453 27.125Q55.453 17.422 58.828 13.156Q61.617 9.641 66.609 9.641ZM66.609 15.102Q65.414 15.102 64.477 15.863Q63.539 16.625 63.023 18.594Q62.344 21.148 62.344 27.195Q62.344 33.242 62.953 35.504Q63.563 37.766 64.488 38.516Q65.414 39.266 66.609 39.266Q67.805 39.266 68.742 38.504Q69.68 37.742 70.195 35.773Q70.875 33.242 70.875 27.195Q70.875 21.148 70.266 18.887Q69.656 16.625 68.73 15.863Q67.805 15.102 66.609 15.102ZM82.242 18.266Q82.242 13.648 84.27 11.422Q86.297 9.195 89.766 9.195Q93.352 9.195 95.379 11.41Q97.406 13.625 97.406 18.266Q97.406 22.883 95.379 25.109Q93.352 27.336 89.883 27.336Q86.297 27.336 84.27 25.121Q82.242 22.906 82.242 18.266ZM87.375 18.219Q87.375 21.57 88.148 22.719Q88.734 23.563 89.766 23.563Q90.82 23.563 91.406 22.719Q92.156 21.57 92.156 18.219Q92.156 14.867 91.406 13.742Q90.82 12.875 89.766 12.875Q88.734 12.875 88.148 13.719Q87.375 14.867 87.375 18.219ZM94.781 45.453L89.906 45.453L108.211 9.195L112.945 9.195ZM105.422 36.43Q105.422 31.813 107.449 29.586Q109.477 27.359 112.992 27.359Q116.531 27.359 118.559 29.586Q120.586 31.813 120.586 36.43Q120.586 41.07 118.559 43.297Q116.531 45.523 113.063 45.523Q109.477 45.523 107.449 43.297Q105.422 41.07 105.422 36.43ZM110.555 36.406Q110.555 39.758 111.328 40.883Q111.914 41.75 112.945 41.75Q114 41.75 114.563 40.906Q115.336 39.758 115.336 36.406Q115.336 33.055 114.586 31.906Q114 31.063 112.945 31.063Q111.891 31.063 111.328 31.906Q110.555 33.055 110.555 36.406Z" fill="#134E4A"/></g><g class="bi-part bi-part--stamp"><g clip-path="url(#bt-clip-100)"><path transform="matrix(1 0 0 1 248 50)" d="M48 24C48 37.255 37.255 48 24 48C10.745 48 0 37.255 0 24C0 10.745 10.745 0 24 0C37.255 0 48 10.745 48 24Z" fill="#8FD4C1"/><path transform="matrix(1 0 0 1 248 50)" d="M48 24C48 37.255 37.255 48 24 48C10.745 48 0 37.255 0 24C0 10.745 10.745 0 24 0C37.255 0 48 10.745 48 24Z" fill="none" stroke="#134E4A" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/></g><g clip-path="url(#bt-clip-100)"><path transform="matrix(1 0 0 1 262 67)" d="M0 7L7 14L20 0" fill="none" stroke="#134E4A" stroke-width="4.5" stroke-linecap="round" stroke-linejoin="round"/></g></g></g></g><defs><clipPath id="bt-clip-100"><path d="M0 0L340 0L340 150L0 150Z"/></clipPath></defs></svg></span>
            <span class="bi-ticket__copy">
              <h3>H-2 atau lebih awal</h3>
              <p>Refund penuh / reschedule gratis</p>
              <span class="bi-ticket__more"><span>Pengajuan H-2 atau lebih awal: DP dikembalikan penuh atau bebas pindah slot praktik lain.</span></span>
            </span>
          </button>
          <button type="button" class="bi-ticket bi-ticket--50" data-bi-ticket="50" aria-pressed="false">
            <span class="bi-ticket__canvas" aria-hidden="true"><svg class="bi-ticket__svg" width="340" height="150" viewBox="0 0 340 150" fill="none" xmlns="http://www.w3.org/2000/svg"><g><g><g class="bi-part bi-part--left"><g clip-path="url(#bt-clip-50)"><path transform="matrix(1 0 0 1 16 14)" d="M0 0L170 0L158 26L178 50L162 78L176 102L168 120L0 120L0 78C9.941 78 18 69.941 18 60C18 50.059 9.941 42 0 42L0 0Z" fill="#FFFFFF"/><path transform="matrix(1 0 0 1 16 14)" d="M0 0L170 0L158 26L178 50L162 78L176 102L168 120L0 120L0 78C9.941 78 18 69.941 18 60C18 50.059 9.941 42 0 42L0 0Z" fill="none" stroke="#92400E" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></g><g clip-path="url(#bt-clip-50)"><path transform="matrix(1 0 0 1 28 26)" d="M0 0L142 0L132 22L150 42L136 66L148 86L142 96L0 96L0 72C13.255 72 24 61.255 24 48C24 34.745 13.255 24 0 24L0 0Z" fill="#FEF3C7"/><path transform="matrix(1 0 0 1 28 26)" d="M0 0L142 0L132 22L150 42L136 66L148 86L142 96L0 96L0 72C13.255 72 24 61.255 24 48C24 34.745 13.255 24 0 24L0 0Z" fill="none" stroke="#92400E" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="7 6"/></g><g clip-path="url(#bt-clip-50)"><path transform="matrix(1 0 0 1 65.5 49.439)" d="M1.866 30.829L7.608 30.234Q7.854 32.183 9.064 33.321Q10.274 34.459 11.854 34.459Q13.658 34.459 14.909 32.993Q16.16 31.526 16.16 28.573Q16.16 25.805 14.919 24.42Q13.679 23.036 11.689 23.036Q9.208 23.036 7.239 25.23L2.563 24.554L5.517 8.906L20.754 8.906L20.754 14.3L9.885 14.3L8.982 19.406Q10.91 18.442 12.92 18.442Q16.755 18.442 19.421 21.231Q22.087 24.021 22.087 28.471Q22.087 32.183 19.934 35.095Q17.001 39.073 11.792 39.073Q7.629 39.073 5.004 36.838Q2.379 34.603 1.866 30.829ZM34.904 8.373Q39.272 8.373 41.733 11.49Q44.666 15.182 44.666 23.733Q44.666 32.265 41.713 35.997Q39.272 39.073 34.904 39.073Q30.516 39.073 27.829 35.7Q25.143 32.326 25.143 23.672Q25.143 15.182 28.096 11.449Q30.536 8.373 34.904 8.373ZM34.904 13.151Q33.858 13.151 33.038 13.818Q32.218 14.484 31.767 16.207Q31.172 18.442 31.172 23.733Q31.172 29.024 31.705 31.003Q32.238 32.982 33.048 33.639Q33.858 34.295 34.904 34.295Q35.95 34.295 36.771 33.628Q37.591 32.962 38.042 31.239Q38.637 29.024 38.637 23.733Q38.637 18.442 38.104 16.463Q37.57 14.484 36.76 13.818Q35.95 13.151 34.904 13.151ZM48.583 15.92Q48.583 11.88 50.357 9.932Q52.131 7.983 55.166 7.983Q58.304 7.983 60.078 9.921Q61.852 11.859 61.852 15.92Q61.852 19.96 60.078 21.908Q58.304 23.856 55.269 23.856Q52.131 23.856 50.357 21.918Q48.583 19.98 48.583 15.92ZM53.074 15.879Q53.074 18.812 53.751 19.816Q54.264 20.555 55.166 20.555Q56.089 20.555 56.602 19.816Q57.258 18.812 57.258 15.879Q57.258 12.946 56.602 11.962Q56.089 11.203 55.166 11.203Q54.264 11.203 53.751 11.941Q53.074 12.946 53.074 15.879ZM59.555 39.709L55.289 39.709L71.306 7.983L75.448 7.983ZM68.865 31.813Q68.865 27.773 70.639 25.825Q72.413 23.877 75.489 23.877Q78.586 23.877 80.36 25.825Q82.134 27.773 82.134 31.813Q82.134 35.874 80.36 37.822Q78.586 39.771 75.551 39.771Q72.413 39.771 70.639 37.822Q68.865 35.874 68.865 31.813ZM73.356 31.793Q73.356 34.726 74.033 35.71Q74.546 36.469 75.448 36.469Q76.371 36.469 76.863 35.73Q77.54 34.726 77.54 31.793Q77.54 28.86 76.884 27.855Q76.371 27.117 75.448 27.117Q74.525 27.117 74.033 27.855Q73.356 28.86 73.356 31.793Z" fill="#92400E"/></g></g><g class="bi-part bi-part--right"><g opacity="0.38" clip-path="url(#bt-clip-50)"><path transform="matrix(1 0 0 1 188 14)" d="M14 0L136 0L136 42C126.059 42 118 50.059 118 60C118 69.941 126.059 78 136 78L136 120L10 120L18 102L4 78L20 50L0 26L12 0L14 0Z" fill="#FDE68A"/><path transform="matrix(1 0 0 1 188 14)" d="M14 0L136 0L136 42C126.059 42 118 50.059 118 60C118 69.941 126.059 78 136 78L136 120L10 120L18 102L4 78L20 50L0 26L12 0L14 0Z" fill="none" stroke="#92400E" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="6 6"/></g><g opacity="0.4" clip-path="url(#bt-clip-50)"><path transform="matrix(1 0 0 1 244 56)" d="M0 18L36 18M18 0L18 36" fill="none" stroke="#92400E" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/></g></g></g></g><defs><clipPath id="bt-clip-50"><path d="M0 0L340 0L340 150L0 150Z"/></clipPath></defs></svg></span>
            <span class="bi-ticket__copy">
              <h3>H-1 sebelum jadwal</h3>
              <p>Pengembalian sebagian DP</p>
              <span class="bi-ticket__more"><span>Pengajuan H-1 sebelum jadwal: pengembalian sebagian DP atau 1× reschedule sesuai ruang klinik.</span></span>
            </span>
          </button>
          <button type="button" class="bi-ticket bi-ticket--0" data-bi-ticket="0" aria-pressed="false">
            <span class="bi-ticket__canvas" aria-hidden="true"><svg class="bi-ticket__svg" width="340" height="150" viewBox="0 0 340 150" fill="none" xmlns="http://www.w3.org/2000/svg"><g><g><g class="bi-part bi-part--left"><g clip-path="url(#bt-clip-0)"><path transform="matrix(1 0 0 1 16 14)" d="M0 0L118 0L108 24L124 48L112 72L126 96L114 120L0 120L0 78C9.941 78 18 69.941 18 60C18 50.059 9.941 42 0 42L0 0Z" fill="#E9E5FF"/><path transform="matrix(1 0 0 1 16 14)" d="M0 0L118 0L108 24L124 48L112 72L126 96L114 120L0 120L0 78C9.941 78 18 69.941 18 60C18 50.059 9.941 42 0 42L0 0Z" fill="none" stroke="#4C35B0" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/></g><g clip-path="url(#bt-clip-0)"><path transform="matrix(1 0 0 1 53 51.133)" d="M10.977 8.117Q15.137 8.117 17.48 11.086Q20.273 14.602 20.273 22.746Q20.273 30.871 17.461 34.426Q15.137 37.355 10.977 37.355Q6.797 37.355 4.238 34.143Q1.68 30.93 1.68 22.688Q1.68 14.602 4.492 11.047Q6.816 8.117 10.977 8.117ZM10.977 12.668Q9.98 12.668 9.199 13.303Q8.418 13.938 7.988 15.578Q7.422 17.707 7.422 22.746Q7.422 27.785 7.93 29.67Q8.438 31.555 9.209 32.18Q9.98 32.805 10.977 32.805Q11.973 32.805 12.754 32.17Q13.535 31.535 13.965 29.895Q14.531 27.785 14.531 22.746Q14.531 17.707 14.023 15.822Q13.516 13.938 12.744 13.303Q11.973 12.668 10.977 12.668ZM24.004 15.305Q24.004 11.457 25.693 9.602Q27.383 7.746 30.273 7.746Q33.262 7.746 34.951 9.592Q36.641 11.438 36.641 15.305Q36.641 19.152 34.951 21.008Q33.262 22.863 30.371 22.863Q27.383 22.863 25.693 21.018Q24.004 19.172 24.004 15.305ZM28.281 15.266Q28.281 18.059 28.926 19.016Q29.414 19.719 30.273 19.719Q31.152 19.719 31.641 19.016Q32.266 18.059 32.266 15.266Q32.266 12.473 31.641 11.535Q31.152 10.813 30.273 10.813Q29.414 10.813 28.926 11.516Q28.281 12.473 28.281 15.266ZM34.453 37.961L30.391 37.961L45.645 7.746L49.59 7.746ZM43.32 30.441Q43.32 26.594 45.01 24.738Q46.699 22.883 49.629 22.883Q52.578 22.883 54.268 24.738Q55.957 26.594 55.957 30.441Q55.957 34.309 54.268 36.164Q52.578 38.02 49.688 38.02Q46.699 38.02 45.01 36.164Q43.32 34.309 43.32 30.441ZM47.598 30.422Q47.598 33.215 48.242 34.152Q48.73 34.875 49.59 34.875Q50.469 34.875 50.938 34.172Q51.582 33.215 51.582 30.422Q51.582 27.629 50.957 26.672Q50.469 25.969 49.59 25.969Q48.711 25.969 48.242 26.672Q47.598 27.629 47.598 30.422Z" fill="#4C35B0"/></g></g><g class="bi-part bi-part--right"><g opacity="0.5" clip-path="url(#bt-clip-0)"><path transform="matrix(1 0 0 1 144 14)" d="M6 0L180 0L180 42C170.059 42 162 50.059 162 60C162 69.941 170.059 78 180 78L180 120L6 120L18 96L4 72L16 48L0 24L10 0L6 0Z" fill="#F5F5FF"/><path transform="matrix(1 0 0 1 144 14)" d="M6 0L180 0L180 42C170.059 42 162 50.059 162 60C162 69.941 170.059 78 180 78L180 120L6 120L18 96L4 72L16 48L0 24L10 0L6 0Z" fill="none" stroke="#4C35B0" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" stroke-dasharray="7 7"/></g><g opacity="0.45" clip-path="url(#bt-clip-0)"><path transform="matrix(1 0 0 1 222 58)" d="M0 0L32 32M32 0L0 32" fill="none" stroke="#4C35B0" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/></g></g></g></g><defs><clipPath id="bt-clip-0"><path d="M0 0L340 0L340 150L0 150Z"/></clipPath></defs></svg></span>
            <span class="bi-ticket__copy">
              <h3>Hari H / tidak hadir</h3>
              <p>Potongan stub · DP hangus</p>
              <span class="bi-ticket__more"><span>Pembatalan mendadak di hari H atau tidak hadir memindai QR: potongan stub sehingga DP hangus.</span></span>
            </span>
          </button>
        </div>
        <div class="bi-ticket-detail-mob" id="bi-ticket-detail-mob" role="status" aria-live="polite" hidden>
          <div class="bi-ticket-detail-mob__head">
            <strong id="bi-tdm-title"></strong>
            <span id="bi-tdm-tag"></span>
          </div>
          <p id="bi-tdm-body"></p>
        </div>
      </div>
      <p class="bi-note" id="bi-note">Catatan: nominal DP &amp; aturan batal adalah estimasi default sistem dan dikonfirmasi saat reservasi di klinik.</p>
    </div>
  </section>

  <div class="cc-band cc-band--relief" data-cc-relief aria-hidden="true">
    <div class="cc-band__inner">
      <svg viewBox="0 0 1440 225" width="1440" height="225"></svg>
    </div>
  </div>

  <section id="prices" data-8b-section="prices" aria-labelledby="prices-heading">
    <div class="wrap">
      <div class="pr-top">
        <div class="pr-head">
          <h2 id="prices-heading" class="m-text-2" data-8b-motion="rise" data-8b-split="lines">Produk BCR Petcare.</h2>
          <p class="m-text">Makanan dan aksesoris kucing maupun anjing pilihan dengan stok langsung dari BCR Petcare.</p>
        </div>

        <div class="pr-controls" role="group" aria-label="Filter produk">
          <button type="button" class="pr-chip" data-pr-filter="" aria-pressed="true" style="--chip-bg:#fcd34d">
            <span class="pr-chip__ic" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none"><rect x="4" y="10" width="16" height="10" rx="3" fill="#d8cffc" stroke="#232142" stroke-width="1.6"/><path d="M8 10c0-3 2-5 4-5s4 2 4 5" stroke="#232142" stroke-width="1.6"/></svg>
            </span>
            <span>Semua ({{ $featuredProducts->count() }})</span>
          </button>
          <button type="button" class="pr-chip" data-pr-filter="Makanan" aria-pressed="false" style="--chip-bg:#9ec2ff">
            <span class="pr-chip__ic" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none"><rect x="6" y="4" width="12" height="16" rx="2.5" fill="#fff" stroke="#232142" stroke-width="1.6"/><rect x="6" y="4" width="12" height="5" rx="2" fill="#6e56cf"/></svg>
            </span>
            <span>Makanan</span>
          </button>
          <button type="button" class="pr-chip" data-pr-filter="Aksesoris" aria-pressed="false" style="--chip-bg:#f2b6df">
            <span class="pr-chip__ic" aria-hidden="true">
              <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="11" r="6" stroke="#232142" stroke-width="2"/><circle cx="12" cy="17" r="2.6" fill="#fcd34d" stroke="#232142" stroke-width="1.4"/></svg>
            </span>
            <span>Aksesoris</span>
          </button>
          <a class="btn-sel btn-sel--amber" href="{{ route('products.catalog') }}"><span class="sel-h sel-h--tl" aria-hidden="true"></span><span class="sel-h sel-h--tr" aria-hidden="true"></span><span class="sel-h sel-h--bl" aria-hidden="true"></span><span class="sel-h sel-h--br" aria-hidden="true"></span><span>Lihat Semua Katalog</span></a>
        </div>
      </div>

      <div class="pr-cards" id="pr-cards">
        @forelse ($featuredProducts as $product)
          @php
            $photo = $product->photoUrl();
            $frameCol = $product->frameToneColor();
          @endphp
          <a class="pr-card" href="{{ route('products.catalog.show', $product) }}" data-pr-cat="{{ $product->category }}" style="--frame-col: {{ $frameCol }};">
            <div class="pr-media">
              @if ($photo)
                <img src="{{ $photo }}" alt="{{ $product->name }}" width="480" height="360" loading="lazy" decoding="async">
              @else
                <div class="pr-media__fallback">{{ $product->category }}</div>
              @endif
            </div>
            <div class="pr-body">
              <span class="pr-cat">{{ $product->category }}</span>
              <h3 class="pr-name">{{ $product->name }}</h3>
              @if ($product->description)
                <p class="pr-desc">{{ \Illuminate\Support\Str::words($product->description, 9, '...') }}</p>
              @endif
              <div class="pr-foot">
                <span class="pr-price tabular-nums">{{ $product->formattedPrice() }}</span>
              </div>
            </div>
          </a>
        @empty
          <div class="pr-empty">
            <h3 class="m-text-3">Belum ada produk tersedia di etalase</h3>
            <p class="m-text-4" style="margin-top:6px;">Produk berstok aktif di katalog akan otomatis tampil di sini.</p>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <section id="bawa" aria-labelledby="bawa-heading">
    <div class="wrap">
      <div class="section-head">
        <h2 id="bawa-heading" class="m-text-2" data-8b-motion="rise" data-8b-split="lines">Daftar persiapan ke klinik.</h2>
        <p class="m-text">Centang perlengkapan yang sudah siap sebelum berangkat agar pemeriksaan berjalan tenang dan cepat.</p>
      </div>

      <div class="bw-shell">
        <div class="bw-side">
          <div class="pk-tab-row" role="group" aria-label="Pilih jenis hewan">
            <button type="button" class="pk-tab" data-bw-pet="kucing" aria-pressed="true">Kucing</button>
            <button type="button" class="pk-tab" data-bw-pet="anjing" aria-pressed="false">Anjing</button>
          </div>

          <div>
            <div class="bw-progress-meta">
              <span>Kesiapan keberangkatan</span>
              <span id="bw-count" class="tabular-nums">0 / 6 siap</span>
            </div>
            <progress id="bw-progress" class="bw-progress" max="6" value="0" aria-label="Progres kesiapan perlengkapan ke klinik"></progress>
          </div>

          <div class="bw-copy-row">
            <button type="button" class="btn-sel btn-sel--mint" id="bw-copy"><span class="sel-h sel-h--tl" aria-hidden="true"></span><span class="sel-h sel-h--tr" aria-hidden="true"></span><span class="sel-h sel-h--bl" aria-hidden="true"></span><span class="sel-h sel-h--br" aria-hidden="true"></span><span class="m-btn__label">Salin Daftar</span></button>
            <span id="bw-status" class="bw-status" role="status" aria-live="polite"></span>
          </div>
        </div>

        <div class="bw-list" id="bw-list" role="group" aria-label="Checklist perlengkapan">
          <label class="bw-item">
            <input type="checkbox" data-bw-check>
            <span><strong id="bw-label-0">Pet carrier tertutup</strong><span id="bw-desc-0">Agar kucing merasa aman dan tidak kabur saat menunggu giliran.</span></span>
          </label>
          <label class="bw-item">
            <input type="checkbox" data-bw-check>
            <span><strong>Kode QR reservasi</strong><span>Tersedia di halaman reservasi setelah pembayaran DP terverifikasi.</span></span>
          </label>
          <label class="bw-item">
            <input type="checkbox" data-bw-check>
            <span><strong>Buku vaksin &amp; obat cacing</strong><span>Membantu dokter mengecek riwayat pencegahan penyakit.</span></span>
          </label>
          <label class="bw-item">
            <input type="checkbox" data-bw-check>
            <span><strong>Foto/video gejala terbaru</strong><span>Rekam muntah, feses, kulit, atau cara berjalan saat keluhan muncul.</span></span>
          </label>
          <label class="bw-item">
            <input type="checkbox" data-bw-check>
            <span><strong>Catatan makan &amp; minum terakhir</strong><span>Termasuk merek pakan baru atau camilan dalam 48 jam terakhir.</span></span>
          </label>
          <label class="bw-item">
            <input type="checkbox" data-bw-check>
            <span><strong id="bw-label-5">Alas kain / tisu basah</strong><span id="bw-desc-5">Untuk berjaga-jaga bila kucing buang air selama perjalanan.</span></span>
          </label>
        </div>
      </div>
    </div>
  </section>

  <section id="faq" data-8b-section="faq" aria-labelledby="faq-heading">
    <div class="wrap fq-grid">
      <div class="fq-head">
        <h2 id="faq-heading" class="m-text-2" data-8b-motion="rise" data-8b-split="lines">Pertanyaan yang sering ditanyakan.</h2>
        <p class="m-text">Klik pertanyaan singkat di bawah untuk mendengar jawaban cepat dari Mochi, atau buka daftar FAQ lengkap.</p>

        <div class="tanya-box" id="tanya-mochi">
          <div class="tanya-stage">
            <button type="button" class="tanya-mascot" id="tanya-mascot" aria-label="Sapa maskot Mochi">
              <svg viewBox="0 0 120 120" fill="none" aria-hidden="true">
                <path d="M26 42L20 14L46 28Q60 24 74 28L100 14L94 42C106 54 106 76 96 90C86 102 74 106 60 106C46 106 34 102 24 90C14 76 14 54 26 42Z" fill="#ffffff" stroke="#232142" stroke-width="4" stroke-linejoin="round"/>
                <path d="M28 38L26 22L42 31Z" fill="#f2b6df"/>
                <path d="M92 38L94 22L78 31Z" fill="#f2b6df"/>
                <ellipse cx="44" cy="60" rx="5" ry="6.5" fill="#232142"/>
                <ellipse cx="42.5" cy="57.5" rx="1.8" ry="2.2" fill="#ffffff"/>
                <ellipse cx="76" cy="60" rx="5" ry="6.5" fill="#232142"/>
                <ellipse cx="74.5" cy="57.5" rx="1.8" ry="2.2" fill="#ffffff"/>
                <ellipse cx="32" cy="72" rx="6" ry="3.5" fill="#f2b6df" opacity=".75"/>
                <ellipse cx="88" cy="72" rx="6" ry="3.5" fill="#f2b6df" opacity=".75"/>
                <path d="M55 66H65L60 72Z" fill="#ec7ea6" stroke="#232142" stroke-width="1.8" stroke-linejoin="round"/>
                <path d="M50 76Q55 82 60 76Q65 82 70 76" stroke="#232142" stroke-width="2.6" stroke-linecap="round"/>
              </svg>
            </button>
            <div class="tanya-speech" id="tanya-speech" role="status" aria-live="polite">
              Halo! Pilih salah satu tombol di bawah supaya Mochi bantu jawab singkat.
            </div>
          </div>
          <div class="tanya-pills" role="group" aria-label="Pertanyaan cepat untuk Mochi">
            <button type="button" class="tanya-pill" data-tanya="0" aria-pressed="true">Diagnosis resmi?</button>
            <button type="button" class="tanya-pill" data-tanya="1" aria-pressed="false">Bayar DP &amp; QR?</button>
            <button type="button" class="tanya-pill" data-tanya="2" aria-pressed="false">Hewan apa saja?</button>
            <button type="button" class="tanya-pill" data-tanya="3" aria-pressed="false">Riwayat tersimpan?</button>
            <button type="button" class="tanya-pill" data-tanya="4" aria-pressed="false">Beli produk?</button>
          </div>
        </div>
      </div>
      <div class="fq-list" data-8b-items=":scope > details">
        <details class="fq-item" name="faq-accordion">
          <summary><span class="m-text-3">Apakah hasil skrining AI menggantikan dokter hewan?</span><span class="m-shape-6 fq-sign" aria-hidden="true"></span></summary>
          <p class="m-text">Tidak. Hasil dari asisten BCR Petcare merupakan skrining awal dan panduan perawatan aman di rumah, bukan diagnosis medis resmi. Jika kondisi darurat atau tidak membaik, segera bawa ke dokter hewan.</p>
        </details>
        <details class="fq-item" name="faq-accordion">
          <summary><span class="m-text-3">Hewan apa saja yang didukung oleh asisten BCR Petcare?</span><span class="m-shape-6 fq-sign" aria-hidden="true"></span></summary>
          <p class="m-text">Saat ini sistem skrining BCR Petcare dirancang khusus untuk keluhan kucing dan anjing, termasuk anak kucing maupun anak anjing.</p>
        </details>
        <details class="fq-item" name="faq-accordion">
          <summary><span class="m-text-3">Apa arti label DARURAT, SEGERA, dan PANTAU?</span><span class="m-shape-6 fq-sign" aria-hidden="true"></span></summary>
          <p class="m-text">DARURAT berarti perlu dibawa ke dokter hewan segera saat itu juga. SEGERA berarti disarankan pemeriksaan dalam 24 jam. PANTAU berarti bisa diobservasi 1–2 hari di rumah sambil mengawasi tanda memburuk.</p>
        </details>
        <details class="fq-item" name="faq-accordion">
          <summary><span class="m-text-3">Kapan QR Code check-in terbit dan bagaimana aturan batalnya?</span><span class="m-shape-6 fq-sign" aria-hidden="true"></span></summary>
          <p class="m-text">Konfigurasi default memakai DP Rp {{ number_format($dpAmount, 0, ',', '.') }} dari estimasi Rp {{ number_format($consultationFee, 0, ',', '.') }}. Begitu DP terverifikasi, QR Code check-in langsung terbit otomatis. Contoh skema pembatalan &amp; reschedule H-2 / H-1 / Hari H dapat dicoba langsung di bagian Rincian Biaya.</p>
          <div class="fq-ref-wrap"><a class="fq-ref" href="#biaya"><span class="fq-ref__glyph" aria-hidden="true">↳</span><span>Lihat Rincian Biaya</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a></div>
        </details>
        <details class="fq-item" name="faq-accordion">
          <summary><span class="m-text-3">Apakah riwayat chat konsultasi saya tersimpan?</span><span class="m-shape-6 fq-sign" aria-hidden="true"></span></summary>
          <p class="m-text">Ya. Setelah masuk ke akun Anda, riwayat percakapan di /chat otomatis tersimpan ke database dan bisa Anda hapus atau mulai ulang kapan pun lewat tombol Chat Baru.</p>
        </details>
        <details class="fq-item" name="faq-accordion">
          <summary><span class="m-text-3">Bagaimana cara melihat atau membeli perlengkapan?</span><span class="m-shape-6 fq-sign" aria-hidden="true"></span></summary>
          <p class="m-text">Produk yang tersedia tampil otomatis di bagian Produk di halaman ini dan dapat dibeli langsung di BCR Petcare saat kunjungan klinik.</p>
        </details>
        <details class="fq-item" name="faq-accordion">
          <summary><span class="m-text-3">Di mana alamat klinik dan kapan jadwal dokter ditampilkan?</span><span class="m-shape-6 fq-sign" aria-hidden="true"></span></summary>
          <p class="m-text">Alamat lengkap serta peta lokasi BCR Petcare &amp; Shop di Warujayeng, Tanjunganom, Kabupaten Nganjuk sudah tersedia di halaman ini, dan jadwal praktik aktif ditarik langsung dari sistem.</p>
          <div class="fq-ref-wrap"><a class="fq-ref" href="#lokasi"><span class="fq-ref__glyph" aria-hidden="true">↳</span><span>Lihat Lokasi Klinik</span><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></a></div>
        </details>
      </div>
    </div>
  </section>

  <section id="contact" data-8b-section="contact">
    <div class="ct-panel">
      <div class="ct-head">
        <h2 class="m-text-2" data-8b-motion="rise" data-8b-split="lines">Mulai skrining sekarang.</h2>
        <p class="m-text">Tulis ringkasan keluhan hewan peliharaanmu di formulir ini untuk langsung diarahkan ke ruang konsultasi AI BCR Petcare.</p>
      </div>
      <div class="ct-grid">
        <div class="ct-info">
          <div class="ct-photo" data-8b-motion="reshape" data-8b-enter="86%" data-from="arch">
            <img
              src="{{ asset('images/pets/clinic-lounge.jpg') }}"
              width="1200" height="800"
              alt="Ruang tunggu klinik hewan yang terang dan bersih"
              loading="lazy" decoding="async">
          </div>
          <dl class="ct-facts">
            <div class="ct-fact">
              <dt>Konsultasi AI</dt>
              <dd>Aktif 24/7 melalui formulir ini atau ruang chat akun Anda</dd>
            </div>
            <div class="ct-fact">
              <dt>Alamat Klinik</dt>
              <dd>Jl. R.A. Kartini, Bulakrejo, Warujayeng, Kec. Tanjunganom, Nganjuk 64482</dd>
            </div>
            <div class="ct-fact">
              <dt>Jam Operasional</dt>
              <dd>Sesuai jadwal praktik aktif di halaman ini</dd>
            </div>
            <div class="ct-fact">
              <dt>Kontak Resmi</dt>
              <dd>Melalui formulir konsultasi &amp; halaman akun website (tanpa WhatsApp)</dd>
            </div>
          </dl>
        </div>

        <form id="quick-triage-form" class="ct-form" action="{{ route('chat.index') }}" method="get">
          <label class="m-field">
            <span class="m-field__label">Nama Hewan (opsional)</span>
            <input class="m-field__input" id="qt-pet" name="pet" type="text" placeholder="Contoh: Mochi">
          </label>
          <label class="m-field">
            <span class="m-field__label">Jenis Hewan</span>
            <select class="m-field__input" id="qt-species" name="species">
              <option value="Kucing">Kucing</option>
              <option value="Anjing">Anjing</option>
            </select>
          </label>
          <label class="m-field ct-wide">
            <span class="m-field__label">Keluhan yang Dialami</span>
            <textarea class="m-field__input" id="qt-reason" name="reason" rows="3" placeholder="Tuliskan gejala utama dan sudah berapa lama dialami..." required></textarea>
          </label>
          <p class="m-text-4">Keluhan akan diteruskan ke ruang chat BCR Petcare (memerlukan login akun).</p>
          <button class="btn-sel btn-sel--amber" type="submit"><span class="sel-h sel-h--tl" aria-hidden="true"></span><span class="sel-h sel-h--tr" aria-hidden="true"></span><span class="sel-h sel-h--bl" aria-hidden="true"></span><span class="sel-h sel-h--br" aria-hidden="true"></span><span>Lanjut ke Chat AI</span></button>
        </form>
      </div>
    </div>
  </section>
</main>

<footer id="footer" data-8b-section="footer">
  <div class="ft-panel">
    <div class="ft-shapes" aria-hidden="true">
      <span class="m-shape" data-8b-motion="drift" data-drift="0.3" style="--drift-translate-y-from: 21px; --drift-translate-y-to: -21px; --drift-rotate-from: -12deg; --drift-rotate-to: 12deg"></span>
      <span class="m-shape-2" data-8b-motion="drift" data-drift="-0.3" style="--drift-translate-y-from: -21px; --drift-translate-y-to: 21px; --drift-rotate-from: 12deg; --drift-rotate-to: -12deg"></span>
      <span class="m-shape-3" data-8b-motion="drift" data-drift="0.3" style="--drift-translate-y-from: 21px; --drift-translate-y-to: -21px; --drift-rotate-from: -12deg; --drift-rotate-to: 12deg"></span>
      <span class="m-shape-4" data-8b-motion="drift" data-drift="-0.3" style="--drift-translate-y-from: -21px; --drift-translate-y-to: 21px; --drift-rotate-from: 12deg; --drift-rotate-to: -12deg"></span>
    </div>

    <div class="ft-brand">
      <p class="m-text-3">BCR Petcare — skrining awal kucing &amp; anjing, dokter hewan, dan pakan-aksesori.</p>
      <p class="m-text-4">Bukan diagnosis medis. Selalu konsultasikan kondisi serius ke dokter hewan profesional.</p>
    </div>

    <nav class="ft-col" aria-label="Navigasi layanan">
      <p class="m-text-4">Layanan</p>
      <a class="m-link-2" href="#cara-kerja">Cara Kerja</a>
      <a class="m-link-2" href="#kuis">Cek Keluhan Cepat</a>
      <a class="m-link-2" href="#tim">Tim Dokter</a>
      <a class="m-link-2" href="#jadwal">Jadwal Praktik</a>
      <a class="m-link-2" href="#lokasi">Lokasi Klinik</a>
      <a class="m-link-2" href="#biaya">Rincian Biaya</a>
      <a class="m-link-2" href="#prices">Produk</a>
    </nav>

    <nav class="ft-col" aria-label="Akses akun">
      <p class="m-text-4">Akun &amp; Akses</p>
      @auth
        <a class="m-link-2" href="{{ route('chat.index') }}">Ruang Konsultasi</a>
        @if (Auth::user()->isDokter())
          <a class="m-link-2" href="{{ route('dokter.index') }}">Panel Dokter</a>
        @elseif (Auth::user()->isAdmin())
          <a class="m-link-2" href="{{ route('admin.dashboard') }}">Panel Admin</a>
        @else
          <a class="m-link-2" href="{{ route('dashboard') }}">Beranda Saya</a>
        @endif
      @else
        <a class="m-link-2" href="{{ route('login') }}">Masuk</a>
        <a class="m-link-2" href="{{ route('register') }}">Daftar Akun</a>
        <a class="m-link-2" href="{{ route('chat.index') }}">Mulai Konsultasi</a>
      @endauth
    </nav>

    <div class="ft-col">
      <p class="m-text-4">Informasi</p>
      <a class="m-link-2" href="#tips">Tips Pertolongan Pertama</a>
      <a class="m-link-2" href="#bawa">Daftar ke Klinik</a>
      <a class="m-link-2" href="#faq">FAQ</a>
      <a class="m-link-2" href="#contact">Form Keluhan</a>
    </div>

    <div class="ft-base">
      <p class="m-text-4">&copy; {{ date('Y') }} BCR Petcare</p>
      <p class="m-text-4">IMRRR</p>
    </div>
  </div>
</footer>

<div class="jejak" id="jejak" aria-hidden="true">
  <span class="jejak__fill" id="jejak-fill"></span>
  <button type="button" class="jejak__cat" id="jejak-cat" tabindex="-1" aria-hidden="true">
    <svg viewBox="0 0 64 64" fill="none">
      <path d="M16 26L14 11L26 19Q32 17 38 19L50 11L48 26C54 32 53 45 44 50C38 53 26 53 20 50C11 45 10 32 16 26Z" fill="#ffffff" stroke="#232142" stroke-width="3.2" stroke-linejoin="round"/>
      <path d="M18 23L17 15L24 20Z" fill="#f2b6df"/>
      <path d="M46 23L47 15L40 20Z" fill="#f2b6df"/>
      <ellipse cx="24" cy="33" rx="3" ry="3.6" fill="#232142"/>
      <ellipse cx="40" cy="33" rx="3" ry="3.6" fill="#232142"/>
      <path d="M29 38H35L32 42Z" fill="#ec7ea6"/>
      <path d="M10 35H17M10 41H17M54 35H47M54 41H47" stroke="#6e56cf" stroke-width="2.2" stroke-linecap="round"/>
    </svg>
  </button>
</div>

<script data-8b-part="section-script:catcare-triage">
(() => {
  const KEY = 'catcare_first_message';
  const chatUrl = @json(route('chat.index'));
  const input = document.getElementById('landing-message');
  const heroForm = document.getElementById('hero-triage-form');
  const quickForm = document.getElementById('quick-triage-form');
  const chipWrap = document.getElementById('hero-prompt-chips');
  const speciesBtns = [...document.querySelectorAll('[data-species-btn]')];
  let activeSpecies = 'semua';

  const PROMPTS = {
    semua: [
      { label: '+ Kucing muntah & lesu', text: 'Kucing saya muntah dan tidak mau makan sejak kemarin' },
      { label: '+ Anjing garuk & rontok', text: 'Anjing saya garuk-garuk terus dan bulunya rontok' },
      { label: '+ Kucing bersin & berair', text: 'Kucing saya bersin-bersin dan matanya berair' },
    ],
    kucing: [
      { label: '+ Muntah & tidak nafsu makan', text: 'Kucing saya muntah dan tidak mau makan sejak kemarin' },
      { label: '+ Susah pipis di pasir', text: 'Kucing saya sering bolak-balik litter box tapi susah buang air kecil' },
      { label: '+ Bersin & mata berair', text: 'Kucing saya bersin berulang dan matanya berair' },
    ],
    anjing: [
      { label: '+ Garuk telinga & bulu rontok', text: 'Anjing saya garuk-garuk terus dan bulunya rontok' },
      { label: '+ Diare sejak pagi', text: 'Anjing saya diare sejak pagi dan terlihat lemas' },
      { label: '+ Kaku saat bangun tidur', text: 'Anjing senior saya tampak kaku saat bangun dan kurang nafsu makan' },
    ],
  };
  const PLACEHOLDERS = {
    semua: 'Ceritakan keluhan kucing atau anjingmu, misalnya nafsu makan turun, muntah, bersin, atau gatal sejak kapan...',
    kucing: 'Ceritakan kondisi kucingmu, misalnya umur, sejak kapan muntah/lesu, atau pola buang airnya...',
    anjing: 'Ceritakan kondisi anjingmu, misalnya ras/umur, gatal kulit, diare, atau perubahan aktivitas...',
  };

  function renderPromptChips(species) {
    if (!chipWrap) return;
    const list = PROMPTS[species] || PROMPTS.semua;
    chipWrap.innerHTML = '<span class="op-chips__label">Coba cepat:</span>' + list
      .map((item) => `<button type="button" class="op-prompt-chip" data-fill="${item.text.replace(/"/g, '&quot;')}">${item.label}</button>`)
      .join('');
    chipWrap.querySelectorAll('.op-prompt-chip').forEach((btn) => {
      btn.addEventListener('click', () => {
        if (!input) return;
        input.value = btn.getAttribute('data-fill') || '';
        resizeHeroInput();
        input.focus();
      });
    });
  }

  speciesBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      activeSpecies = btn.getAttribute('data-species-btn') || 'semua';
      speciesBtns.forEach((b) => b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'));
      if (input) input.placeholder = PLACEHOLDERS[activeSpecies] || PLACEHOLDERS.semua;
      renderPromptChips(activeSpecies);
    });
  });

  function goToChat(text) {
    let clean = (text || '').trim();
    if (!clean) {
      input?.focus();
      return;
    }
    if (activeSpecies !== 'semua' && !/(kucing|anjing)/i.test(clean)) {
      const label = activeSpecies === 'kucing' ? 'Kucing' : 'Anjing';
      clean = `Hewan: ${label}. Keluhan: ${clean}`;
    }
    try {
      sessionStorage.setItem(KEY, clean);
    } catch (_) {}
    window.location.href = chatUrl;
  }

  function resizeHeroInput() {
    if (!input) return;
    input.style.height = 'auto';
    const next = Math.min(input.scrollHeight, 136);
    input.style.height = next + 'px';
    input.style.overflowY = input.scrollHeight > 136 ? 'auto' : 'hidden';
  }

  if (input) {
    input.addEventListener('input', resizeHeroInput);
    input.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        if (e.isComposing || e.keyCode === 229) return;
        goToChat(input.value);
      }
    });
    window.addEventListener('pageshow', resizeHeroInput);
  }

  renderPromptChips('semua');

  heroForm?.addEventListener('submit', (e) => {
    e.preventDefault();
    goToChat(input?.value);
  });

  document.querySelectorAll('.chip-example').forEach((btn) => {
    btn.addEventListener('click', () => goToChat(btn.getAttribute('data-teks')));
  });

  quickForm?.addEventListener('submit', (e) => {
    e.preventDefault();
    if (!quickForm.reportValidity()) return;
    const pet = (document.getElementById('qt-pet')?.value || '').trim();
    const species = document.getElementById('qt-species')?.value || 'Kucing';
    const reason = (document.getElementById('qt-reason')?.value || '').trim();
    const prefix = pet ? `${species} (${pet})` : species;
    goToChat(`Hewan: ${prefix}. Keluhan: ${reason}`);
  });
})();
</script>

<script data-8b-part="section-script:catcare-fx">
(() => {
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const clamp = (v, a, b) => Math.max(a, Math.min(b, v));
  const ramp = (v, a, b) => {
    const t = clamp((v - a) / (b - a), 0, 1);
    return t * t * (3 - 2 * t);
  };

  /* 1. Hero Cursor Gaze, Parallax & Click Sparkle Burst */
  const hero = document.getElementById('opening');
  const fx = document.querySelector('[data-hero-fx]');
  if (fx && hero) {
    const mascots = [...fx.querySelectorAll('.fx-mascot')];
    const gaze = (el, mx, my) => {
      const pupil = el.querySelector('.fx-pupil');
      if (!pupil) return;
      const r = el.getBoundingClientRect();
      const dx = mx - (r.left + r.width * 0.5);
      const dy = my - (r.top + r.height * 0.48);
      const k = Math.min(1, Math.hypot(dx, dy) / 260);
      const a = Math.atan2(dy, dx);
      pupil.setAttribute('transform', `translate(${(Math.cos(a) * 3.6 * k).toFixed(2)} ${(Math.sin(a) * 3.6 * k).toFixed(2)})`);
    };

    const spawnBurst = (el) => {
      if (reduced) return;
      const r = el.getBoundingClientRect();
      const cx = r.left + r.width / 2;
      const cy = r.top + r.height / 2;
      const palette = ['#6e56cf', '#8fd4c1', '#ec7ea6', '#fcd34d'];
      for (let i = 0; i < 10; i++) {
        const s = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        s.setAttribute('viewBox', '0 0 24 24');
        s.setAttribute('class', 'cc-burst');
        s.setAttribute('aria-hidden', 'true');
        s.innerHTML = '<path d="M12 2 L14.5 9.5 L22 12 L14.5 14.5 L12 22 L9.5 14.5 L2 12 L9.5 9.5 Z" fill="currentColor"/>';
        const ang = ((i + Math.random() * 0.55) / 10) * Math.PI * 2;
        const dist = 56 + Math.random() * 48;
        s.style.color = palette[i % palette.length];
        s.style.setProperty('--bx0', `${cx.toFixed(1)}px`);
        s.style.setProperty('--by0', `${cy.toFixed(1)}px`);
        s.style.setProperty('--bx1', `${(cx + Math.cos(ang) * dist).toFixed(1)}px`);
        s.style.setProperty('--by1', `${(cy + Math.sin(ang) * dist).toFixed(1)}px`);
        document.body.append(s);
        s.addEventListener('animationend', () => s.remove(), { once: true });
        setTimeout(() => s.remove(), 950);
      }
    };
    window.__ccBurst = spawnBurst;

    mascots.forEach((m) => {
      m.addEventListener('click', () => {
        m.classList.remove('is-pop');
        void m.offsetWidth;
        m.classList.add('is-pop');
        spawnBurst(m);
      });
    });

    if (!reduced) {
      let heroSeen = true;
      new IntersectionObserver(([entry]) => {
        heroSeen = entry.isIntersecting;
        fx.classList.toggle('is-fx-still', !heroSeen);
      }, { threshold: 0.02 }).observe(hero);

      if (matchMedia('(hover: hover) and (pointer: fine)').matches) {
        const layers = [...fx.querySelectorAll('[data-depth]')];
        let tx = 0, ty = 0, cx = 0, cy = 0, raf = 0;
        const step = () => {
          cx += (tx - cx) * 0.09;
          cy += (ty - cy) * 0.09;
          layers.forEach((el) => {
            const d = parseFloat(el.dataset.depth || '0');
            el.style.translate = `${(cx * d).toFixed(2)}px ${(cy * d).toFixed(2)}px`;
          });
          mascots.forEach((m) => gaze(m, tx + innerWidth / 2, ty + innerHeight / 2));
          raf = heroSeen && (Math.abs(tx - cx) + Math.abs(ty - cy) > 0.2) ? requestAnimationFrame(step) : 0;
        };
        addEventListener('pointermove', (e) => {
          if (!heroSeen) return;
          tx = e.clientX - innerWidth / 2;
          ty = e.clientY - innerHeight / 2;
          if (!raf) raf = requestAnimationFrame(step);
        }, { passive: true });
      }
    }
  }

  /* 2. Shared SVG 5-Layer BCR Petcare Ribbon Helper */
  const ribbonSvg = (scale, d) => {
    const layers = [
      [42 * scale, '#232142'],
      [36 * scale, '#ffffff'],
      [22 * scale, '#6e56cf'],
      [12 * scale, '#8fd4c1'],
      [5 * scale, '#f2b6df'],
    ];
    return layers
      .map(([w, col]) => `<path class="paste__l" pathLength="1" d="${d}" stroke-width="${w.toFixed(1)}" style="stroke:${col}"/>`)
      .join('');
  };

  /* Efficient scroll-linked driver: only updates while element is in viewport */
  const mountBand = (sel, init, progressFn) => {
    const box = document.querySelector(sel);
    const svg = box?.querySelector('svg');
    if (!box || !svg) return;
    const draw = init(svg);
    if (!draw) return;

    if (reduced) {
      draw(1);
      return;
    }

    let seen = false;
    let raf = 0;
    const measureProgress = () => {
      raf = 0;
      const r = box.getBoundingClientRect();
      const vh = innerHeight || 800;
      const p = progressFn ? progressFn(r, vh, box) : clamp((vh * 0.92 - r.top) / (vh * 0.72 + r.height), 0, 1);
      draw(p);
    };
    const queue = () => {
      if (!raf && seen) raf = requestAnimationFrame(measureProgress);
    };

    new IntersectionObserver(([entry]) => {
      seen = entry.isIntersecting;
      if (seen) measureProgress();
    }, { rootMargin: '120px 0px' }).observe(box);

    addEventListener('scroll', queue, { passive: true });
    addEventListener('resize', () => {
      if (seen) queue();
    }, { passive: true });
    measureProgress();
  };

  /* Band 1: Sisir Besi Grooming Menyisir Pita Perawatan 5 Warna */
  mountBand('[data-cc-comb]', (svg) => {
    const lines = [...svg.querySelectorAll('.paste__l')];
    const comb = svg.querySelector('.cc-comb__tool');
    const guide = lines[0];
    if (!guide || !comb) return null;
    const len = guide.getTotalLength();

    return (p) => {
      const u = clamp(p, 0.03, 1);
      lines.forEach((l) => { l.style.strokeDashoffset = (1 - u).toFixed(4); });
      const a = guide.getPointAtLength(len * u);
      const b = guide.getPointAtLength(Math.max(0, len * u - 10));
      const tilt = Math.atan2(a.y - b.y, Math.max(1, a.x - b.x)) * 180 / Math.PI;
      comb.setAttribute('transform', `translate(${a.x.toFixed(1)} ${a.y.toFixed(1)}) rotate(${(tilt * 0.45).toFixed(1)})`);
    };
  });

  /* Band 2: Walking Cat (Kusut 0% -> Bersih & Ceria + Busa Sabun 100%) — now anchored to #tim hanging badges */
  const timGround = (x) => 168 + Math.sin(x / 185) * 13;
  let timOnRibbonTip = null;
  let lastTimTipX = 1540;
  mountBand('[data-cc-walker]', (svg) => {
    const pts = [];
    for (let x = 1540; x >= -100; x -= 12) pts.push(`${x} ${timGround(x).toFixed(1)}`);
    const fullPath = `M${pts.join('L')}`;
    const legMarkup = '<g class="cc-leg"><path fill="none" stroke="#232142" stroke-width="5.5" stroke-linecap="round"/><ellipse cx="0" cy="0" rx="11" ry="5.5" fill="#ec7ea6" stroke="#232142" stroke-width="2"/></g>';
    const armMarkup = '<path class="cc-arm cc-arm--back" fill="none" stroke="#232142" stroke-width="4.5" stroke-linecap="round"/>';
    const CAT_PATH = 'M24 62 L16 32 L44 48 Q60 44 76 48 L104 32 L96 62 C114 80 112 136 60 136 C8 136 6 80 24 62 Z';

    svg.innerHTML = `<path class="tim-guide" d="${fullPath}"/>` + ribbonSvg(0.86, fullPath)
      + `<g class="cc-walker">
          <path class="cc-tail" d="M16 116 C-14 112 -18 76 4 76" fill="none" stroke="#232142" stroke-width="5" stroke-linecap="round"/>
          ${armMarkup}
          ${legMarkup}
          ${legMarkup}
          <g class="cc-cat-body">
            <path d="${CAT_PATH}" fill="#ffffff"/>
            <path class="cc-stain" d="${CAT_PATH}" fill="#f5eed8"/>
            <g class="cc-stain-spots">
              <ellipse cx="38" cy="76" rx="9" ry="6" fill="#e6d5a7"/>
              <ellipse cx="78" cy="112" rx="11" ry="7" fill="#e6d5a7"/>
            </g>
            <path d="M24 76 C18 92 20 112 28 122" fill="none" stroke="#ffffff" stroke-width="4" stroke-linecap="round"/>
            <path class="paste__o" d="${CAT_PATH}"/>
            <path class="cc-ear-l" d="M26 57 L22 40 L40 50 Z" fill="#f2b6df"/>
            <path class="cc-ear-r" d="M94 57 L98 40 L80 50 Z" fill="#f2b6df"/>
            <path class="cc-arm cc-arm--front" d="M96 92 Q116 102 106 118" fill="none" stroke="#232142" stroke-width="4.5" stroke-linecap="round"/>
            <ellipse class="cc-cheek-l" cx="34" cy="99" rx="6" ry="3.5" fill="#f2b6df" opacity=".45"/>
            <ellipse class="cc-cheek-r" cx="86" cy="99" rx="6" ry="3.5" fill="#f2b6df" opacity=".45"/>
            <g class="cc-eyes">
              <ellipse cx="43" cy="83" rx="4.5" ry="6" fill="#232142"/>
              <ellipse cx="77" cy="83" rx="4.5" ry="6" fill="#232142"/>
              <ellipse cx="41.5" cy="80.5" rx="1.6" ry="2" fill="#ffffff"/>
              <ellipse cx="75.5" cy="80.5" rx="1.6" ry="2" fill="#ffffff"/>
            </g>
            <path class="cc-mouth" fill="none" stroke="#232142" stroke-width="2.6" stroke-linecap="round"/>
          </g>
          ${Array.from({ length: 6 }, (_, i) => {
            const cols = ['#6e56cf', '#8fd4c1', '#f2b6df'];
            return `<circle class="cc-bubble" r="9.5" stroke="${cols[i % 3]}"/>`;
          }).join('')}
          <g class="cc-glad">
            <path d="M-24 28 L-21 37 L-12 40 L-21 43 L-24 52 L-27 43 L-36 40 L-27 37 Z" fill="#8fd4c1"/>
            <path d="M138 18 L141 28 L151 31 L141 34 L138 44 L135 34 L125 31 L135 28 Z" fill="#6e56cf"/>
          </g>
        </g>`;

    const lines = [...svg.querySelectorAll('.paste__l')];
    const guide = lines[0];
    const walker = svg.querySelector('.cc-walker');
    const body = svg.querySelector('.cc-cat-body');
    const stain = svg.querySelector('.cc-stain');
    const spots = svg.querySelector('.cc-stain-spots');
    const eyes = svg.querySelector('.cc-eyes');
    const mouth = svg.querySelector('.cc-mouth');
    const legs = [...svg.querySelectorAll('.cc-leg')];
    const armBack = svg.querySelector('.cc-arm--back');
    const armFront = svg.querySelector('.cc-arm--front');
    const bubbles = [...svg.querySelectorAll('.cc-bubble')];
    const glad = svg.querySelector('.cc-glad');
    const cheeks = [svg.querySelector('.cc-cheek-l'), svg.querySelector('.cc-cheek-r')];
    const len = guide.getTotalLength();

    return (p) => {
      const u = clamp(p, 0.04, 1);
      lines.forEach((l) => { l.style.strokeDashoffset = (1 - u).toFixed(4); });
      const pt = guide.getPointAtLength(len * u);
      const x = pt.x - 42;
      const step = x / 28;
      const k = ramp(u, 0.22, 0.78);
      const bob = Math.abs(Math.sin(step)) * 5.5;

      walker.setAttribute('transform', `translate(${(x - 60).toFixed(1)} ${(timGround(x) - 134).toFixed(1)})`);
      body.setAttribute('transform', `translate(0 ${(-bob).toFixed(1)}) rotate(${(-2.5 + Math.sin(step) * 3.5).toFixed(1)} 60 120)`);
      stain.style.opacity = (1 - k).toFixed(3);
      spots.style.opacity = (1 - k).toFixed(3);
      cheeks.forEach((c) => { if (c) c.style.opacity = (0.45 + 0.35 * k).toFixed(3); });

      const eyeScaleY = (0.28 + 0.72 * k).toFixed(3);
      eyes.setAttribute('transform', `translate(${(-4 * (1 - k)).toFixed(2)} ${(83 * (1 - (0.28 + 0.72 * k))).toFixed(2)}) scale(1 ${eyeScaleY})`);
      mouth.setAttribute('d', `M50 ${(102 - k * 3).toFixed(1)} Q60 ${(94 + 17 * k).toFixed(1)} 70 ${(102 - k * 3).toFixed(1)}`);

      legs.forEach((g, i) => {
        const ang = step + i * Math.PI;
        const hip = i ? 78 : 42;
        const fx = hip + Math.cos(ang) * 14;
        const fy = 158 - Math.max(0, Math.sin(ang)) * 12;
        g.firstChild.setAttribute('d', `M${hip} ${(124 - bob).toFixed(1)} Q${hip - 5} ${(142 - bob / 2).toFixed(1)} ${fx.toFixed(1)} ${(fy - 4).toFixed(1)}`);
        g.lastChild.setAttribute('transform', `translate(${fx.toFixed(1)} ${fy.toFixed(1)}) rotate(${(Math.max(0, Math.sin(ang)) * 14).toFixed(1)})`);
      });

      const swing = Math.cos(step) * 14;
      armBack.setAttribute('d', `M24 ${(90 - bob).toFixed(1)} Q6 ${(98 - bob).toFixed(1)} ${(14 + swing).toFixed(1)} ${(115 - bob).toFixed(1)}`);
      armFront.setAttribute('d', `M96 92 Q116 102 ${(106 - swing).toFixed(1)} 118`);

      const foamy = Math.sin(Math.PI * ramp(u, 0.14, 0.9));
      bubbles.forEach((b, j) => {
        const life = (u * 5 + j / 6) % 1;
        const bx = -12 + ((j * 43) % 134) + life * 16;
        const by = 82 - ((j * 27) % 48) - life * 36;
        const sc = Math.sin(Math.PI * life) * foamy * (0.65 + (j % 3) * 0.25);
        b.setAttribute('transform', `translate(${bx.toFixed(1)} ${by.toFixed(1)}) scale(${sc.toFixed(3)})`);
      });

      glad.style.opacity = ramp(u, 0.72, 0.94).toFixed(3);
      lastTimTipX = pt.x;
      if (typeof timOnRibbonTip === 'function') timOnRibbonTip(pt.x, u);
    };
  }, (_r, vh, box) => {
    const stageRect = (box.closest('#tim-stage') || box).getBoundingClientRect();
    return clamp((vh * 0.92 - stageRect.top) / Math.max(1, vh * 0.62), 0, 1);
  });

  /* Band 3: Surfing Dog Menenangkan Gelombang Menuju Section Konsultasi */
  mountBand('[data-cc-relief]', (svg) => {
    const pts = [];
    let ph = 0.6;
    for (let x = -80; x <= 1520; x += 10) {
      const t = clamp(x / 1440, 0, 1);
      ph += 10 * (0.0175 - 0.0085 * t);
      const y = 166 + Math.sin(ph) * 40 * (1 - t * 0.74) - t * t * 14;
      pts.push(`${x} ${y.toFixed(1)}`);
    }
    const waveD = `M${pts.join('L')}`;
    svg.innerHTML = `<path class="cc-wave-fill" d="${waveD}L1520 234L-80 234Z"/>` + ribbonSvg(0.92, waveD)
      + `<g class="cc-rider">
          <path d="M4 134 Q60 120 116 134 Q60 150 4 134 Z" fill="#8fd4c1" stroke="#232142" stroke-width="2.8" stroke-linejoin="round"/>
          <ellipse cx="-12" cy="130" rx="6" ry="4" fill="#ffffff" stroke="#6e56cf" stroke-width="1.8"/>
          <ellipse cx="-24" cy="122" rx="4" ry="3" fill="#ffffff" stroke="#8fd4c1" stroke-width="1.6"/>
          <path d="M18 102 C-10 94 -14 68 4 64" fill="none" stroke="#232142" stroke-width="5" stroke-linecap="round"/>
          <path d="M28 60 C-2 64 -8 96 12 102 C24 106 28 84 28 60 Z" fill="#d8cffc" stroke="#232142" stroke-width="2.8" stroke-linejoin="round"/>
          <path d="M28 58 C18 82 22 124 60 124 C98 124 102 82 92 58 C78 38 42 38 28 58 Z" fill="#fffbeb"/>
          <ellipse cx="46" cy="74" rx="12" ry="12" fill="#e9e5ff"/>
          <path d="M28 58 C18 82 22 124 60 124 C98 124 102 82 92 58 C78 38 42 38 28 58 Z" fill="none" stroke="#232142" stroke-width="3.2" stroke-linejoin="round"/>
          <path d="M90 60 C122 64 128 96 108 102 C96 106 90 84 90 60 Z" fill="#6e56cf" stroke="#232142" stroke-width="2.8" stroke-linejoin="round"/>
          <path d="M34 112 Q60 126 86 112 L60 130 Z" fill="#f2b6df" stroke="#232142" stroke-width="2.2" stroke-linejoin="round"/>
          <ellipse cx="38" cy="91" rx="6" ry="3.5" fill="#f2b6df" opacity=".7"/>
          <ellipse cx="82" cy="91" rx="6" ry="3.5" fill="#f2b6df" opacity=".7"/>
          <g class="cc-dog-eyes">
            <ellipse cx="43.5" cy="76" rx="4.5" ry="6" fill="#232142"/>
            <ellipse cx="42" cy="73.5" rx="1.6" ry="2" fill="#ffffff"/>
            <ellipse cx="76.5" cy="76" rx="4.5" ry="6" fill="#232142"/>
            <ellipse cx="75" cy="73.5" rx="1.6" ry="2" fill="#ffffff"/>
          </g>
          <ellipse cx="60" cy="88" rx="6" ry="4" fill="#232142"/>
          <path class="cc-dog-smile" d="M49 95 Q60 111 71 95 Z" fill="#ec7ea6" stroke="#232142" stroke-width="2.2" stroke-linejoin="round"/>
          <g class="cc-dog-glad">
            <path d="M-14 46 L-11 58 L1 61 L-11 64 L-14 76 L-17 64 L-29 61 L-17 58 Z" fill="#6e56cf"/>
            <path d="M134 34 L136 42 L144 44 L136 46 L134 54 L132 46 L124 44 L132 42 Z" fill="#8fd4c1"/>
          </g>
        </g>`;

    const lines = [...svg.querySelectorAll('.paste__l')];
    const guide = lines[0];
    const rider = svg.querySelector('.cc-rider');
    const smile = svg.querySelector('.cc-dog-smile');
    const glad = svg.querySelector('.cc-dog-glad');
    const len = guide.getTotalLength();

    return (p) => {
      const u = clamp(p, 0.05, 1);
      lines.forEach((l) => { l.style.strokeDashoffset = (1 - u).toFixed(4); });
      const at = Math.max(0, len * u - 54);
      const a = guide.getPointAtLength(at);
      const b = guide.getPointAtLength(Math.min(len, at + 12));
      const tilt = Math.atan2(b.y - a.y, Math.max(1, b.x - a.x)) * 180 / Math.PI;
      rider.setAttribute('transform', `translate(${(a.x - 60).toFixed(1)} ${(a.y - 134).toFixed(1)}) rotate(${(tilt * 0.72).toFixed(1)} 60 134)`);
      const k = ramp(u, 0.25, 0.72);
      smile.style.opacity = k.toFixed(3);
      glad.style.opacity = ramp(u, 0.65, 0.92).toFixed(3);
    };
  });

  /* 2b. #tim Hanging Lanyard ID Badges (Mintbloom Dental motion: ribbon anchor sync + scroll sway + damped spring pendulum) */
  const timStage = document.getElementById('tim-stage');
  if (timStage) {
    const badges = [...timStage.querySelectorAll('.tim-badge')];
    const ribbonBox = timStage.querySelector('.tim-ribbon');
    const ribbonSvgEl = ribbonBox?.querySelector('svg');
    const desktopMQ = matchMedia('(min-width: 961px)');
    const swingPairs = [[-7, -1.5], [5, 1.2], [-4, -0.8], [6, 1.6]];
    const reach = [1, 0.8, 1.1, 0.9];

    const syncRibbonAnchors = () => {
      if (!desktopMQ.matches || !ribbonSvgEl) {
        badges.forEach((b) => b.style.removeProperty('--badge-drop'));
        return;
      }
      const rRect = ribbonSvgEl.getBoundingClientRect();
      if (!rRect.width) return;
      const scaleX = 1440 / rRect.width;
      const scaleY = rRect.height / 225;
      badges.forEach((b) => {
        const bRect = b.getBoundingClientRect();
        const cx = bRect.left + bRect.width / 2;
        const svgX = clamp((cx - rRect.left) * scaleX, 0, 1440);
        const yPx = Math.round(timGround(svgX) * scaleY);
        b.style.setProperty('--badge-drop', `${yPx}px`);
      });
    };

    syncRibbonAnchors();
    addEventListener('resize', syncRibbonAnchors, { passive: true });
    if (document.fonts?.ready) document.fonts.ready.then(syncRibbonAnchors);

    if (!reduced) {
      let lastScroll = scrollY;
      let lastTime = performance.now();
      let scrollVel = 0;
      let seen = false;
      let raf = 0;
      timStage.classList.add('is-ribbon-synced');
      const easeOutCubic = (t) => 1 - Math.pow(1 - t, 3);
      const easeOutBack = (t) => 1 + 1.9 * Math.pow(t - 1, 3) + 0.9 * Math.pow(t - 1, 2);

      const state = badges.map((b, i) => ({
        b,
        body: b.querySelector('.tim-badge__body'),
        svgX: 1200 - i * 320,
        rv: 0,
        prevRv: 0,
        a: 0,
        w: 0,
        shown: 999,
        from: swingPairs[i % 4][0],
        to: swingPairs[i % 4][1],
        reach: reach[i % 4],
      }));

      const syncBadgeSvgX = () => {
        if (!ribbonSvgEl) return;
        const rRect = ribbonSvgEl.getBoundingClientRect();
        if (!rRect.width) return;
        const scaleX = 1440 / rRect.width;
        state.forEach((s) => {
          const bRect = s.b.getBoundingClientRect();
          const cx = bRect.left + bRect.width / 2;
          s.svgX = clamp((cx - rRect.left) * scaleX, 0, 1440);
        });
      };
      syncBadgeSvgX();
      if (typeof ResizeObserver !== 'undefined' && ribbonSvgEl) {
        new ResizeObserver(() => {
          syncRibbonAnchors();
          syncBadgeSvgX();
          applyScrollSway();
        }).observe(ribbonSvgEl);
      }
      addEventListener('resize', () => {
        syncBadgeSvgX();
        applyScrollSway();
      }, { passive: true });

      badges.forEach((b, i) => {
        b.addEventListener('pointermove', (e) => {
          if (e.pointerType !== 'mouse' || !desktopMQ.matches || state[i].rv < 0.2) return;
          state[i].w -= clamp(e.movementX || 0, -14, 14) * 0.016;
        }, { passive: true });
      });

      const applyScrollSway = () => {
        if (!desktopMQ.matches) {
          state.forEach((s) => {
            s.rv = 1;
            s.b.classList.add('is-revealed');
            s.b.style.opacity = '';
            s.b.style.transform = '';
            s.b.style.rotate = '';
          });
          return;
        }
        const tipX = lastTimTipX;
        state.forEach((s, i) => {
          // Badge drops in strictly AFTER the leading ribbon tip crosses its strap position
          const raw = clamp((s.svgX + 26 - tipX) / 138, 0, 1);
          const op = clamp(raw * 1.55, 0, 1);
          const dropY = (1 - easeOutCubic(raw)) * -36;
          const sc = 0.88 + 0.12 * clamp(easeOutBack(raw), 0, 1.06);
          const rot = s.from + (s.to - s.from) * easeOutCubic(raw);

          // Kick a lively pendulum swing right as the Walking Cat hangs each card onto the ribbon
          if (s.prevRv < 0.18 && raw >= 0.18) {
            s.w += (i % 2 === 0 ? 1 : -1) * 1.15;
          }
          s.prevRv = raw;
          s.rv = raw;

          s.b.style.opacity = op.toFixed(3);
          s.b.style.rotate = `${rot.toFixed(2)}deg`;
          s.b.style.transform = `translate3d(0, ${dropY.toFixed(1)}px, 0) scale(${sc.toFixed(3)})`;
          s.b.classList.toggle('is-revealed', raw >= 0.25);
        });
      };

      timOnRibbonTip = () => applyScrollSway();

      const tick = (now) => {
        raf = 0;
        if (!seen) return;
        const dt = clamp((now - lastTime) / 16.6667, 0.2, 2.5);
        lastTime = now;
        const curY = scrollY;
        const rawV = (curY - lastScroll) / dt;
        const dv = rawV - scrollVel;
        scrollVel = rawV;
        lastScroll = curY;

        applyScrollSway();

        const tSec = now * 0.001;
        state.forEach((s, i) => {
          if (!desktopMQ.matches) {
            s.body?.style.setProperty('--a', '0');
            return;
          }
          s.w += (-s.a * 0.011 + clamp(dv, -6, 6) * 0.008 * s.reach + Math.sin(tSec * 1.1 + i * 1.7) * 0.0035) * dt;
          s.w *= Math.pow(0.965, dt);
          s.a += s.w * dt;
          if (Math.abs(s.a) > 7) {
            s.a = Math.sign(s.a) * 7;
            s.w *= -0.25;
          }
          if (Math.abs(s.a - s.shown) > 0.015) {
            s.shown = s.a;
            s.body?.style.setProperty('--a', s.a.toFixed(2));
          }
        });

        raf = requestAnimationFrame(tick);
      };

      new IntersectionObserver(([entry]) => {
        seen = entry.isIntersecting;
        if (seen && !raf) {
          lastScroll = scrollY;
          lastTime = performance.now();
          syncRibbonAnchors();
          syncBadgeSvgX();
          applyScrollSway();
          raf = requestAnimationFrame(tick);
        }
      }, { rootMargin: '160px 0px' }).observe(timStage);

      addEventListener('scroll', () => {
        if (seen && desktopMQ.matches) applyScrollSway();
      }, { passive: true });
      applyScrollSway();
    }
  }

  /* 3. Cara Kerja Sticky Media + Vertical Ruler + Clip-Path Wipe (Mintbloom #visit adaptation) */
  const visitSec = document.querySelector('[data-cc-visit]');
  if (visitSec && !reduced) {
    const imgs = [...visitSec.querySelectorAll('.cc-visit__img')];
    const stepsWrap = visitSec.querySelector('.cc-visit__steps');
    const steps = [...visitSec.querySelectorAll('.vstep')];
    const nowEl = visitSec.querySelector('.cc-visit__now');
    const ruler = visitSec.querySelector('.ruler');
    const thumb = visitSec.querySelector('.ruler__thumb');
    const pad2 = (n) => String(n).padStart(2, '0');

    visitSec.classList.add('cc-visit-ready');

    let raf = 0;
    let activeIdx = 0;

    const updateVisit = () => {
      raf = 0;
      if (!stepsWrap || !steps.length) return;
      const vh = innerHeight || 800;
      const wrapRect = stepsWrap.getBoundingClientRect();
      const focusY = vh * 0.6;
      const progress = clamp((focusY - wrapRect.top) / Math.max(1, wrapRect.height), 0, 1);

      if (ruler) ruler.style.setProperty('--p', progress.toFixed(4));
      if (thumb) thumb.textContent = `${Math.round(progress * 100)}%`;

      // Wipe each stacked image upward cleanly as its matching step approaches focus
      imgs.forEach((img, idx) => {
        if (idx === 0 || !steps[idx]) return;
        const sr = steps[idx].getBoundingClientRect();
        const wipe = clamp((vh * 0.78 - sr.top) / (vh * 0.34), 0, 1);
        img.style.clipPath = `inset(${((1 - wipe) * 100).toFixed(2)}% 0% 0% 0%)`;
      });

      // Highlight the step crossing the focus line & update 01 / 04 counter
      let idx = steps.findIndex((el) => el.getBoundingClientRect().bottom > focusY);
      if (idx < 0) idx = steps.length - 1;
      if (idx !== activeIdx) {
        activeIdx = idx;
        steps.forEach((el, j) => el.classList.toggle('is-on', j === idx));
        if (nowEl) nowEl.textContent = pad2(idx + 1);
      }
    };

    const queueVisit = () => {
      if (!raf) raf = requestAnimationFrame(updateVisit);
    };

    addEventListener('scroll', queueVisit, { passive: true });
    addEventListener('resize', queueVisit, { passive: true });
    updateVisit();
  }
})();
</script>

<script data-8b-part="section-script:navigation">
(() => {
  const nav = document.getElementById('navigation');
  const drawer = document.getElementById('nav-drawer');
  const openBtn = document.getElementById('nav-open');
  const closeBtn = document.getElementById('nav-close');
  const sheet = drawer?.querySelector('.nav-drawer__sheet');

  if (drawer && openBtn && closeBtn && sheet) {
    let supportsDisplayTransition;
    const canTransitionDisplay = () => {
      if (supportsDisplayTransition !== undefined) return supportsDisplayTransition;
      if (!window.CSS?.supports?.('transition-behavior', 'allow-discrete') || !document.body) return false;
      const probe = document.createElement('div');
      probe.style.cssText = 'transition: display 1s allow-discrete !important; display: block;';
      document.body.appendChild(probe);
      getComputedStyle(probe).display;
      probe.style.display = 'none';
      supportsDisplayTransition = getComputedStyle(probe).display === 'block';
      probe.remove();
      return supportsDisplayTransition;
    };
    const supportsTopLayerExit = () => window.CSS?.supports?.('overlay', 'auto') && canTransitionDisplay();

    const openDrawer = () => {
      if (drawer.open) return;
      drawer.removeAttribute('data-closing');
      window.motionKit?.wheel?.stop();
      drawer.showModal();
      openBtn.setAttribute('aria-expanded', 'true');
    };

    const closeDrawer = async () => {
      if (!drawer.open) return;
      if (!supportsTopLayerExit()) {
        drawer.setAttribute('data-closing', '');
        const anims = drawer.getAnimations({ subtree: true });
        if (anims.length > 0) {
          await Promise.race([
            Promise.allSettled(anims.map((a) => a.finished)),
            new Promise((r) => setTimeout(r, 420)),
          ]);
        }
        if (!drawer.hasAttribute('data-closing')) return;
        drawer.removeAttribute('data-closing');
      }
      drawer.close();
    };

    openBtn.addEventListener('click', openDrawer);
    closeBtn.addEventListener('click', closeDrawer);
    sheet.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => { closeDrawer(); }));

    // Light-dismiss fallback for browsers without <dialog closedby> (Safari)
    if (!('closedBy' in HTMLDialogElement.prototype)) {
      drawer.addEventListener('click', (event) => {
        if (event.target !== drawer) return;
        const rect = sheet.getBoundingClientRect();
        const inside = (
          rect.top <= event.clientY &&
          event.clientY <= rect.top + rect.height &&
          rect.left <= event.clientX &&
          event.clientX <= rect.left + rect.width
        );
        if (!inside) closeDrawer();
      });
    } else {
      drawer.addEventListener('click', (event) => {
        if (event.target === drawer) closeDrawer();
      });
    }

    drawer.addEventListener('cancel', (event) => {
      if (event.cancelable) {
        event.preventDefault();
        closeDrawer();
      }
    });
    drawer.addEventListener('close', () => {
      drawer.removeAttribute('data-closing');
      openBtn.setAttribute('aria-expanded', 'false');
      window.motionKit?.wheel?.start();
    });
  }

  let last = window.scrollY, travel = 0, frame = 0, anchorLockUntil = 0;
  const update = () => {
    frame = 0;
    const y = window.scrollY, delta = y - last;
    last = y;
    if (!delta) return;
    if (performance.now() < anchorLockUntil) {
      nav.dataset.hidden = 'false';
      travel = 0;
      return;
    }
    travel = Math.sign(delta) === Math.sign(travel) ? travel + delta : delta;
    if (y < 120 || travel < -24) nav.dataset.hidden = 'false';
    else if (travel > 24 && (!drawer || !drawer.open) && !nav.contains(document.activeElement)) nav.dataset.hidden = 'true';
  };
  window.addEventListener('scroll', () => { if (!frame) frame = requestAnimationFrame(update); }, { passive: true });
  nav.addEventListener('focusin', () => { nav.dataset.hidden = 'false'; });
  const height = () => document.documentElement.style.setProperty('--navigation-height', `${nav.offsetHeight}px`);
  height();
  new ResizeObserver(height).observe(nav);

  /* Precision anchor navigation: keep navbar visible, cancel wheel inertia, refresh layout, reveal heading immediately */
  const prefersReduced = matchMedia('(prefers-reduced-motion: reduce)');
  document.addEventListener('click', (event) => {
    const link = event.target.closest('a[href^="#"]');
    if (!link) return;
    const hash = link.getAttribute('href');
    if (!hash || hash === '#') return;
    const id = hash.slice(1);
    const targetEl = document.getElementById(id);
    if (!targetEl) return;
    event.preventDefault();
    window.motionKit?.wheel?.cancel?.();
    window.motionKit?.remeasure?.();
    anchorLockUntil = performance.now() + 1200;
    nav.dataset.hidden = 'false';
    height();
    targetEl.querySelectorAll('[data-8b-motion]').forEach((el) => el.classList.add('is-in'));
    if (targetEl.hasAttribute('data-8b-motion')) targetEl.classList.add('is-in');
    const offset = nav.offsetHeight;
    const top = Math.max(0, Math.round(targetEl.getBoundingClientRect().top + window.scrollY - offset));
    window.scrollTo({ top, behavior: prefersReduced.matches ? 'instant' : 'smooth' });
    last = top;
    travel = 0;
    if (location.hash !== hash) history.pushState(null, '', hash);
  });
})();
</script>

<script data-8b-part="motion-kit">
(() => {
  const live = document.documentElement.hasAttribute('data-8b-live');
  const measures = new Set();
  let queued = false;
  const run = fn => { try { fn(); } catch (error) { console.error('[motion-kit] measure failed', error); } };
  const realign = () => document.getAnimations().forEach(animation => {
    if (animation.timeline && animation.timeline !== document.timeline && animation.playState === 'running') { animation.pause(); animation.play(); }
  });
  const remeasure = () => {
    if (queued) return;
    queued = true;
    requestAnimationFrame(() => { queued = false; measures.forEach(run); realign(); });
  };
  window.motionKit = {
    live,
    box(element) {
      if (!(element instanceof HTMLElement)) { const r = element.getBoundingClientRect(); return { x: r.left + scrollX, y: r.top + scrollY, w: r.width, h: r.height }; }
      let x = 0, y = 0, node = element;
      while (node) { x += node.offsetLeft; y += node.offsetTop; node = node.offsetParent; }
      return { x, y, w: element.offsetWidth, h: element.offsetHeight };
    },
    set(element, vars) { for (const [name, value] of Object.entries(vars)) element.style.setProperty(name, String(value)); },
    measure(fn) { if (!live) return; measures.add(fn); run(fn); },
    remeasure() { if (live) measures.forEach(run); },
    scene(id, fn) {
      if (!live) return;
      try { fn(); } catch (error) {
        console.error(`[motion-kit] scene ${id} failed; its section stays static`, error);
        document.querySelector(`style[data-8b-part="scene:${id}"]`)?.setAttribute('media', 'not all');
      }
    }
  };
  if (!live) { window.motionReady = Promise.resolve(); return; }
  const number = () => document.querySelectorAll('[data-8b-items]').forEach(group => {
    let items;
    try { items = [...group.querySelectorAll(group.getAttribute('data-8b-items'))]; } catch { return; }
    items.forEach((item, index) => { item.style.setProperty('--i', index); item.style.setProperty('--n', items.length); });
  });
  number();
  measures.add(number);
  requestAnimationFrame(realign);
  new ResizeObserver(remeasure).observe(document.body);
  document.fonts?.ready.then(remeasure);
  addEventListener('load', remeasure);
  window.motionReady = (document.fonts?.ready ?? Promise.resolve()).then(() => new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve))));
})();
(() => {
  const kit = window.motionKit;
  if (!kit.live || !matchMedia('(pointer: fine)').matches) return;
  let target = scrollY, current = scrollY, last = 0, running = false, paused = false;
  const inner = (node, dy) => {
    for (; node && node !== document.body && node !== document.documentElement; node = node.parentElement) {
      if (!/(auto|scroll)/.test(getComputedStyle(node).overflowY) || node.scrollHeight <= node.clientHeight) continue;
      if (dy > 0 ? node.scrollTop + node.clientHeight < node.scrollHeight - 1 : node.scrollTop > 0) return true;
    }
    return false;
  };
  const step = now => {
    current += (target - current) * (1 - Math.exp(-5.3 * Math.min(0.05, (now - last) / 1000)));
    last = now;
    if (Math.abs(target - current) < 0.5) current = target;
    scrollTo({ top: current, behavior: 'instant' });
    if (current !== target) requestAnimationFrame(step); else running = false;
  };
  addEventListener('wheel', event => {
    if (paused || event.ctrlKey || Math.abs(event.deltaX) > Math.abs(event.deltaY) || inner(event.target, event.deltaY)) return;
    event.preventDefault();
    if (!running) target = current = scrollY;
    const unit = event.deltaMode === 1 ? 40 : event.deltaMode === 2 ? innerHeight : 1;
    target = Math.max(0, Math.min(document.documentElement.scrollHeight - innerHeight, target + event.deltaY * unit * 0.95));
    if (!running) { running = true; last = performance.now(); requestAnimationFrame(step); }
  }, { passive: false });
  kit.wheel = {
    stop() { paused = true; },
    start() { paused = false; },
    cancel() { running = false; target = current = scrollY; }
  };
})();
(() => {
  const kit = window.motionKit;
  if (!kit.live) return;
  const at = element => {
    const own = /^(\d{1,3}(?:\.\d+)?)%$/.exec((element.getAttribute('data-8b-enter') || '').trim());
    return own && +own[1] <= 100 ? +own[1] / 100 : 0.88;
  };
  let pending = [...document.querySelectorAll('[data-8b-motion]')].map(element => ({ element, y: 0, at: at(element) }));
  let queued = false;
  const check = () => {
    queued = false;
    pending = pending.filter(item => {
      if (item.y > scrollY + innerHeight * item.at) return true;
      item.element.classList.add('is-in');
      return false;
    });
  };
  const queue = () => { if (!queued) { queued = true; requestAnimationFrame(check); } };
  kit.measure(() => { pending.forEach(item => { item.y = kit.box(item.element).y; }); queue(); });
  addEventListener('scroll', queue, { passive: true });
})();
(() => {
  const kit = window.motionKit;
  if (!kit.live) return;
  const sheet = new CSSStyleSheet();
  sheet.replaceSync('.line{display:block;overflow:clip;padding-block:.12em;margin-block:-.12em}.line:not(:last-child){margin-bottom:0}.line+.line{margin-top:-.24em}.line+.line>.line__in{text-indent:0}:where(h1,h2,h3,h4,h5,h6,p,div,blockquote,figcaption,dd,dt):where([data-8b-split="lines"]:has(>.line)){display:flow-root}.line__in{display:block}.kit-sr{position:absolute;width:1px;height:1px;overflow:hidden;clip-path:inset(50%);white-space:nowrap}');
  document.adoptedStyleSheets = [...document.adoptedStyleSheets, sheet];
  const sources = new WeakMap(), widths = new WeakMap();
  const graphemes = typeof Intl.Segmenter === 'function'
    ? text => [...new Intl.Segmenter(undefined, { granularity: 'grapheme' }).segment(text)].map(part => part.segment)
    : text => [...text];
  const span = (className, text) => { const element = document.createElement('span'); element.className = className; if (text != null) element.textContent = text; return element; };
  const split = element => {
    const mode = element.getAttribute('data-8b-split');
    if (sources.has(element)) element.innerHTML = sources.get(element); else sources.set(element, element.innerHTML);
    const walker = document.createTreeWalker(element, NodeFilter.SHOW_TEXT), texts = [];
    while (walker.nextNode()) texts.push(walker.currentNode);
    let index = 0;
    for (const node of texts) {
      const fragment = document.createDocumentFragment();
      for (const piece of node.data.split(/(\s+)/)) {
        if (!piece) continue;
        if (/^\s+$/.test(piece)) { fragment.append(piece); continue; }
        const word = span('w');
        if (mode === 'chars') {
          word.setAttribute('aria-hidden', 'true');
          for (const character of graphemes(piece)) { const c = span('c', character); c.style.setProperty('--i', index++); word.append(c); }
        } else {
          word.textContent = piece;
          if (mode === 'words') word.style.setProperty('--i', index++);
        }
        fragment.append(word);
      }
      node.replaceWith(fragment);
    }
    if (mode === 'chars') element.append(span('kit-sr', element.textContent.replace(/\s+/g, ' ').trim()));
    if (mode === 'lines') {
      const lines = [];
      let top = null;
      for (const child of [...element.childNodes]) {
        const probe = child.nodeType === 1 ? child : null;
        const at = probe ? probe.getBoundingClientRect().top : top;
        if (probe && (top === null || Math.abs(at - top) > 2)) { lines.push([]); top = at; }
        if (!lines.length) lines.push([]);
        lines.at(-1).push(child);
      }
      lines.forEach((nodes, i) => {
        const line = span('line'), inner = span('line__in');
        line.style.setProperty('--i', i);
        nodes[0].before(line);
        inner.append(...nodes);
        line.append(inner);
      });
      index = lines.length;
      widths.set(element, element.clientWidth);
    }
    element.style.setProperty('--n', index);
  };
  const splitAll = () => {
    document.querySelectorAll('[data-8b-split]').forEach((element) => {
      try { split(element); } catch (error) { console.error('[motion-kit] split failed', error); }
    });
  };
  (document.fonts?.ready ?? Promise.resolve()).then(splitAll);
  kit.measure(() => document.querySelectorAll('[data-8b-split="lines"]').forEach(element => {
    if (sources.has(element) && widths.get(element) !== element.clientWidth) {
      try { split(element); } catch (error) { console.error('[motion-kit] resplit failed', error); }
    }
  }));
})();
(() => {
  if (!window.motionKit.live) return;
  const sheet = new CSSStyleSheet();
  sheet.replaceSync('[data-8b-off],[data-8b-off]::before,[data-8b-off]::after{animation-play-state:paused!important}');
  document.adoptedStyleSheets = [...document.adoptedStyleSheets, sheet];
  const watch = new IntersectionObserver(entries => entries.forEach(entry => entry.target.toggleAttribute('data-8b-off', !entry.isIntersecting)));
  const watched = new WeakSet();
  const scan = () => document.getAnimations().forEach(animation => {
    const element = animation.effect?.target;
    if (!element || watched.has(element) || animation.effect.getTiming().iterations !== Infinity || animation.timeline !== document.timeline) return;
    watched.add(element);
    watch.observe(element);
  });
  scan();
  addEventListener('load', scan);
  document.addEventListener('animationstart', scan, true);
})();
(() => {
  const kit = window.motionKit;
  kit.track = () => {};
  if (!kit.live) return;
  const named = { top: 0, center: 0.5, bottom: 1 };
  const point = text => text.trim().split(/\s+/).map(word => named[word] ?? parseFloat(word) / 100);
  kit.track = (element, start, end, fn) => {
    const [s0, v0] = point(start), [s1, v1] = point(end);
    let queued = false;
    const run = () => {
      queued = false;
      const box = element.getBoundingClientRect(), vh = innerHeight;
      const d0 = box.top + box.height * s0 - vh * v0, d1 = box.top + box.height * s1 - vh * v1;
      fn(d1 === d0 ? (d0 <= 0 ? 1 : 0) : Math.min(1, Math.max(0, -d0 / (d1 - d0))));
    };
    addEventListener('scroll', () => { if (!queued) { queued = true; requestAnimationFrame(run); } }, { passive: true });
    kit.measure(run);
  };
})();
</script>
<script data-8b-part="scene-script:patients-track">
motionKit.scene('patients-track', () => {
  const section = document.getElementById('patients');
  const track = section.querySelector('.pt-track');
  const cards = [...track.querySelectorAll('.pt-card')];
  const desktopMQ = matchMedia('(min-width: 721px)');
  let distance = 0, top = 0, centres = [];
  const wave = () => {
    if (!desktopMQ.matches) {
      cards.forEach((card) => motionKit.set(card, { translate: '0px 0px', rotate: '0deg' }));
      return;
    }
    const shift = Math.min(distance, Math.max(0, scrollY - top));
    const width = innerWidth;
    cards.forEach((card, index) => {
      const raw = Math.min(1.4, Math.max(-1.4, (centres[index] - shift - width / 2) / width));
      const d = Math.sign(raw) * Math.max(0, Math.abs(raw) - 0.1);
      motionKit.set(card, { translate: `0px ${120 * d * d}px`, rotate: `${10 * d}deg` });
    });
  };
  motionKit.measure(() => {
    if (!desktopMQ.matches) {
      motionKit.set(section, { '--patients-distance': '0px' });
      wave();
      return;
    }
    distance = Math.max(0, track.scrollWidth - document.documentElement.clientWidth);
    motionKit.set(section, { '--patients-distance': `${distance}px` });
    top = motionKit.box(section).y;
    centres = cards.map(card => { const box = motionKit.box(card); return box.x + box.w / 2; });
    wave();
  });
  motionKit.track(section, 'top bottom', 'bottom top', wave);
});
</script>
<script data-8b-part="scene-script:contact-arch">
motionKit.scene('contact-arch', () => {
  const panel = document.querySelector('#contact .ct-panel');
  motionKit.measure(() => motionKit.set(panel, { '--contact-half': `${panel.offsetWidth / 2}px` }));
});
</script>
<script data-8b-part="section-script:pelesir-kit">
(() => {
  const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
  const kenyal = (el) => {
    if (!el || reduced || !el.animate) return;
    el.animate(
      { scale: ['1', '1.18 0.82', '0.9 1.12', '1.05 0.96', '1'] },
      { duration: 560, easing: 'ease-out' }
    );
  };
  const burst = (el) => {
    if (typeof window.__ccBurst === 'function') window.__ccBurst(el);
  };

  /* 1. .jejak bottom scroll tracker + clickable bouncing cat */
  const jejak = document.getElementById('jejak');
  const jejakFill = document.getElementById('jejak-fill');
  const jejakCat = document.getElementById('jejak-cat');
  if (jejak && jejakFill && jejakCat && !reduced) {
    jejak.classList.add('is-ready');
    let raf = 0;
    const drawJejak = () => {
      raf = 0;
      const max = Math.max(1, document.documentElement.scrollHeight - innerHeight);
      const p = Math.max(0, Math.min(1, scrollY / max));
      const travel = Math.max(0, innerWidth - 64);
      jejakFill.style.transform = `scaleX(${p.toFixed(4)})`;
      const bob = Math.sin(p * Math.PI * 18) * 3;
      const tilt = Math.sin(p * Math.PI * 18) * 6;
      jejakCat.style.transform = `translate3d(${(8 + p * travel).toFixed(1)}px, ${bob.toFixed(1)}px, 0) rotate(${tilt.toFixed(1)}deg)`;
    };
    const queue = () => {
      if (!raf) raf = requestAnimationFrame(drawJejak);
    };
    addEventListener('scroll', queue, { passive: true });
    addEventListener('resize', queue, { passive: true });
    drawJejak();
    jejakCat.addEventListener('click', () => {
      kenyal(jejakCat);
      burst(jejakCat);
    });
  }

  /* 2. #kuis interactive 3-step matcher (non-scroll-blocking) */
  const kuisForm = document.getElementById('kuis-form');
  if (kuisForm) {
    const resultEl = document.getElementById('kuis-result');
    const mascotEl = document.getElementById('kuis-mascot');
    const levelEl = document.getElementById('kuis-level');
    const levelSubEl = document.getElementById('kuis-level-sub');
    const titleEl = document.getElementById('kuis-title');
    const MASCOT_SVGS = {
      cat_pantau: '<svg viewBox="0 0 88 76" fill="none"><path d="M22 30L18 11L36 22Q44 19 52 22L70 11L66 30C74 38 74 52 66 61C60 67 52 69 44 69C36 69 28 67 22 61C14 52 14 38 22 30Z" fill="#fff" stroke="#232142" stroke-width="3" stroke-linejoin="round"/><path d="M24 27L22 17L33 24Z" fill="#f2b6df"/><path d="M64 27L66 17L55 24Z" fill="#f2b6df"/><ellipse cx="33" cy="41" rx="3.4" ry="4.4" fill="#232142"/><ellipse cx="55" cy="41" rx="3.4" ry="4.4" fill="#232142"/><ellipse cx="26" cy="49" rx="4.5" ry="2.6" fill="#f2b6df" opacity=".75"/><ellipse cx="62" cy="49" rx="4.5" ry="2.6" fill="#f2b6df" opacity=".75"/><path d="M41 46H47L44 49.5Z" fill="#ec7ea6"/><path d="M37 53Q40.5 57 44 53Q47.5 57 51 53" stroke="#232142" stroke-width="2.2" stroke-linecap="round"/><path d="M30 66Q44 73 58 66" stroke="#6e56cf" stroke-width="4" stroke-linecap="round"/><circle cx="44" cy="69" r="4.5" fill="#8fd4c1" stroke="#232142" stroke-width="1.8"/></svg>',
      cat_happy: '<svg viewBox="0 0 88 76" fill="none"><path d="M22 30L18 11L36 22Q44 19 52 22L70 11L66 30C74 38 74 52 66 61C60 67 52 69 44 69C36 69 28 67 22 61C14 52 14 38 22 30Z" fill="#fff" stroke="#232142" stroke-width="3" stroke-linejoin="round"/><path d="M24 27L22 17L33 24Z" fill="#f2b6df"/><path d="M64 27L66 17L55 24Z" fill="#f2b6df"/><path d="M29 42Q33 36 37 42M51 42Q55 36 59 42" stroke="#232142" stroke-width="2.8" stroke-linecap="round"/><ellipse cx="26" cy="49" rx="4.5" ry="2.6" fill="#f2b6df" opacity=".8"/><ellipse cx="62" cy="49" rx="4.5" ry="2.6" fill="#f2b6df" opacity=".8"/><path d="M38 51Q44 60 50 51Z" fill="#ec7ea6" stroke="#232142" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 18L14 23L19 25L14 27L12 32L10 27L5 25L10 23Z" fill="#8fd4c1" stroke="#232142" stroke-width="1.3"/><path d="M77 14L79 19L84 21L79 23L77 28L75 23L70 21L75 19Z" fill="#fcd34d" stroke="#232142" stroke-width="1.3"/></svg>',
      cat_segera: '<svg viewBox="0 0 88 76" fill="none"><g transform="rotate(-6 40 44)"><path d="M18 32L14 14L32 24Q40 21 48 24L64 14L60 32C68 40 68 54 60 62C54 68 46 70 39 70C32 70 24 68 18 62C10 54 10 40 18 32Z" fill="#fff" stroke="#232142" stroke-width="3" stroke-linejoin="round"/><path d="M20 29L18 19L29 26Z" fill="#f2b6df"/><path d="M58 29L60 19L49 26Z" fill="#f2b6df"/><ellipse cx="30" cy="43" rx="3.2" ry="4" fill="#232142"/><ellipse cx="50" cy="43" rx="3.2" ry="4" fill="#232142"/><circle cx="40" cy="54" r="3" fill="#f2b6df" stroke="#232142" stroke-width="1.8"/></g><circle cx="71" cy="21" r="11" fill="#6e56cf" stroke="#232142" stroke-width="2.2"/><path d="M68 18.2C68 16.4 69.3 15.2 71 15.2C72.7 15.2 74 16.3 74 17.9C74 19.3 73 20.1 71.7 20.7C71.1 21 71 21.6 71 22.5" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/><circle cx="71" cy="26.2" r="1.4" fill="#fff"/></svg>',
      cat_darurat: '<svg viewBox="0 0 88 76" fill="none"><path d="M18 32L14 14L32 24Q40 21 48 24L64 14L60 32C68 40 68 54 60 62C54 68 46 70 39 70C32 70 24 68 18 62C10 54 10 40 18 32Z" fill="#fff" stroke="#232142" stroke-width="3" stroke-linejoin="round"/><path d="M20 29L18 19L29 26Z" fill="#f2b6df"/><path d="M58 29L60 19L49 26Z" fill="#f2b6df"/><path d="M24 38L34 42M54 38L44 42" stroke="#232142" stroke-width="2.6" stroke-linecap="round"/><ellipse cx="29" cy="46" rx="3" ry="3.8" fill="#232142"/><ellipse cx="49" cy="46" rx="3" ry="3.8" fill="#232142"/><path d="M32 58Q39 53 46 58" stroke="#232142" stroke-width="2.5" stroke-linecap="round"/><circle cx="71" cy="21" r="11" fill="#be123c" stroke="#232142" stroke-width="2.2"/><path d="M71 14.5V22" stroke="#fff" stroke-width="2.8" stroke-linecap="round"/><circle cx="71" cy="26.3" r="1.6" fill="#fff"/></svg>',
      dog_pantau: '<svg viewBox="0 0 88 76" fill="none"><path d="M17 26C7 29 5 50 12 56C18 60 22 46 22 34Z" fill="#d8cffc" stroke="#232142" stroke-width="2.8" stroke-linejoin="round"/><path d="M61 26C71 29 73 50 66 56C60 60 56 46 56 34Z" fill="#6e56cf" stroke="#232142" stroke-width="2.8" stroke-linejoin="round"/><ellipse cx="39" cy="41" rx="22" ry="25" fill="#fffbeb" stroke="#232142" stroke-width="3"/><ellipse cx="30" cy="36" rx="7" ry="7" fill="#e9e5ff"/><path d="M26 40Q30 44 34 40M44 40Q48 44 52 40" stroke="#232142" stroke-width="2.6" stroke-linecap="round"/><ellipse cx="39" cy="48" rx="4.5" ry="3" fill="#232142"/><path d="M32 55Q39 60 46 55" stroke="#232142" stroke-width="2.2" stroke-linecap="round"/><circle cx="71" cy="21" r="11" fill="#8fd4c1" stroke="#232142" stroke-width="2.2"/><path d="M66.2 21.3L69.6 24.7L76 17.8" stroke="#134e4a" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></svg>',
      dog_happy: '<svg viewBox="0 0 88 76" fill="none"><path d="M21 25C10 28 8 49 15 55C21 59 25 45 25 33Z" fill="#d8cffc" stroke="#232142" stroke-width="2.8" stroke-linejoin="round"/><path d="M67 25C78 28 80 49 73 55C67 59 63 45 63 33Z" fill="#6e56cf" stroke="#232142" stroke-width="2.8" stroke-linejoin="round"/><ellipse cx="44" cy="40" rx="23" ry="25" fill="#fffbeb" stroke="#232142" stroke-width="3"/><ellipse cx="35" cy="35" rx="7.5" ry="7.5" fill="#e9e5ff"/><ellipse cx="35" cy="37" rx="3.2" ry="4" fill="#232142"/><ellipse cx="53" cy="37" rx="3.2" ry="4" fill="#232142"/><ellipse cx="44" cy="46" rx="4.5" ry="3" fill="#232142"/><path d="M37 52Q44 63 51 52Z" fill="#ec7ea6" stroke="#232142" stroke-width="1.8" stroke-linejoin="round"/><path d="M29 63Q44 72 59 63L44 73Z" fill="#8fd4c1" stroke="#232142" stroke-width="2" stroke-linejoin="round"/></svg>',
      dog_segera: '<svg viewBox="0 0 88 76" fill="none"><path d="M17 26C7 29 5 50 12 56C18 60 22 46 22 34Z" fill="#d8cffc" stroke="#232142" stroke-width="2.8" stroke-linejoin="round"/><path d="M61 26C71 29 73 50 66 56C60 60 56 46 56 34Z" fill="#6e56cf" stroke="#232142" stroke-width="2.8" stroke-linejoin="round"/><ellipse cx="39" cy="41" rx="22" ry="25" fill="#fffbeb" stroke="#232142" stroke-width="3"/><ellipse cx="30" cy="36" rx="7" ry="7" fill="#e9e5ff"/><ellipse cx="30" cy="38" rx="3.1" ry="4" fill="#232142"/><ellipse cx="48" cy="38" rx="3.1" ry="4" fill="#232142"/><ellipse cx="39" cy="47" rx="4.5" ry="3" fill="#232142"/><path d="M34 55H44" stroke="#232142" stroke-width="2.4" stroke-linecap="round"/><rect x="57" y="10" width="27" height="19" rx="9" fill="#6e56cf" stroke="#232142" stroke-width="2.2"/><circle cx="65" cy="19.5" r="2" fill="#fff"/><circle cx="70.5" cy="19.5" r="2" fill="#fff"/><circle cx="76" cy="19.5" r="2" fill="#fff"/></svg>',
      dog_darurat: '<svg viewBox="0 0 88 76" fill="none"><path d="M17 26C7 29 5 50 12 56C18 60 22 46 22 34Z" fill="#d8cffc" stroke="#232142" stroke-width="2.8" stroke-linejoin="round"/><path d="M61 26C71 29 73 50 66 56C60 60 56 46 56 34Z" fill="#6e56cf" stroke="#232142" stroke-width="2.8" stroke-linejoin="round"/><ellipse cx="39" cy="41" rx="22" ry="25" fill="#fffbeb" stroke="#232142" stroke-width="3"/><ellipse cx="30" cy="36" rx="7" ry="7" fill="#e9e5ff"/><path d="M25 33L34 36M53 33L44 36" stroke="#232142" stroke-width="2.6" stroke-linecap="round"/><ellipse cx="30" cy="41" rx="3" ry="3.8" fill="#232142"/><ellipse cx="48" cy="41" rx="3" ry="3.8" fill="#232142"/><ellipse cx="39" cy="48" rx="4.5" ry="3" fill="#232142"/><path d="M32 57Q39 52 46 57" stroke="#232142" stroke-width="2.4" stroke-linecap="round"/><circle cx="71" cy="21" r="11" fill="#be123c" stroke="#232142" stroke-width="2.2"/><path d="M71 14.5V22" stroke="#fff" stroke-width="2.8" stroke-linecap="round"/><circle cx="71" cy="26.3" r="1.6" fill="#fff"/></svg>',
    };
    const descEl = document.getElementById('kuis-desc');
    const ctaEl = document.getElementById('kuis-cta');
    const ctaLabel = ctaEl.querySelector('.m-btn__label');
    const resetBtn = document.getElementById('kuis-reset');
    const chatUrl = @json(route('chat.index'));
    const reserveUrl = @json(route('reservations.create'));
    const catalogUrl = @json(route('products.catalog'));

    let prefillMessage = '';
    const updateKuis = () => {
      const fd = new FormData(kuisForm);
      const pet = fd.get('pet') || 'Kucing';
      const kondisi = fd.get('kondisi') || 'keluhan';
      const lama = fd.get('lama') || 'hari-ini';
      const petLower = String(pet).toLowerCase();

      const spKey = petLower === 'anjing' ? 'dog' : 'cat';
      const mascotName = petLower === 'anjing' ? 'Boba' : 'Mochi';
      if (kondisi === 'darurat') {
        resultEl.dataset.level = 'darurat';
        levelEl.textContent = 'DARURAT — SEGERA KE KLINIK';
        if (mascotEl) mascotEl.innerHTML = MASCOT_SVGS[`${spKey}_darurat`];
        if (levelSubEl) levelSubEl.textContent = `${mascotName} siaga · butuh pemeriksaan langsung`;
        titleEl.textContent = `Jangan tunggu, bawa ${petLower}mu ke dokter hewan sekarang`;
        descEl.textContent = `Tanda sesak, kejang, perdarahan, atau dugaan keracunan perlu penanganan fisik langsung. Kamu juga bisa segera mencatat reservasi darurat.`;
        ctaEl.href = reserveUrl;
        ctaLabel.textContent = 'Buat Reservasi Klinik';
        prefillMessage = `${pet} saya mengalami tanda darurat (sesak/kejang/berdarah/keracunan). Apa langkah aman menuju dokter hewan?`;
      } else if (kondisi === 'rutin') {
        resultEl.dataset.level = 'rutin';
        levelEl.textContent = 'RUTIN & PERAWATAN';
        if (mascotEl) mascotEl.innerHTML = MASCOT_SVGS[`${spKey}_happy`];
        if (levelSubEl) levelSubEl.textContent = `${mascotName} ceria · cek berkala & kebutuhan harian`;
        titleEl.textContent = `Pilih jadwal pemeriksaan atau kebutuhan harian ${petLower}`;
        descEl.textContent = `Untuk cek kesehatan rutin, vaksin, grooming, atau perlengkapan harian, kamu bisa langsung melihat produk atau menjadwalkan kunjungan.`;
        ctaEl.href = catalogUrl;
        ctaLabel.textContent = 'Lihat Katalog';
        prefillMessage = `${pet} saya sehat dan ingin panduan perawatan rutin serta rekomendasi kebutuhan dasar.`;
      } else if (lama === 'lebih-3') {
        resultEl.dataset.level = 'segera';
        levelEl.textContent = 'SEGERA — PERIKSA 24 JAM';
        if (mascotEl) mascotEl.innerHTML = MASCOT_SVGS[`${spKey}_segera`];
        if (levelSubEl) levelSubEl.textContent = `${mascotName} menyarankan cek dokter ≤ 24 jam`;
        titleEl.textContent = `Keluhan ${petLower} sudah lebih dari 3 hari`;
        descEl.textContent = `Gejala yang menetap sebaiknya diperiksa dokter hewan dalam 24 jam. Mulai skrining AI sekarang supaya ringkasan keluhannya siap dibawa.`;
        ctaEl.href = chatUrl;
        ctaLabel.textContent = 'Mulai Skrining AI';
        prefillMessage = `${pet} saya mengalami keluhan muntah/diare/lesu/gatal/bersin yang sudah berlangsung lebih dari 3 hari.`;
      } else {
        resultEl.dataset.level = 'pantau';
        levelEl.textContent = 'PANTAU & SKRINING';
        if (mascotEl) mascotEl.innerHTML = MASCOT_SVGS[`${spKey}_pantau`];
        if (levelSubEl) levelSubEl.textContent = `Bersama ${mascotName} · pantau & skrining awal`;
        titleEl.textContent = `Mulai skrining AI dan pantau kondisi ${petLower}mu`;
        descEl.textContent = `Ceritakan gejala ${petLower}mu secara lengkap di ruang chat AI agar kamu tahu langkah aman di rumah serta tanda bahaya yang wajib diwaspadai.`;
        ctaEl.href = chatUrl;
        ctaLabel.textContent = 'Mulai Skrining AI';
        prefillMessage = `${pet} saya mengalami keluhan muntah/diare/lesu/gatal/bersin sejak ${lama === '1-3-hari' ? '1–3 hari lalu' : 'hari ini'}.`;
      }
      if (mascotEl) {
        mascotEl.setAttribute('aria-label', `Sapa maskot ${mascotName}`);
        mascotEl.title = `Klik maskot ${mascotName}!`;
      }
      kenyal(mascotEl || levelEl);
    };

    if (mascotEl) {
      mascotEl.addEventListener('click', () => {
        mascotEl.classList.remove('is-pop');
        void mascotEl.offsetWidth;
        mascotEl.classList.add('is-pop');
        burst(mascotEl);
      });
    }

    kuisForm.addEventListener('change', updateKuis);
    ctaEl.addEventListener('click', () => {
      if (ctaEl.getAttribute('href') === chatUrl && prefillMessage) {
        try { sessionStorage.setItem('catcare_first_message', prefillMessage); } catch {}
      }
    });
    resetBtn.addEventListener('click', () => {
      kuisForm.reset();
      updateKuis();
    });
    updateKuis();
  }

  /* 4. #biaya tabs & proportional bar interaction */
  const biayaSection = document.getElementById('biaya');
  if (biayaSection) {
    @php
      $biayaPayload = [
          'reservasi' => [
              'label' => 'Total default konsultasi klinik',
              'total' => 'Rp ' . number_format($consultationFee, 0, ',', '.'),
              'note' => 'Catatan: nominal DP & aturan batal adalah estimasi default sistem dan dikonfirmasi saat reservasi di klinik.',
              'a' => [
                  'name' => 'DP Reservasi (Online)',
                  'pct' => $dpPercent,
                  'sub' => 'Rp ' . number_format($dpAmount, 0, ',', '.'),
                  'detail' => 'DP dibayar terlebih dahulu untuk mengamankan jadwal dan menerbitkan QR Code kehadiran.',
              ],
              'b' => [
                  'name' => 'Sisa Pelunasan',
                  'pct' => $remainingPercent,
                  'sub' => 'Rp ' . number_format($remainingFee, 0, ',', '.'),
                  'detail' => 'Sisa biaya diselesaikan setelah DP diverifikasi atau saat kunjungan pemeriksaan di klinik.',
              ],
          ],
          'katalog' => [
              'label' => 'Total produk aktif berstok',
              'total' => $catalogStats['total_items'] . ' produk (' . $catalogStats['total_stock'] . ' unit)',
              'note' => 'Data ditarik langsung dari katalog aktif BCR Petcare untuk kategori Makanan dan Aksesoris.',
              'a' => [
                  'name' => 'Kategori Makanan',
                  'pct' => $makananPct,
                  'sub' => $catalogStats['makanan_count'] . ' jenis produk',
                  'detail' => 'Pakan kering dan basah untuk kebutuhan harian kucing maupun anjing yang saat ini tersedia stoknya.',
              ],
              'b' => [
                  'name' => 'Kategori Aksesoris',
                  'pct' => $aksesorisPct,
                  'sub' => $catalogStats['aksesoris_count'] . ' jenis produk',
                  'detail' => 'Perlengkapan grooming, kebersihan, kandang, dan aksesoris harian yang tersedia stoknya.',
              ],
          ],
      ];
    @endphp
    const BIAYA_DATA = {{ \Illuminate\Support\Js::from($biayaPayload) }};

    const segA = document.getElementById('bi-seg-a');
    const segB = document.getElementById('bi-seg-b');
    const detailText = document.getElementById('bi-detail-text');
    const detailAmount = document.getElementById('bi-detail-amount');
    const tabs = [...biayaSection.querySelectorAll('[data-bi-mode]')];
    let mode = 'reservasi';
    let focusSeg = 'a';

    const renderBiaya = () => {
      const d = BIAYA_DATA[mode];
      document.getElementById('bi-total-label').textContent = d.label;
      document.getElementById('bi-total-value').textContent = d.total;
      document.getElementById('bi-note').textContent = d.note;

      segA.style.setProperty('--bi-p', String(Math.max(18, d.a.pct)));
      document.getElementById('bi-seg-a-name').textContent = d.a.name;
      document.getElementById('bi-seg-a-pct').textContent = `${d.a.pct}%`;
      document.getElementById('bi-seg-a-sub').textContent = d.a.sub;

      segB.style.setProperty('--bi-p', String(Math.max(18, d.b.pct)));
      document.getElementById('bi-seg-b-name').textContent = d.b.name;
      document.getElementById('bi-seg-b-pct').textContent = `${d.b.pct}%`;
      document.getElementById('bi-seg-b-sub').textContent = d.b.sub;

      segA.setAttribute('aria-pressed', String(focusSeg === 'a'));
      segB.setAttribute('aria-pressed', String(focusSeg === 'b'));
      detailText.textContent = d[focusSeg].detail;
      detailAmount.textContent = d[focusSeg].sub;
    };

    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        mode = tab.dataset.biMode;
        focusSeg = 'a';
        tabs.forEach((t) => t.setAttribute('aria-selected', String(t === tab)));
        renderBiaya();
      });
    });
    segA.addEventListener('click', () => { focusSeg = 'a'; renderBiaya(); });
    segB.addEventListener('click', () => { focusSeg = 'b'; renderBiaya(); });
    const ticketsWrap = biayaSection.querySelector('.bi-tickets');
    const ticketBtns = [...biayaSection.querySelectorAll('[data-bi-ticket]')];
    const tdmBox = document.getElementById('bi-ticket-detail-mob');
    const tdmTitle = document.getElementById('bi-tdm-title');
    const tdmTag = document.getElementById('bi-tdm-tag');
    const tdmBody = document.getElementById('bi-tdm-body');
    const tdmMap = {
      '100': { title: 'H-2 atau lebih awal', tag: 'Contoh: 100% kembali', body: 'Pengajuan H-2 atau lebih awal: DP dikembalikan penuh atau bebas pindah slot praktik lain.' },
      '50':  { title: 'H-1 sebelum jadwal', tag: 'Contoh: 50% kembali', body: 'Pengajuan H-1 sebelum jadwal: pengembalian sebagian DP atau 1× reschedule sesuai ruang klinik.' },
      '0':   { title: 'Hari H / tidak hadir', tag: 'Contoh: 0% · DP hangus', body: 'Pembatalan mendadak di hari H atau tidak hadir memindai QR: potongan stub sehingga DP hangus.' },
    };
    ticketBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const opening = btn.getAttribute('aria-pressed') !== 'true';
        ticketBtns.forEach((b) => b.setAttribute('aria-pressed', String(opening && b === btn)));
        ticketsWrap?.classList.toggle('has-active', opening);
        if (tdmBox && tdmTitle && tdmTag && tdmBody) {
          const info = opening ? tdmMap[btn.getAttribute('data-bi-ticket') || ''] : null;
          if (info) {
            tdmTitle.textContent = info.title;
            tdmTag.textContent = info.tag;
            tdmBody.textContent = info.body;
            tdmBox.hidden = false;
          } else {
            tdmBox.hidden = true;
          }
        }
        kenyal(btn);
        if (opening) burst(btn.querySelector('.bi-ticket__canvas') || btn);
      });
    });
    renderBiaya();
  }

  /* 5. #bawa interactive clinic prep checklist */
  const bawaSection = document.getElementById('bawa');
  if (bawaSection) {
    const petTabs = [...bawaSection.querySelectorAll('[data-bw-pet]')];
    const checks = [...bawaSection.querySelectorAll('[data-bw-check]')];
    const progressEl = document.getElementById('bw-progress');
    const countEl = document.getElementById('bw-count');
    const copyBtn = document.getElementById('bw-copy');
    const statusEl = document.getElementById('bw-status');
    const label0 = document.getElementById('bw-label-0');
    const desc0 = document.getElementById('bw-desc-0');
    const label5 = document.getElementById('bw-label-5');
    const desc5 = document.getElementById('bw-desc-5');
    let currentPet = 'Kucing';

    const updateProgress = () => {
      const done = checks.filter((c) => c.checked).length;
      progressEl.value = done;
      countEl.textContent = `${done} / ${checks.length} siap`;
    };

    petTabs.forEach((btn) => {
      btn.addEventListener('click', () => {
        const isDog = btn.dataset.bwPet === 'anjing';
        currentPet = isDog ? 'Anjing' : 'Kucing';
        petTabs.forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
        label0.textContent = isDog ? 'Tali & harness anjing' : 'Pet carrier tertutup';
        desc0.textContent = isDog
          ? 'Agar anjing tetap tenang dan aman di ruang tunggu klinik.'
          : 'Agar kucing merasa aman dan tidak kabur saat menunggu giliran.';
        label5.textContent = isDog ? 'Kantong poop & tisu basah' : 'Alas kain / tisu basah';
        desc5.textContent = isDog
          ? 'Praktis bila anjing buang air sebelum masuk ruang pemeriksaan.'
          : 'Untuk berjaga-jaga bila kucing buang air selama perjalanan.';
        statusEl.textContent = '';
      });
    });

    checks.forEach((c) => c.addEventListener('change', () => {
      updateProgress();
      statusEl.textContent = '';
    }));

    copyBtn.addEventListener('click', async () => {
      const lines = checks.map((c) => {
        const title = c.parentElement.querySelector('strong')?.textContent?.trim() || '';
        return `${c.checked ? '[x]' : '[ ]'} ${title}`;
      });
      const text = `Daftar persiapan ke klinik (${currentPet}):\n${lines.join('\n')}`;
      try {
        await navigator.clipboard.writeText(text);
        statusEl.textContent = 'Daftar berhasil disalin.';
      } catch {
        statusEl.textContent = 'Gagal menyalin otomatis. Silakan centang manual.';
      }
      kenyal(copyBtn);
    });
    updateProgress();
  }

  /* 6. #faq "Tanya Mochi" mascot interactive Q&A */
  const tanyaBox = document.getElementById('tanya-mochi');
  if (tanyaBox) {
    const ANSWERS = [
      'Tidak. Skrining AI hanya panduan awal dan pengenal tanda bahaya, bukan diagnosis medis resmi dari dokter hewan.',
      'Setelah reservasi dibuat, bayar DP terlebih dahulu. Begitu DP terverifikasi, QR Code kehadiran langsung terbit untuk dipindai di klinik.',
      'Saat ini layanan BCR Petcare fokus khusus untuk kucing dan anjing dari segala ras dan usia.',
      'Ya! Setelah login, riwayat percakapan, profil hewan, dan rekam medis tersimpan aman di database atas namamu.',
      'Kamu bisa menelusuri produk makanan dan aksesoris berstok langsung di halaman Produk atau lewat katalog akunmu.',
    ];
    const mascot = document.getElementById('tanya-mascot');
    const speech = document.getElementById('tanya-speech');
    const pills = [...tanyaBox.querySelectorAll('[data-tanya]')];
    let timers = [];

    const say = (text) => {
      timers.forEach((t) => clearTimeout(t));
      timers = [];
      const words = text.split(' ');
      if (reduced) {
        speech.textContent = text;
        return;
      }
      speech.innerHTML = words
        .map((w) => `<span class="tanya-word is-dim">${w}</span>`)
        .join('');
      const spans = [...speech.querySelectorAll('.tanya-word')];
      spans.forEach((sp, i) => {
        timers.push(setTimeout(() => sp.classList.remove('is-dim'), i * 38));
      });
    };

    pills.forEach((pill) => {
      pill.addEventListener('click', () => {
        const idx = Number(pill.dataset.tanya || '0');
        pills.forEach((p) => p.setAttribute('aria-pressed', String(p === pill)));
        kenyal(mascot);
        burst(mascot);
        say(ANSWERS[idx] || ANSWERS[0]);
      });
    });
    mascot.addEventListener('click', () => {
      kenyal(mascot);
      burst(mascot);
    });
    say(ANSWERS[0]);
  }

  /* 6b. #faq exclusive accordion fallback (native name="faq-accordion" handles modern browsers) */
  if (!Object.hasOwn(HTMLDetailsElement.prototype, 'name')) {
    document.addEventListener('toggle', (event) => {
      const details = event.target;
      if (!(details instanceof HTMLDetailsElement) || !details.open || !details.hasAttribute('name')) return;
      const name = CSS.escape(details.getAttribute('name'));
      for (const other of document.querySelectorAll(`details[name="${name}"]`)) {
        if (other !== details) other.open = false;
      }
    }, { capture: true });
  }

  /* 7. #prices inline category filter chips */
  const prChips = [...document.querySelectorAll('[data-pr-filter]')];
  const prCards = [...document.querySelectorAll('[data-pr-cat]')];
  if (prChips.length && prCards.length) {
    prChips.forEach((chip) => {
      chip.addEventListener('click', () => {
        const wanted = chip.dataset.prFilter || '';
        prChips.forEach((c) => c.setAttribute('aria-pressed', String(c === chip)));
        prCards.forEach((card) => {
          card.hidden = wanted !== '' && card.dataset.prCat !== wanted;
        });
      });
    });
  }
  /* 8. Two-state Light / Warm-Charcoal Dark Theme Toggle with Circular View Transition (matching AdminWorkspace.tsx) */
  const metaScheme = document.querySelector('meta[name="color-scheme"]');
  const metaTheme = document.querySelector('meta[name="theme-color"]');
  const mqDark = matchMedia('(prefers-color-scheme: dark)');
  const mqReduce = matchMedia('(prefers-reduced-motion: reduce)');
  const getSystemScheme = () => (mqDark.matches ? 'dark' : 'light');
  const getRenderedScheme = () => {
    const val = metaScheme?.content;
    if (val === 'dark' || val === 'light') return val;
    return getSystemScheme();
  };
  const syncThemeMeta = () => {
    const rendered = getRenderedScheme();
    if (metaTheme) metaTheme.content = rendered === 'dark' ? '#131215' : '#f5f5ff';
  };
  const applyThemeTarget = (target) => {
    const system = getSystemScheme();
    try {
      if (target === system) {
        localStorage.removeItem('color-scheme');
        if (metaScheme) metaScheme.content = 'light dark';
      } else {
        localStorage.setItem('color-scheme', target);
        if (metaScheme) metaScheme.content = target;
      }
    } catch (e) {
      if (metaScheme) metaScheme.content = target;
    }
    syncThemeMeta();
  };
  document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = getRenderedScheme() === 'dark' ? 'light' : 'dark';
      if (!document.startViewTransition || mqReduce.matches) {
        applyThemeTarget(target);
        return;
      }
      const r = btn.getBoundingClientRect();
      const x = r.left + r.width / 2;
      const y = r.top + r.height / 2;
      const end = Math.hypot(Math.max(x, window.innerWidth - x), Math.max(y, window.innerHeight - y));
      document
        .startViewTransition(() => applyThemeTarget(target))
        .ready.then(() => {
          document.documentElement.animate(
            { clipPath: [`circle(0px at ${x}px ${y}px)`, `circle(${end}px at ${x}px ${y}px)`] },
            { duration: 550, easing: 'cubic-bezier(.65,0,.35,1)', pseudoElement: '::view-transition-new(root)' }
          );
        })
        .catch(() => {});
    });
  });
  mqDark.addEventListener('change', syncThemeMeta);
  addEventListener('storage', (e) => {
    if (e.key === 'color-scheme' && metaScheme) {
      metaScheme.content = (e.newValue === 'dark' || e.newValue === 'light') ? e.newValue : 'light dark';
      syncThemeMeta();
    }
  });
})();
</script>
</body>
</html>
