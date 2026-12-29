/* Damietta IP Portal - walk-through (public home page)
 * A corridor of halls joined by doors. Scroll / swipe / arrow keys walk you from one hall to the next:
 * submit, Executive Office, Ethics Committee, IP Committee, blockchain record, certificate.
 * Needs: three (importmap in the Blade file) and gsap (global, loaded before this file).
 */
import * as THREE from 'three';
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';
import { RoundedBoxGeometry } from 'three/addons/geometries/RoundedBoxGeometry.js';

const root = document.documentElement;
const world = document.getElementById('ip-world');
const canvas = document.getElementById('ip-canvas');
const curtain = null, openBtn = null;
const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
const weak = (navigator.deviceMemory && navigator.deviceMemory <= 2) ||
             (navigator.hardwareConcurrency && navigator.hardwareConcurrency <= 2);

splitWords();

function bail() {
  root.classList.add('ip-no3d');
  root.classList.remove('ip-locked', 'ip-world-on');
  window.__ipReady = true;
  window.dispatchEvent(new Event('ip-classic'));
}

function splitWords() {
  document.querySelectorAll('[data-split]').forEach((el) => {
    const text = el.textContent.trim();
    el.setAttribute('aria-label', text);
    el.textContent = '';
    text.split(/\s+/).forEach((word, i, all) => {
      const w = document.createElement('span');
      w.className = 'w';
      w.setAttribute('aria-hidden', 'true');
      const inner = document.createElement('span');
      inner.style.setProperty('--w', i);
      inner.textContent = word;
      w.appendChild(inner);
      el.appendChild(w);
      if (i < all.length - 1) el.appendChild(document.createTextNode(' '));
    });
  });
}
const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
const ss = (a, b, x) => { const t = clamp((x - a) / (b - a), 0, 1); return t * t * (3 - 2 * t); };

/* ---------- canvas textures ---------- */
let seed = 7;
const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;
const hex = (n) => { let s = ''; for (let i = 0; i < n; i++) s += '0123456789abcdef'[Math.floor(rnd() * 16)]; return s; };
function tex(w, h, draw) {
  const c = document.createElement('canvas'); c.width = w; c.height = h;
  draw(c.getContext('2d'), w, h);
  const t = new THREE.CanvasTexture(c); t.colorSpace = THREE.SRGBColorSpace; t.anisotropy = 4; return t;
}
const hashTex = () => tex(1024, 640, (g, w, h) => {
  g.font = '22px monospace'; g.fillStyle = 'rgba(120,240,222,.9)';
  for (let r = 0; r < 22; r++) g.fillText(hex(52), 12, 30 + r * 27);
});
const labelTex = () => tex(512, 96, (g, w, h) => {
  g.fillStyle = 'rgba(5,10,20,.7)'; g.fillRect(0, 0, w, h);
  g.strokeStyle = '#2de2c9'; g.lineWidth = 3; g.strokeRect(2, 2, w - 4, h - 4);
  g.font = '34px monospace'; g.fillStyle = '#9ff3e6'; g.fillText('0x' + hex(8) + '...' + hex(4), 24, 62);
});
const sheetTex = () => tex(256, 340, (g, w, h) => {
  g.fillStyle = '#eaf2ff'; g.fillRect(0, 0, w, h);
  g.fillStyle = '#16a394'; g.fillRect(24, 28, 120, 14);
  g.fillStyle = '#b9c6e2';
  for (let i = 0; i < 12; i++) g.fillRect(24, 70 + i * 20, i % 4 === 3 ? 120 : 208, 7);
  g.fillStyle = '#0a1630'; g.fillRect(24, 300, 60, 10);
});
const checkTex = () => tex(256, 256, (g, w, h) => {
  g.strokeStyle = '#2de2c9'; g.lineWidth = 14; g.beginPath(); g.arc(128, 128, 104, 0, Math.PI * 2); g.stroke();
  g.lineWidth = 22; g.lineCap = 'round'; g.lineJoin = 'round'; g.beginPath(); g.moveTo(76, 134); g.lineTo(114, 172); g.lineTo(184, 88); g.stroke();
});
const certTex = () => tex(1360, 960, (g, w, h) => {
  g.fillStyle = '#f4f8ff'; g.fillRect(0, 0, w, h);
  g.strokeStyle = '#16a394'; g.lineWidth = 14; g.strokeRect(30, 30, w - 60, h - 60);
  g.strokeStyle = '#e8c872'; g.lineWidth = 3; g.strokeRect(56, 56, w - 112, h - 112);
  g.textAlign = 'center'; g.fillStyle = '#0a1630'; g.font = '700 62px Georgia, serif'; g.fillText('CERTIFICATE OF REGISTRATION', w / 2, 230);
  g.fillStyle = '#16a394'; g.font = '34px Georgia, serif'; g.fillText('Intellectual Property Record', w / 2, 295);
  g.textAlign = 'left';
  [['Research title', 430], ['Author', 530], ['Date of registration', 630]].forEach(([l, y]) => {
    g.fillStyle = '#6b7a99'; g.font = '26px Georgia, serif'; g.fillText(l, 200, y - 14);
    g.strokeStyle = '#c3cde3'; g.lineWidth = 2; g.beginPath(); g.moveTo(200, y); g.lineTo(1160, y); g.stroke();
  });
  g.fillStyle = '#0a1630'; g.font = '22px monospace';
  g.fillText('SHA-256  ' + hex(32), 200, 740); g.fillText('         ' + hex(32), 200, 772);
  g.fillStyle = '#e8c872'; g.beginPath(); g.arc(1100, 790, 90, 0, Math.PI * 2); g.fill();
  g.strokeStyle = '#0a1630'; g.lineWidth = 6; g.beginPath(); g.arc(1100, 790, 72, 0, Math.PI * 2); g.stroke();
  g.lineWidth = 12; g.lineCap = 'round'; g.beginPath(); g.moveTo(1066, 792); g.lineTo(1092, 818); g.lineTo(1138, 762); g.stroke();
  g.textAlign = 'center'; g.fillStyle = '#9aa7c4'; g.font = '20px sans-serif'; g.fillText('Sample certificate', w / 2, 890);
});

