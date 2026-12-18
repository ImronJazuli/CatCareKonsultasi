<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="theme-color" content="#f5f5ff">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title ?? 'Admin — Cat Care Konsultasi' }}</title>
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%236e56cf'/%3E%3Cpath d='M18 46V31a14 14 0 0 1 28 0v15H18Z' fill='%23f5f5ff'/%3E%3Ccircle cx='32' cy='29' r='4.5' fill='%236e56cf'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preload" href="https://fonts.gstatic.com/s/googlesans/v76/4UasrENHsxJlGDuGo1OIlJfC6l_24rlCK1Yo_Iqcsih3SAyH6cAwhX9RPjIUvQ.woff2" as="font" type="font/woff2" crossorigin>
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

@vite(['resources/css/app.css', 'resources/js/app.js'])
@stack('head')

<style data-8b-part="admin-theme">
:root {
  --color-1: #f5f5ff;
  --color-2: #232142;
  --color-3: #e9e5ff;
  --color-4: #55527a;
  --color-5: #6e56cf;
  --color-6: #9ec2ff;
  --color-7: #d8cffc;
  --color-8: #4c35b0;
  --color-9: #8fd4c1;
  --color-10: #f2b6df;
  --color-11: #8f89b8;
  --on-accent: #ffffff;
  --font-1: "Google Sans", "Google Sans Fallback", Arial, sans-serif;
  --radius-1: 28px;
  --radius-2: 999px;
  --radius-3: 14px;
}

@font-face {
  font-family: "Google Sans Fallback";
  src: local("Arial"), local("ArialMT"), local("Helvetica");
  font-weight: 100 700;
  size-adjust: 102.5%;
  ascent-override: 94.6%;
  descent-override: 28.3%;
  line-gap-override: 0%;
}

html {
  background: var(--color-1);
  accent-color: var(--color-5);
  scrollbar-color: color-mix(in srgb, var(--color-5) 50%, transparent) transparent;
}

body.cc-admin-body {
  margin: 0;
  background: var(--color-1);
  color: var(--color-2);
  font-family: var(--font-1);
  caret-color: var(--color-5);
  overflow-x: clip;
  -webkit-font-smoothing: antialiased;
}

.cc-admin-body ::selection {
  background: color-mix(in srgb, var(--color-5) 22%, transparent);
  color: var(--color-2);
}

.cc-admin-body :focus-visible {
  outline: 3px solid var(--color-5);
  outline-offset: 2px;
}

.cc-admin-body input:user-invalid,
.cc-admin-body select:user-invalid,
.cc-admin-body textarea:user-invalid {
  border-color: #be123c;
}

/* Signature 8B Cat Care geometric shapes */
.m-shape { display: inline-block; flex: none; width: var(--m-shape-size, 22px); aspect-ratio: 4 / 5; background: var(--color-5); border-radius: 50% 50% 0 0 / 40% 40% 0 0; }
.m-shape-2 { display: inline-block; flex: none; width: var(--m-shape-size, 22px); aspect-ratio: 1; background: var(--color-5); border-radius: 50%; }
.m-shape-3 { display: inline-block; flex: none; width: var(--m-shape-size, 22px); aspect-ratio: 1; background: var(--color-5); }
.m-shape-4 { display: inline-block; flex: none; width: var(--m-shape-size, 22px); aspect-ratio: 1; background: var(--color-5); border-radius: 0 100% 0 0; }
.m-shape-5 { display: inline-block; flex: none; width: var(--m-shape-size, 22px); aspect-ratio: 1; background: var(--color-5); clip-path: polygon(50% 0, 100% 50%, 50% 100%, 0 50%); }
.m-shape-6 { display: inline-block; flex: none; width: var(--m-shape-size, 22px); aspect-ratio: 1; background: var(--color-5); clip-path: polygon(34% 0, 66% 0, 66% 34%, 100% 34%, 100% 66%, 66% 66%, 66% 100%, 34% 100%, 34% 66%, 0 66%, 0 34%, 34% 34%); }

