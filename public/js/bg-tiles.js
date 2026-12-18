/**
 * bg-tiles.js — WebGL Glass Tiles Shader untuk Cat Care Konsultasi
 */
(function () {
  'use strict';

  const ANIMATE_ON_TOUCH = false;
  const VERT = 'attribute vec2 a; void main(){ gl_Position = vec4(a, 0.0, 1.0); }';

  const FRAG = `precision highp float;
uniform vec2 uRes; uniform float uTime; uniform float uCols; uniform vec2 uMouse; uniform float uLamp;
uniform vec3 uGlow; uniform vec3 uDeep; uniform vec3 uGround;
uniform float uRim;

float light(vec2 p){
  float t = uTime;
  float v = 0.0;
  for (int i = 0; i < 3; i++){
    float fi = float(i);
    float y = 0.5 + 0.32 * sin(p.x * (0.9 + fi * 0.35) + t * (0.21 + fi * 0.07) + fi * 2.1) + 0.12 * sin(p.x * 2.7 - t * 0.3 + fi);
    v += exp(-pow((p.y - y) / 0.02, 2.0)) * (1.0 - fi * 0.18);
  }
  for (int i = 0; i < 3; i++){
    float fi = float(i);
    vec2 c = vec2(0.5 * uRes.x / uRes.y + 0.6 * sin(t * 0.13 + fi * 2.4), 0.5 + 0.35 * cos(t * 0.11 + fi * 1.7));
    v += exp(-dot(p - c, p - c) / 0.05) * 0.35;
  }
  vec2 m = uMouse / uRes.y;
  v += exp(-dot(p - m, p - m) / 0.012) * 1.2 * uLamp;
  return v;
}

void main(){
  vec2 p = gl_FragCoord.xy / uRes.y;
  float aspect = uRes.x / uRes.y;
  float size = aspect / uCols;
  vec2 id = floor(p / size);
  vec2 q = (fract(p / size) - 0.5) * 2.0;
  vec2 aq = abs(q);
  float sq = pow(pow(aq.x, 9.0) + pow(aq.y, 9.0), 1.0 / 9.0);
  float d = sq - 0.955;
  if (d > 0.0) { gl_FragColor = vec4(uGround * 0.86, 1.0); return; }
  float edge = clamp(1.0 + d / 0.55, 0.0, 1.0);
  vec2 g = normalize(sign(q) * pow(aq + 1e-4, vec2(8.0)));
  float bend = pow(edge, 2.2);
  vec2 centre = (id + 0.5) * size;
  vec2 look = centre + q * size * 0.5 * (1.0 - 0.55 * bend) - g * bend * size * 0.9;
  float L = light(look);
  float face = light(centre + q * size * 0.32) * 0.25;
  float rim = L * pow(edge, 1.5) * uRim;
  float fres = pow(edge, 8.0) * 0.06;
  vec3 col = uGround + uDeep * (face * 0.30 + 0.02) + uGlow * (rim * 0.40 + face * 0.20) + vec3(1.0) * pow(max(rim - 1.2, 0.0), 2.0) * 0.25 + fres;
  col *= 0.88 + 0.12 * (0.5 + 0.5 * q.y);
  gl_FragColor = vec4(col, 1.0);
}`;

  function parseHex(hex) {
    if (!hex) return [0, 0, 0];
    const clean = hex.replace(/^#/, '');
    const val = parseInt(clean, 16);
    return [((val >> 16) & 255) / 255, ((val >> 8) & 255) / 255, (val & 255) / 255];
  }

  const DEFAULTS = {
    ground: 'b9adee',
    deep: '6e56cf',
    glow: 'f5f5ff',
    cols: 8,
    speed: 0.9,
    rim: 3.0,
    veil: 0.30,
  };

  function initGlassTiles() {
    const host = document.getElementById('gtBg');
    if (!host) return;
    const canvas = host.querySelector('.gt-bg__canvas');
    if (!canvas) return;

    host.style.setProperty('--gt-veil', DEFAULTS.veil.toString());

    let gl = null;
    try {
      gl = canvas.getContext('webgl', { antialias: false, alpha: false });
    } catch (_) {
      gl = null;
    }

    if (!gl) {
      host.dataset.fallback = '';
      return;
    }

    function compileShader(type, src) {
      const sh = gl.createShader(type);
      gl.shaderSource(sh, src);
      gl.compileShader(sh);
      if (!gl.getShaderParameter(sh, gl.COMPILE_STATUS)) {
        host.dataset.fallback = '';
        return null;
      }
      return sh;
    }

    const vShader = compileShader(gl.VERTEX_SHADER, VERT);
    const fShader = compileShader(gl.FRAGMENT_SHADER, FRAG);
    if (!vShader || !fShader) return;

    const pr = gl.createProgram();
    gl.attachShader(pr, vShader);
    gl.attachShader(pr, fShader);
    gl.linkProgram(pr);
    if (!gl.getProgramParameter(pr, gl.LINK_STATUS)) {
      host.dataset.fallback = '';
      return;
    }

    gl.useProgram(pr);
    const buf = gl.createBuffer();
    gl.bindBuffer(gl.ARRAY_BUFFER, buf);
    gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW);
    gl.enableVertexAttribArray(0);
    gl.vertexAttribPointer(0, 2, gl.FLOAT, false, 0, 0);

    const U = (name) => gl.getUniformLocation(pr, name);
    const u = {
      res: U('uRes'),
      time: U('uTime'),
      cols: U('uCols'),
      mouse: U('uMouse'),
      lamp: U('uLamp'),
      rim: U('uRim'),
    };

    gl.uniform3f(U('uGlow'), ...parseHex(DEFAULTS.glow));
    gl.uniform3f(U('uDeep'), ...parseHex(DEFAULTS.deep));
    gl.uniform3f(U('uGround'), ...parseHex(DEFAULTS.ground));
    gl.uniform1f(u.rim, DEFAULTS.rim);

    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const coarse = !window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    let raf = 0;
    let visible = true;
    let last = 0;
    let t = 12.0;
    const m = { x: 0, y: 0, tx: 0, ty: 0, l: 0, tl: 0 };
    let lastW = 0;
    let lastH = 0;

    const resize = () => {
      const clientW = host.clientWidth || window.innerWidth;
      const clientH = host.clientHeight || window.innerHeight;
      if (lastW === clientW && Math.abs(clientH - lastH) < 120) return;
      lastW = clientW;
      lastH = clientH;

      const scale = Math.min(window.devicePixelRatio || 1, 2) * (coarse ? 0.6 : 0.85);
      canvas.width = Math.max(1, Math.round(clientW * scale));
      canvas.height = Math.max(1, Math.round(clientH * scale));
      gl.viewport(0, 0, canvas.width, canvas.height);
      gl.uniform2f(u.res, canvas.width, canvas.height);
      gl.uniform1f(u.cols, clientW < 640 ? 4 : DEFAULTS.cols);
    };

    const drawFrame = () => {
      gl.uniform1f(u.time, t);
      gl.uniform2f(u.mouse, m.x, m.y);
      gl.uniform1f(u.lamp, m.l);
      gl.drawArrays(gl.TRIANGLES, 0, 3);
    };

    const tick = (now) => {
      raf = 0;
      if (!visible || document.hidden) return;
      const dt = last ? Math.min(0.1, (now - last) / 1000) : 0.016;
      last = now;
      t += dt * DEFAULTS.speed;
      m.x += (m.tx - m.x) * 0.12;
      m.y += (m.ty - m.y) * 0.12;
      m.l += (m.tl - m.l) * 0.06;
      drawFrame();
      raf = requestAnimationFrame(tick);
    };

    const start = () => {
      if (reduced || (coarse && !ANIMATE_ON_TOUCH)) {
        drawFrame();
        return;
      }
      if (!raf) {
        last = 0;
        raf = requestAnimationFrame(tick);
      }
    };

    if (!coarse) {
      window.addEventListener('pointermove', (e) => {
        m.tx = (e.clientX / window.innerWidth) * canvas.width;
        m.ty = (1.0 - (e.clientY / window.innerHeight)) * canvas.height;
        if (!m.l) {
          m.x = m.tx;
          m.y = m.ty;
        }
        m.tl = 1.0;
      }, { passive: true });
      document.addEventListener('mouseleave', () => { m.tl = 0; });
      window.addEventListener('blur', () => { m.tl = 0; });
    }

    let resizeTimer = null;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => {
        resize();
        drawFrame();
      }, 150);
    }, { passive: true });

    document.addEventListener('visibilitychange', () => {
      if (document.hidden && raf) {
        cancelAnimationFrame(raf);
        raf = 0;
      } else if (!document.hidden) {
        start();
      }
    });

    resize();
    drawFrame();
    start();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initGlassTiles);
  } else {
    initGlassTiles();
  }
})();