/* ---------- the walk-through ---------- */
const GAP = 18;            // length of each hall
const stns = [...document.querySelectorAll('.ip-stn')];
const N = stns.length;

function start() {
  const mobile = innerWidth < 768;
  const renderer = new THREE.WebGLRenderer({ canvas, antialias: !weak, powerPreference: 'high-performance' });
  renderer.setPixelRatio(Math.min(devicePixelRatio, mobile ? 1.5 : 2));
  renderer.toneMapping = THREE.ACESFilmicToneMapping;
  renderer.toneMappingExposure = 1.05;

  const scene = new THREE.Scene();
  scene.background = new THREE.Color(0x050a14);
  scene.fog = new THREE.FogExp2(0x050a14, .03);
  scene.environment = new THREE.PMREMGenerator(renderer).fromScene(new RoomEnvironment(), .04).texture;
  const camera = new THREE.PerspectiveCamera(40, 1, .1, 120);

  // fixed pool of lights (changing the light count would recompile shaders)
  scene.add(new THREE.HemisphereLight(0x9fc8ff, 0x0a1326, .6));
  const key = new THREE.SpotLight(0xbfe6ff, 190, 30, .6, 1, 2);
  const rimA = new THREE.PointLight(0x2de2c9, 45, 22, 2);
  const rimB = new THREE.PointLight(0x7aa8ff, 30, 22, 2);
  scene.add(key, key.target, rimA, rimB);

  /* materials */
  const wallMat = new THREE.MeshStandardMaterial({ color: 0x0b1630, roughness: .7, metalness: .2, envMapIntensity: .3 });
  const ceilMat = new THREE.MeshStandardMaterial({ color: 0x04070f, roughness: .9 });
  const floorMat = new THREE.MeshStandardMaterial({ color: 0x060c1a, roughness: .28, metalness: .55, envMapIntensity: .4 });
  const leafMat = new THREE.MeshStandardMaterial({ color: 0x0c1a36, roughness: .3, metalness: .5, envMapIntensity: .6 });
  const blockMat = new THREE.MeshPhysicalMaterial({ color: 0x10224a, metalness: .7, roughness: .22, clearcoat: 1, envMapIntensity: .9 });
  const panelMat = new THREE.MeshStandardMaterial({ color: 0x0f1d3a, roughness: .35, metalness: .6, envMapIntensity: .6 });
  const glassMat = new THREE.MeshPhysicalMaterial({ color: 0x1a4a7a, metalness: .1, roughness: .05, transparent: true, opacity: .28, envMapIntensity: 1.2, side: THREE.DoubleSide, depthWrite: false });
  const teal = new THREE.MeshBasicMaterial({ color: 0x2de2c9, toneMapped: false });
  const gold = new THREE.MeshStandardMaterial({ color: 0xe8c872, roughness: .25, metalness: 1 });
  const lineMat = new THREE.LineBasicMaterial({ color: 0x2de2c9 });
  const strip = new THREE.BoxGeometry(.06, 5.6, .06);
  const bar = new THREE.BoxGeometry(.12, .06, GAP - 1);
  const V = (x, y, z) => new THREE.Vector3(x, y, z);

  /* building blocks */
  function block(s = 1) {
    const g = new THREE.Group();
    g.add(new THREE.Mesh(new RoundedBoxGeometry(s, s, s, 4, s * .08), blockMat));
    g.add(new THREE.LineSegments(new THREE.EdgesGeometry(new THREE.BoxGeometry(s * 1.003, s * 1.003, s * 1.003)), lineMat));
    const core = new THREE.Mesh(new THREE.BoxGeometry(s * .3, s * .3, s * .3), new THREE.MeshBasicMaterial({ color: 0x2de2c9, toneMapped: false }));
    g.add(core);
    return { g, core };
  }
  function link(a, b) {
    const d = b.clone().sub(a), len = d.length();
    const m = new THREE.Mesh(new THREE.CylinderGeometry(.03, .03, len, 8), teal);
    m.position.copy(a).add(b).multiplyScalar(.5);
    m.quaternion.setFromUnitVectors(V(0, 1, 0), d.normalize());
    return m;
  }
  const pulse = (cores, i, t, period) => {
    const on = Math.floor(t / period) % cores.length;
    cores.forEach((c, n) => { const s = n === on ? 1.7 : 1; c.scale.setScalar(s); c.material.color.set(n === on ? 0xffffff : 0x2de2c9); });
  };

  /* centrepieces: each returns { group, tick } and is placed in the middle of its hall */
  const CENTER = {
    chain() {
      const g = new THREE.Group(); g.position.set(0, 2.2, -1.5);
      const pts = [], cores = [], blocks = [];
      for (let i = 0; i < 7; i++) {
        const t = i / 6; pts.push(V((t - .5) * 7, Math.sin(t * Math.PI * 2) * .9, Math.cos(t * Math.PI * 1.5) * 1.2 - .4));
      }
      pts.forEach((p, i) => { const b = block(i === 3 ? 1.5 : .8); b.g.position.copy(p); g.add(b.g); cores.push(b.core); blocks.push(b.g); if (i) g.add(link(pts[i - 1], p)); });
      return { g, tick: (t) => { g.rotation.y = Math.sin(t * .0002) * .15; blocks.forEach((b, i) => { b.rotation.y += .004; b.position.y = pts[i].y + Math.sin(t * .001 + i) * .08; }); pulse(cores, 0, t, 350); } };
    },
    docs() {
      const g = new THREE.Group(); g.position.set(0, 2.1, -1.5);
      const sheets = [];
      const map = sheetTex();
      for (let i = 0; i < 5; i++) {
        const m = new THREE.Mesh(new THREE.PlaneGeometry(1.5, 2), new THREE.MeshBasicMaterial({ map, side: THREE.DoubleSide, toneMapped: false }));
        m.position.set((i - 2) * .55, 0, -Math.abs(i - 2) * .2); m.rotation.y = (i - 2) * -.28; g.add(m); sheets.push(m);
      }
      const ring = new THREE.Mesh(new THREE.TorusGeometry(2, .02, 12, 120), teal); ring.rotation.x = Math.PI / 2.4; g.add(ring);
      const hp = new THREE.Mesh(new THREE.PlaneGeometry(5.5, 3.4), new THREE.MeshBasicMaterial({ map: hashTex(), transparent: true, opacity: .28, blending: THREE.AdditiveBlending, depthWrite: false, toneMapped: false }));
      hp.position.set(0, .2, -2.2); g.add(hp);
      return { g, tick: (t) => { sheets.forEach((s, i) => { s.position.y = Math.sin(t * .001 + i * .8) * .1; }); ring.rotation.z = t * .0004; } };
    },
    gate() {
      const g = new THREE.Group(); g.position.set(0, 0, -1.5);
      [-1, 1].forEach((s) => { const p = new THREE.Mesh(new THREE.BoxGeometry(.35, 3.7, .35), blockMat); p.position.set(s * 1.5, 1.85, 0); g.add(p); const e = new THREE.Mesh(new THREE.BoxGeometry(.04, 3.5, .04), teal); e.position.set(s * 1.32, 1.85, .19); g.add(e); });
      const lt = new THREE.Mesh(new THREE.BoxGeometry(3.35, .35, .35), blockMat); lt.position.y = 3.7; g.add(lt);
      const gl = new THREE.Mesh(new THREE.PlaneGeometry(2.65, 3.4), glassMat); gl.position.y = 1.85; g.add(gl);
      const beam = new THREE.Mesh(new THREE.PlaneGeometry(2.65, .07), teal); g.add(beam);
      const sheet = new THREE.Mesh(new THREE.PlaneGeometry(.9, 1.2), new THREE.MeshBasicMaterial({ map: sheetTex(), side: THREE.DoubleSide, toneMapped: false })); sheet.position.set(0, 1.8, 0); g.add(sheet);
      const fr = new THREE.Mesh(new THREE.TorusGeometry(2.3, .02, 8, 100), teal); fr.rotation.x = Math.PI / 2; fr.position.y = .03; g.add(fr);
      return { g, tick: (t) => { beam.position.y = .25 + ((t * .0005) % 1) * 3.3; sheet.position.y = 1.8 + Math.sin(t * .001) * .15; sheet.rotation.y = Math.sin(t * .0006) * .4; } };
    },
    scales() {
      const g = new THREE.Group(); g.position.set(0, 0, -1.5);
      const base = new THREE.Mesh(new THREE.CylinderGeometry(.8, 1, .2, 40), panelMat); base.position.y = .1; g.add(base);
      const post = new THREE.Mesh(new THREE.CylinderGeometry(.08, .1, 3.1, 16), blockMat); post.position.y = 1.7; g.add(post);
      const pivot = new THREE.Group(); pivot.position.y = 3.2; g.add(pivot);
      pivot.add(new THREE.Mesh(new THREE.BoxGeometry(3.2, .1, .1), blockMat));
      const hangs = [-1, 1].map((s) => {
        const h = new THREE.Group(); h.position.x = s * 1.5; pivot.add(h);
        const l = new THREE.Mesh(new THREE.CylinderGeometry(.012, .012, 1.1, 6), teal); l.position.y = -.55; h.add(l);
        const pan = new THREE.Mesh(new THREE.CylinderGeometry(.55, .55, .06, 40), panelMat); pan.position.y = -1.1; h.add(pan);
        const rg = new THREE.Mesh(new THREE.TorusGeometry(.55, .012, 6, 60), teal); rg.rotation.x = Math.PI / 2; rg.position.y = -1.07; h.add(rg);
        return h;
      });
      const doc = block(.4); doc.g.position.set(0, -.85, 0); hangs[0].add(doc.g);
      const orb = new THREE.Mesh(new THREE.SphereGeometry(.22, 24, 16), teal); orb.position.set(0, -.88, 0); hangs[1].add(orb);
      return { g, tick: (t) => { const a = Math.sin(t * .0008) * .12; pivot.rotation.z = a; hangs.forEach((h) => { h.rotation.z = -a; }); doc.g.rotation.y = t * .001; } };
    },
    round() {
      const g = new THREE.Group(); g.position.set(0, 0, -1.5);
      const table = new THREE.Mesh(new THREE.CylinderGeometry(1.7, 1.7, .14, 56), panelMat); table.position.y = .9; g.add(table);
      const stem = new THREE.Mesh(new THREE.CylinderGeometry(.35, .5, .9, 24), blockMat); stem.position.y = .45; g.add(stem);
      const edge = new THREE.Mesh(new THREE.TorusGeometry(1.7, .018, 8, 100), teal); edge.rotation.x = Math.PI / 2; edge.position.y = .98; g.add(edge);
      const heads = [];
      for (let i = 0; i < 7; i++) {
        const a = i / 7 * Math.PI * 2, x = Math.cos(a) * 2.5, z = Math.sin(a) * 2.5;
        const seat = new THREE.Mesh(new THREE.CylinderGeometry(.3, .3, .45, 24), blockMat); seat.position.set(x, .22, z); g.add(seat);
        const head = new THREE.Mesh(new THREE.SphereGeometry(.24, 24, 16), new THREE.MeshBasicMaterial({ color: 0x1b2d52, toneMapped: false })); head.position.set(x, .95, z); g.add(head); heads.push(head);
      }
      const chk = new THREE.Mesh(new THREE.PlaneGeometry(1.3, 1.3), new THREE.MeshBasicMaterial({ map: checkTex(), transparent: true, toneMapped: false, depthWrite: false })); chk.position.y = 2.3; g.add(chk);
      return { g, tick: (t) => { const n = Math.floor((t * .0008) % 10); heads.forEach((h, i) => h.material.color.set(i < n ? 0x2de2c9 : 0x1b2d52)); chk.material.opacity = n >= 8 ? 1 : 0; chk.scale.setScalar(n >= 8 ? 1 + Math.sin(t * .006) * .04 : .001); g.rotation.y = t * .0001; } };
    },
    ledger() {
      const g = new THREE.Group(); g.position.set(0, 1.3, 0);
      const cores = [], blocks = [], ps = [];
      for (let i = 0; i < 6; i++) ps.push(V((i % 2 ? .5 : -.5) * .6, 0, 3 - i * 2.3));
      ps.forEach((p, i) => {
        const b = block(.95); b.g.position.copy(p); g.add(b.g); cores.push(b.core); blocks.push(b.g);
        if (i) g.add(link(ps[i - 1], p));
        const lb = new THREE.Mesh(new THREE.PlaneGeometry(1.6, .3), new THREE.MeshBasicMaterial({ map: labelTex(), toneMapped: false })); lb.position.set(p.x, -.85, p.z); g.add(lb);
      });
      return { g, tick: (t) => { blocks.forEach((b, i) => { b.position.y = Math.sin(t * .001 + i) * .1; b.rotation.y = Math.sin(t * .0005 + i) * .3; }); pulse(cores, 0, t, 500); } };
    },
    cert() {
      const g = new THREE.Group(); g.position.set(0, 2.3, -1.8);
      const back = new THREE.Mesh(new THREE.PlaneGeometry(3.8, 2.75), gold); back.position.z = -.02; g.add(back);
      g.add(new THREE.Mesh(new THREE.PlaneGeometry(3.6, 2.55), new THREE.MeshBasicMaterial({ map: certTex(), toneMapped: false })));
      const ring = new THREE.Mesh(new THREE.TorusGeometry(2.7, .015, 8, 120), teal); ring.rotation.x = Math.PI / 2.2; g.add(ring);
      return { g, tick: (t) => { g.rotation.y = Math.sin(t * .0004) * .18; g.position.y = 2.3 + Math.sin(t * .0008) * .06; ring.rotation.z = t * .0004; } };
    },
    network() {
      const g = new THREE.Group(); g.position.set(0, 2.3, -1.5);
      const c = block(1); g.add(c.g);
      const cores = [c.core], nodes = [];
      for (let i = 0; i < 5; i++) {
        const a = i / 5 * Math.PI * 2, p = V(Math.cos(a) * 2.1, Math.sin(a) * 1.4, Math.sin(a * 2) * .4);
        const b = block(.6); b.g.position.copy(p); g.add(b.g); cores.push(b.core); nodes.push(p);
        g.add(link(V(0, 0, 0), p));
      }
      nodes.forEach((p, i) => g.add(link(p, nodes[(i + 1) % 5])));
      return { g, tick: (t) => { g.rotation.y = Math.sin(t * .0003) * .4; pulse(cores, 0, t, 450); } };
    }
  };

  /* one hall per overlay */
  const halls = stns.map((el, i) => {
    const d = el.dataset, last = i === N - 1;
    const g = new THREE.Group(); g.position.z = -GAP * i; scene.add(g);
    const hall = { g, tick: null, doorL: null, doorR: null, look: d.look === 'left' ? -1.5 : 0 };

    g.add(new THREE.Mesh(new THREE.PlaneGeometry(14, GAP).rotateX(-Math.PI / 2), floorMat));
    const ceil = new THREE.Mesh(new THREE.PlaneGeometry(14, GAP).rotateX(Math.PI / 2), ceilMat); ceil.position.y = 5.6; g.add(ceil);
    [-1, 1].forEach((s) => {
      const w = new THREE.Mesh(new THREE.PlaneGeometry(GAP, 5.6), wallMat);
      w.rotation.y = -s * Math.PI / 2; w.position.set(s * 7, 2.8, 0); g.add(w);
      [-6, 0, 6].forEach((zz) => { const b = new THREE.Mesh(strip, teal); b.position.set(s * 6.95, 2.8, zz); g.add(b); });
      const l = new THREE.Mesh(bar, new THREE.MeshBasicMaterial({ color: 0x9fe8ff, toneMapped: false })); l.position.set(s * 6.9, 4.9, 0); g.add(l);
    });
    if (i === 0) { const bw = new THREE.Mesh(new THREE.PlaneGeometry(14, 5.6), wallMat); bw.position.set(0, 2.8, 9); bw.rotation.y = Math.PI; g.add(bw); }

    [-1, 1].forEach((s) => { const m = new THREE.Mesh(new THREE.BoxGeometry(3.15, 5.6, .4), wallMat); m.position.set(s * 5.425, 2.8, -9); g.add(m); });
    const top = new THREE.Mesh(new THREE.BoxGeometry(7.7, .8, .4), wallMat); top.position.set(0, 5.2, -9); g.add(top);
    [-1, 1].forEach((s) => { const p = new THREE.Mesh(new THREE.BoxGeometry(.14, 4.8, .45), teal); p.position.set(s * 3.8, 2.4, -8.85); g.add(p); });
    const lintel = new THREE.Mesh(new THREE.BoxGeometry(7.8, .14, .45), teal); lintel.position.set(0, 4.8, -8.85); g.add(lintel);
    if (!last) {
      [-1, 1].forEach((s) => {
        const pivot = new THREE.Group(); pivot.position.set(s * 3.75, 0, -8.9);
        const leaf = new THREE.Mesh(new THREE.BoxGeometry(3.75, 4.8, .14), leafMat); leaf.position.set(-s * 1.875, 2.4, 0);
        const edge = new THREE.Mesh(new THREE.BoxGeometry(.04, 4.4, .18), teal); edge.position.set(-s * 3.6, 2.4, 0);
        const handle = new THREE.Mesh(new THREE.SphereGeometry(.07, 16, 12), teal); handle.position.set(-s * 3.35, 2.4, .12);
        pivot.add(leaf, edge, handle); g.add(pivot);
        if (s < 0) hall.doorL = pivot; else hall.doorR = pivot;
      });
    } else {
      const light = new THREE.Mesh(new THREE.PlaneGeometry(7.4, 4.8), new THREE.MeshBasicMaterial({ color: 0xbff7ee, toneMapped: false })); light.position.set(0, 2.4, -9.3); g.add(light);
    }

    const build = CENTER[d.type];
    if (build) { const c = build(); g.add(c.g); hall.tick = c.tick; }
    return hall;
  });

  /* teal dust along the whole corridor */
  const DN = mobile ? 250 : 600, dust = new Float32Array(DN * 3);
  for (let i = 0; i < DN; i++) { dust[i * 3] = -6 + Math.random() * 12; dust[i * 3 + 1] = Math.random() * 5; dust[i * 3 + 2] = 8 - Math.random() * GAP * N; }
  const dg = new THREE.BufferGeometry(); dg.setAttribute('position', new THREE.BufferAttribute(dust, 3));
  const dustPts = new THREE.Points(dg, new THREE.PointsMaterial({ color: 0x7ff0e0, size: .04, transparent: true, opacity: .55, depthWrite: false, blending: THREE.AdditiveBlending }));
  scene.add(dustPts);

  /* ---------- state ---------- */
  const state = { p: 0, mx: 0, my: 0, tx: 0, ty: 0, intro: reduced ? 0 : 1 };
  let target = 0, last = performance.now(), ready = false, lockUntil = 0, moved = false;
  addEventListener('pointermove', (e) => { state.tx = e.clientX / innerWidth - .5; state.ty = e.clientY / innerHeight - .5; }, { passive: true });

  function resize() {
    const w = canvas.clientWidth, h = canvas.clientHeight;
    if (!w || !h) return;
    renderer.setSize(w, h, false);
    camera.aspect = w / h; camera.fov = w / h < 1 ? 52 : 40; camera.updateProjectionMatrix();
  }
  new ResizeObserver(resize).observe(canvas); resize();
  const hashHall = stns.findIndex((s) => s.dataset.anchor && s.dataset.anchor === location.hash.slice(1));
  if (hashHall > 0) { state.p = hashHall; target = hashHall; }

  /* ---------- overlays + rail ---------- */
  stns.forEach((el) => { el.inert = true; el.querySelectorAll('.rv').forEach((n, k) => n.style.setProperty('--i', k)); });
  const counted = new WeakSet();
  const rail = document.getElementById('ip-rail'), countEl = document.getElementById('ip-count'), hint = document.getElementById('ip-hint');
  const dots = stns.map((el, i) => {
    const b = document.createElement('button');
    b.type = 'button'; b.className = 'ip-rail__dot'; b.setAttribute('aria-label', el.dataset.label || ('Hall ' + (i + 1)));
    b.innerHTML = '<span>' + (el.dataset.label || '') + '</span>';
    b.addEventListener('click', () => goTo(i));
    rail.appendChild(b);
    return b;
  });
  function activate(i, on) {
    const el = stns[i];
    if (el.classList.contains('is-active') === on) return;
    el.classList.toggle('is-active', on); el.inert = !on; dots[i].classList.toggle('is-on', on);
    if (on) {
      countEl.textContent = String(i + 1).padStart(2, '0') + ' / ' + String(N).padStart(2, '0');
      if (!counted.has(el)) {
        counted.add(el);
        el.querySelectorAll('.vcount').forEach((c) => {
          const o = { v: 0 }, t = +c.dataset.target || 0;
          if (reduced) { c.textContent = t; return; }
          gsap.to(o, { v: t, duration: 1.8, ease: 'power2.out', delay: .5, onUpdate: () => { c.textContent = Math.round(o.v); } });
        });
      }
    }
  }

  /* ---------- navigation ---------- */
  function goTo(i) {
    i = clamp(i, 0, N - 1);
    if (!ready) return;
    if (!moved) { moved = true; hint.classList.add('is-gone'); }
    const dur = reduced ? .01 : Math.max(1.5, Math.abs(i - state.p) * 1.1);
    target = i; lockUntil = performance.now() + dur * 800;
    gsap.to(state, { p: i, duration: dur, ease: 'power2.inOut', overwrite: true });
  }
  const step = (d) => goTo(target + d);
  function scrollable(el, dir) {
    for (; el && el !== world; el = el.parentElement) {
      if (el.hasAttribute && el.hasAttribute('data-scroll') && el.scrollHeight > el.clientHeight + 2) {
        if (dir > 0 && el.scrollTop + el.clientHeight < el.scrollHeight - 2) return true;
        if (dir < 0 && el.scrollTop > 0) return true;
      }
    }
    return false;
  }
  addEventListener('wheel', (e) => {
    e.preventDefault();
    if (!ready || performance.now() < lockUntil || Math.abs(e.deltaY) < 8) return;
    const dir = Math.sign(e.deltaY);
    if (scrollable(e.target, dir)) { const sc = e.target.closest('[data-scroll]'); sc.scrollTop += e.deltaY; return; }
    step(dir);
  }, { passive: false });
  let ty0 = null, tTarget = null;
  addEventListener('touchstart', (e) => { ty0 = e.touches[0].clientY; tTarget = e.target; }, { passive: true });
  addEventListener('touchend', (e) => {
    if (ty0 === null) return;
    const dy = ty0 - e.changedTouches[0].clientY; ty0 = null;
    if (Math.abs(dy) < 50 || performance.now() < lockUntil) return;
    const dir = Math.sign(dy);
    if (scrollable(tTarget, dir)) return;
    step(dir);
  }, { passive: true });
  addEventListener('keydown', (e) => {
    if (/INPUT|TEXTAREA|SELECT/.test(e.target.tagName)) return;
    const k = e.key;
    if (['ArrowDown', 'ArrowRight', 'PageDown', ' '].includes(k)) { e.preventDefault(); step(1); }
    else if (['ArrowUp', 'ArrowLeft', 'PageUp'].includes(k)) { e.preventDefault(); step(-1); }
    else if (k === 'Home') goTo(0); else if (k === 'End') goTo(N - 1);
  });
  document.getElementById('ip-prev').addEventListener('click', () => step(-1));
  document.getElementById('ip-next').addEventListener('click', () => step(1));
  // menu links such as #cars, #sell, #contact walk to the matching hall
  document.addEventListener('click', (e) => {
    const a = e.target.closest('a[href*="#"]');
    if (!a || !a.hash) return;
    const i = stns.findIndex((s) => s.dataset.anchor === a.hash.slice(1));
    if (i < 0) return;
    e.preventDefault(); e.stopImmediatePropagation(); goTo(i);
  }, true);

  /* ---------- render loop ---------- */
  function frame(now) {
    requestAnimationFrame(frame);
    if (document.hidden) { last = now; return; }
    const dt = Math.min((now - last) / 1000, .05); last = now;
    const p = state.p;
    state.mx += (state.tx - state.mx) * Math.min(1, dt * 3);
    state.my += (state.ty - state.my) * Math.min(1, dt * 3);

    const wide = camera.aspect > 1.15;
    const i0 = clamp(Math.floor(p), 0, N - 1), i1 = Math.min(i0 + 1, N - 1);
    const lookX = wide ? halls[i0].look + (halls[i1].look - halls[i0].look) * ss(0, 1, p - i0) : 0;
    const z = -GAP * p;
    const sway = reduced ? 0 : Math.sin(now * .0003) * .5;
    camera.position.set(sway + state.mx * .8, 1.6 + state.intro * .9 - state.my * .3, z + 6 + state.intro * 6);
    camera.lookAt(lookX, wide ? 1.1 : .5, z - 3);

    key.position.set(0, 5.3, z - .5); key.target.position.set(0, 0, z - .5);
    rimA.position.set(-3.5, 2.2, z - 1); rimB.position.set(3.5, 2.6, z - 5);

    halls.forEach((h, i) => {
      const vis = Math.abs(p - i) < 1.7;
      h.g.visible = vis;
      if (!vis) return;
      if (h.doorL) { const o = ss(i + .1, i + .7, p) * 1.75; h.doorL.rotation.y = o; h.doorR.rotation.y = -o; }
      if (h.tick) h.tick(now, p);
    });
    if (!reduced) dustPts.position.x = Math.sin(now * .0002) * .3;

    if (ready) for (let i = 0; i < N; i++) activate(i, Math.abs(p - i) < .35);
    renderer.render(scene, camera);
  }
  requestAnimationFrame(frame);

  /* ---------- curtain ---------- */
  window.__ipReady = true;
  root.classList.add('ip-world-on');
  if (openBtn) { openBtn.disabled = false; openBtn.textContent = openBtn.dataset.ready || 'Open the curtain'; }
  const finish = () => { if (curtain) curtain.style.display = 'none'; ready = true; };
  const open = () => {
    if (openBtn) openBtn.disabled = true;
    if (reduced) { finish(); return; }
    const tl = gsap.timeline({ onComplete: finish });
    if (openBtn) tl.to(openBtn, { opacity: 0, duration: .3 });
    if (document.querySelector('.ip-curtain__half--l')) {
      tl.to('.ip-curtain__half--l', { xPercent: -100, duration: 1.7, ease: 'power3.inOut' }, .1)
        .to('.ip-curtain__half--r', { xPercent: 100, duration: 1.7, ease: 'power3.inOut' }, .1);
    }
    tl.to(state, { intro: 0, duration: 3, ease: 'power3.out' }, .2);
    gsap.delayedCall(curtain ? 1.2 : .5, () => { ready = true; });
  };
  if (openBtn) openBtn.addEventListener('click', open); else open();
}

/* ---------- boot (must stay last: everything above has to be defined first) ---------- */
if (weak || !window.gsap || !world || !canvas || !N) {
  bail();
} else {
  try { start(); } catch (err) { console.error('[IP Portal] 3D disabled:', err); bail(); }
}