/* Signature 8B Cat Care buttons */
.m-btn {
  position: relative;
  isolation: isolate;
  overflow: hidden;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  min-height: 44px;
  padding: 0 20px;
  border: 0;
  border-radius: 22px 22px 9px 9px;
  background: var(--color-5);
  color: var(--on-accent);
  font-family: var(--font-1);
  font-size: 14px;
  font-weight: 600;
  line-height: 1;
  text-decoration: none;
  cursor: pointer;
  white-space: nowrap;
}
.m-btn::before {
  content: "";
  position: absolute;
  inset: -2px;
  z-index: -1;
  background: var(--color-2);
  border-radius: 50% 50% 0 0 / 70% 70% 0 0;
  transform: translateY(102%);
}
.m-btn__label { position: relative; }
@media (prefers-reduced-motion: no-preference) {
  .m-btn::before { transition: transform .42s cubic-bezier(.3, .7, .2, 1), border-radius .42s cubic-bezier(.3, .7, .2, 1); }
  .m-btn__label { transition: color .25s ease; }
}
.m-btn:disabled { opacity: 0.55; cursor: not-allowed; }

.m-btn-2 {
  position: relative;
  isolation: isolate;
  overflow: hidden;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  min-height: 44px;
  padding: 0 18px;
  border: 1.5px solid color-mix(in srgb, var(--color-2) 16%, transparent);
  border-radius: 9px 9px 22px 22px;
  background: var(--color-3);
  color: var(--color-2);
  font-family: var(--font-1);
  font-size: 14px;
  font-weight: 600;
  line-height: 1;
  text-decoration: none;
  cursor: pointer;
  white-space: nowrap;
}
.m-btn-2::before {
  content: "";
  position: absolute;
  inset: -2px;
  z-index: -1;
  background: var(--color-2);
  border-radius: 50% 50% 0 0 / 70% 70% 0 0;
  transform: translateY(102%);
}
@media (prefers-reduced-motion: no-preference) {
  .m-btn-2::before { transition: transform .42s cubic-bezier(.3, .7, .2, 1), border-radius .42s cubic-bezier(.3, .7, .2, 1); }
}

.m-btn-3 {
  position: relative;
  isolation: isolate;
  overflow: hidden;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  min-height: 44px;
  padding: 0 22px;
  border: 0;
  border-radius: 22px 22px 9px 9px;
  background: var(--color-2);
  color: var(--on-accent);
  font-family: var(--font-1);
  font-size: 14px;
  font-weight: 600;
  line-height: 1;
  text-decoration: none;
  cursor: pointer;
  white-space: nowrap;
}
.m-btn-3::before {
  content: "";
  position: absolute;
  inset: -2px;
  z-index: -1;
  background: var(--color-5);
  border-radius: 50% 50% 0 0 / 70% 70% 0 0;
  transform: translateY(102%);
}
@media (prefers-reduced-motion: no-preference) {
  .m-btn-3::before { transition: transform .42s cubic-bezier(.3, .7, .2, 1), border-radius .42s cubic-bezier(.3, .7, .2, 1); }
}

@media (hover: hover) {
  .m-btn:hover:not(:disabled)::before,
  .m-btn-2:hover:not(:disabled)::before,
  .m-btn-3:hover:not(:disabled)::before { transform: translateY(0); border-radius: 0; }
  .m-btn:hover:not(:disabled) .m-btn__label,
  .m-btn-2:hover:not(:disabled) .m-btn__label,
  .m-btn-3:hover:not(:disabled) .m-btn__label { color: var(--on-accent); }
}

.m-link {
  color: inherit;
  text-decoration: none;
  background-image: linear-gradient(var(--color-7), var(--color-7)), linear-gradient(currentColor, currentColor);
  background-repeat: no-repeat;
  background-position: 0 100%, 0 100%;
  background-size: 100% 0, 100% 1px;
  padding-bottom: 1px;
  transition: background-size .3s cubic-bezier(.3, .7, .2, 1);
}
.m-link-2 {
  color: inherit;
  font-family: var(--font-1);
  font-size: 14px;
  font-weight: 500;
  line-height: 1.25;
  text-decoration: none;
  background-image: linear-gradient(var(--color-7), var(--color-7));
  background-repeat: no-repeat;
  background-position: 0 100%;
  background-size: 100% 0;
  transition: background-size .3s cubic-bezier(.3, .7, .2, 1);
}
@media (hover: hover) {
  .m-link:hover { background-size: 100% 42%, 100% 1px; }
  .m-link-2:hover { background-size: 100% 42%; }
}

/* Admin Architectural Surfaces */
.cc-surface {
  background: #ffffff;
  color: var(--color-2);
  border: 1.5px solid color-mix(in srgb, var(--color-2) 12%, transparent);
  border-radius: var(--radius-1);
  box-shadow: 0 14px 34px -22px rgba(35, 33, 66, 0.24);
}

.cc-surface-lilac {
  background: var(--color-3);
  color: var(--color-2);
  border: 1.5px solid color-mix(in srgb, var(--color-5) 18%, transparent);
  border-radius: var(--radius-1);
}

.cc-surface-purple {
  background: var(--color-5);
  color: var(--on-accent);
  border-radius: var(--radius-1) var(--radius-1) var(--radius-1) var(--radius-3);
  box-shadow: 0 18px 38px -20px color-mix(in srgb, var(--color-5) 55%, transparent);
}
.cc-surface-purple :focus-visible { outline-color: #ffffff; }

.cc-surface-dark {
  background: var(--color-2);
  color: var(--color-1);
  border-radius: var(--radius-1) var(--radius-3) var(--radius-1) var(--radius-1);
  box-shadow: 0 18px 38px -20px rgba(35, 33, 66, 0.45);
}
.cc-surface-dark :focus-visible { outline-color: #ffffff; }

.cc-page-head {
  background: #ffffff;
  border: 1.5px solid color-mix(in srgb, var(--color-2) 12%, transparent);
  border-radius: var(--radius-1) var(--radius-1) var(--radius-1) var(--radius-3);
  box-shadow: 0 12px 30px -22px rgba(35, 33, 66, 0.2);
}

/* Admin Top Navigation */
#admin-nav {
  position: sticky;
  top: 0;
  z-index: 40;
  padding: 12px clamp(16px, 3vw, 36px);
  background: color-mix(in srgb, var(--color-1) 86%, transparent);
  -webkit-backdrop-filter: blur(12px);
  backdrop-filter: blur(12px);
  border-bottom: 1px solid color-mix(in srgb, var(--color-2) 8%, transparent);
}
#admin-nav .nav__bar {
  max-width: 1280px;
  margin-inline: auto;
  display: flex;
  align-items: center;
  gap: 12px;
}
#admin-nav .nav__logo {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  margin-right: auto;
  padding: 7px 14px 7px 8px;
  border-radius: var(--radius-2);
  background: rgba(255, 255, 255, 0.94);
  backdrop-filter: blur(10px);
  border: 1.5px solid color-mix(in srgb, var(--color-2) 12%, transparent);
  text-decoration: none;
  box-shadow: 0 6px 18px rgba(35, 33, 66, 0.08);
}
#admin-nav .nav__mark { width: 30px; height: 30px; flex: none; display: grid; place-items: center; }
#admin-nav .nav__mark svg { width: 100%; height: 100%; display: block; }
#admin-nav .nav__word { display: grid; font-size: 17px; font-weight: 700; line-height: .98; letter-spacing: -0.03em; color: var(--color-2); }
#admin-nav .nav__word span { font-size: 11px; font-weight: 500; line-height: 1.2; letter-spacing: .01em; color: var(--color-4); }

#admin-nav .nav__menu {
  display: flex;
  align-items: center;
  gap: 3px;
  padding: 5px;
  border-radius: var(--radius-2);
  background: rgba(233, 229, 255, 0.94);
  backdrop-filter: blur(10px);
  border: 1.5px solid color-mix(in srgb, var(--color-5) 16%, transparent);
  box-shadow: 0 6px 18px rgba(35, 33, 66, 0.06);
}
#admin-nav .nav__menu .m-link-2 {
  padding: 9px 14px;
  border-radius: var(--radius-2);
  background-position: 50% calc(100% - 7px);
  background-size: calc(100% - 26px) 0;
  white-space: nowrap;
}
#admin-nav .nav__menu .m-link-2[aria-current="page"] {
  background: var(--color-5);
  color: #ffffff;
  font-weight: 600;
}
#admin-nav .nav__menu .m-link-2[aria-current="page"]:hover { background-size: 0 0; }
@media (hover: hover) {
  #admin-nav .nav__menu .m-link-2:not([aria-current="page"]):hover { background-size: calc(100% - 26px) 34%; }
}

#admin-nav .nav__right { display: flex; align-items: center; gap: 8px; }
#admin-nav .nav__role {
  display: inline-flex;
  align-items: center;
  min-height: 32px;
  padding: 0 12px;
  border-radius: var(--radius-2);
  background: var(--color-2);
  color: var(--color-1);
  font-size: 12px;
  font-weight: 600;
  white-space: nowrap;
}
#admin-nav .nav__toggle {
  display: none;
  align-items: center;
  gap: 10px;
  min-height: 44px;
  padding: 0 16px;
  border: 1.5px solid color-mix(in srgb, var(--color-5) 20%, transparent);
  border-radius: var(--radius-2);
  background: var(--color-3);
  color: var(--color-2);
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
}
#admin-nav .nav__bars { display: grid; gap: 5px; width: 17px; }
#admin-nav .nav__bars i { height: 2px; background: currentColor; border-radius: 2px; }
@media (max-width: 1024px) {
  #admin-nav .nav__menu,
  #admin-nav .nav__right { display: none; }
  #admin-nav .nav__toggle { display: inline-flex; }
}

/* Native <dialog> scroll-snap mobile drawer */
.nav-drawer {
  --drawer-width: min(21em, 84dvw, 100dvw - 24px);
  --drawer-backdrop: 0;
  inset: 0;
  width: auto;
  height: auto;
  max-width: none;
  max-height: none;
  margin: 0;
  padding: 0;
  background: transparent;
  border: 0;
  overflow: visible;
}
.nav-drawer::backdrop { background: rgba(20, 17, 46, 0.72); opacity: var(--drawer-backdrop); }
.nav-drawer__scroller {
  position: relative;
  display: grid;
  grid-template-columns: var(--drawer-width) 100%;
  overflow-x: scroll;
  overscroll-behavior: none;
  scrollbar-width: none;
  scroll-snap-type: x mandatory;
}
.nav-drawer__scroller::-webkit-scrollbar { display: none; }
@media (prefers-reduced-motion: no-preference) {
  .nav-drawer__scroller { scroll-behavior: smooth; }
}
.nav-drawer__scroller::after {
  content: '';
  scroll-snap-align: end;
  scroll-initial-target: nearest;
}
.nav-drawer__sheet {
  display: grid;
  grid-template-rows: auto 1fr auto;
  gap: 20px;
  height: 100svh;
  padding: 22px 20px 28px;
  background: var(--color-5);
  color: #ffffff;
  overflow-y: auto;
  scroll-snap-align: start;
  scrollbar-width: none;
}
.nav-drawer__sheet :focus-visible { outline-color: #ffffff; }
.nav-drawer__top { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
.nav-drawer__close {
  min-height: 42px;
  padding: 0 16px;
  border: 1.5px solid rgba(255, 255, 255, 0.45);
  border-radius: var(--radius-2);
  background: rgba(255, 255, 255, 0.14);
  color: #ffffff;
  font-size: 13.5px;
  font-weight: 600;
  cursor: pointer;
}
.nav-drawer__links { display: grid; align-content: start; gap: 4px; }
.nav-drawer__links a {
  padding: 11px 6px;
  font-size: 22px;
  font-weight: 500;
  letter-spacing: -0.02em;
  text-decoration: none;
  border-bottom: 1px solid rgba(255, 255, 255, 0.18);
}
.nav-drawer__links a[aria-current="page"] { font-weight: 700; text-decoration: underline; text-underline-offset: 4px; }
.nav-drawer__footer { display: grid; gap: 10px; padding-top: 12px; border-top: 1px solid rgba(255, 255, 255, 0.22); }
.nav-drawer__footer .m-btn-3::before { background: var(--color-2); }
@supports (animation-timeline: scroll()) {
  @property --drawer-backdrop { syntax: '<number>'; inherits: true; initial-value: 0; }
  .nav-drawer { timeline-scope: --drawer-fade; animation: admin-drawer-backdrop linear both; animation-timeline: --drawer-fade; }
  .nav-drawer__scroller { scroll-timeline: --drawer-fade x; }
  @keyframes admin-drawer-backdrop { 0% { --drawer-backdrop: 1; } 100% { --drawer-backdrop: 0; } }
}

/* Responsive Admin Ledger Table (@container) */
.cc-table-wrap {
  overflow: auto;
  max-inline-size: 100%;
  container-type: inline-size;
  border-radius: 20px;
  border: 1.5px solid color-mix(in srgb, var(--color-2) 14%, transparent);
  background: #ffffff;
}
.cc-table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
}
.cc-table thead {
  position: sticky;
  inset-block-start: 0;
  z-index: 1;
}
.cc-table th {
  background: var(--color-3);
  color: var(--color-2);
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.04em;
  padding: 13px 16px;
  text-align: left;
  border-bottom: 1.5px solid color-mix(in srgb, var(--color-2) 16%, transparent);
}
.cc-table td {
  padding: 14px 16px;
  border-bottom: 1px solid color-mix(in srgb, var(--color-2) 10%, transparent);
  vertical-align: middle;
}
.cc-table tbody tr:last-child td { border-bottom: 0; }
.cc-table tbody tr:hover td { background: color-mix(in srgb, var(--color-3) 34%, transparent); }

@container (width < 560px) {
  .cc-table.responsive-stack,
  .cc-table.responsive-stack thead,
  .cc-table.responsive-stack tbody,
  .cc-table.responsive-stack tr,
  .cc-table.responsive-stack th,
  .cc-table.responsive-stack td {
    display: block;
  }
  .cc-table.responsive-stack thead { display: none; }
  .cc-table.responsive-stack tbody tr {
    margin: 10px;
    border: 1.5px solid color-mix(in srgb, var(--color-2) 14%, transparent);
    border-radius: 18px;
    background: #ffffff;
    overflow: hidden;
  }
  .cc-table.responsive-stack td {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    padding: 10px 14px;
    border-bottom: 1px solid color-mix(in srgb, var(--color-2) 10%, transparent);
    text-align: right;
  }
  .cc-table.responsive-stack td > * { min-width: 0; }
  .cc-table.responsive-stack td:last-child { border-bottom: 0; }
  .cc-table.responsive-stack td::before {
    content: attr(data-label);
    font-weight: 600;
    font-size: 12px;
    color: var(--color-4);
    text-align: left;
    flex-shrink: 0;
    padding-top: 2px;
  }
}

@container (width >= 400px) {
  .cc-table.responsive-stack--compact { display: table; }
  .cc-table.responsive-stack--compact thead { display: table-header-group; }
  .cc-table.responsive-stack--compact tbody { display: table-row-group; }
  .cc-table.responsive-stack--compact tr { display: table-row; margin: 0; border: 0; border-radius: 0; background: transparent; }
  .cc-table.responsive-stack--compact th,
  .cc-table.responsive-stack--compact td { display: table-cell; text-align: left; padding: 12px 14px; }
  .cc-table.responsive-stack--compact td::before { content: none; }
  .cc-table.responsive-stack--compact tbody tr:last-child td { border-bottom: 0; }
}

/* Native Modal Dialog */
dialog.cc-dialog {
  border: 0;
  padding: 0;
  background: transparent;
  width: min(92vw, 420px);
  margin: auto;
  border-radius: var(--radius-1);
}
dialog.cc-dialog:modal { overscroll-behavior: contain; }
dialog.cc-dialog::backdrop {
  background: rgba(20, 17, 46, 0.52);
  -webkit-backdrop-filter: blur(4px);
  backdrop-filter: blur(4px);
  overflow: hidden;
  overscroll-behavior: contain;
}

/* Form controls */
.cc-input {
  width: 100%;
  min-height: 44px;
  padding: 9px 14px;
  border: 1.5px solid color-mix(in srgb, var(--color-2) 20%, transparent);
  border-radius: var(--radius-3);
  background: #ffffff;
  color: var(--color-2);
  font-size: 14px;
}
.cc-input:focus {
  outline: none;
  border-color: var(--color-5);
  box-shadow: 0 0 0 3px color-mix(in srgb, var(--color-5) 18%, transparent);
}
textarea.cc-input { min-height: 96px; padding-block: 11px; }

/* Print Receipt Rules */
@media print {
  body.cc-admin-body { background: #ffffff !important; color: #000000 !important; }
  #admin-nav, .no-print { display: none !important; }
  .print-receipt {
    box-shadow: none !important;
    border: 1px dashed #333333 !important;
    background: #ffffff !important;
    margin: 0 auto !important;
    max-width: 82mm !important;
    width: 100% !important;
    padding: 10px !important;
    color: #000000 !important;
    border-radius: 0 !important;
  }
}
</style>
</head>
<body class="cc-admin-body antialiased">
<div class="min-h-screen flex flex-col">
  @include('layouts.admin-navigation')

  @isset($header)
    <header class="no-print max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-6">
      <div class="cc-page-head px-5 sm:px-7 py-5 flex flex-wrap items-center justify-between gap-4">
        {{ $header }}
      </div>
    </header>
  @endisset

  <main class="flex-1">
    @if (session('success') || session('error') || session('status'))
      <div class="no-print max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-5">
        @if (session('success'))
          <div role="status" class="rounded-2xl px-4 py-3.5 text-sm font-semibold bg-[#dcfce7] text-[#14532d] border border-[#86efac] flex items-center gap-2.5">
            <span class="m-shape-2" style="--m-shape-size: 12px; background: #15803d;" aria-hidden="true"></span>
            <span>{{ session('success') }}</span>
          </div>
        @endif
        @if (session('error'))
          <div role="alert" class="rounded-2xl px-4 py-3.5 text-sm font-semibold bg-[#fff1f2] text-[#9f1239] border border-[#fda4af] flex items-center gap-2.5">
            <span class="m-shape-5" style="--m-shape-size: 12px; background: #e11d48;" aria-hidden="true"></span>
            <span>{{ session('error') }}</span>
          </div>
        @endif
        @if (session('status'))
          <div role="status" class="rounded-2xl px-4 py-3.5 text-sm font-semibold bg-[#e9e5ff] text-[#4c35b0] border border-[#c7bdf8] flex items-center gap-2.5">
            <span class="m-shape-6" style="--m-shape-size: 12px; background: #6e56cf;" aria-hidden="true"></span>
            <span>{{ session('status') }}</span>
          </div>
        @endif
      </div>
    @endif

    {{ $slot }}
  </main>
</div>

@stack('scripts')
</body>
</html>
