<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Plan de Salle — Restaurant Le Gourmet</title>
<style>
/* ── Reset & base ───────────────────────────────────────────── */
*{box-sizing:border-box;margin:0;padding:0}
body{background:#f0ede7;font-family:'Segoe UI',system-ui,sans-serif;
     display:flex;flex-direction:column;align-items:center;padding:18px;min-height:100vh}

h1{font-size:1.35rem;font-weight:700;color:#222;margin-bottom:14px;letter-spacing:.01em}

/* ── Wrapper global ─────────────────────────────────────────── */
#wrapper{display:flex;gap:18px;align-items:flex-start}

/* ── Plan container ─────────────────────────────────────────── */
#plan{
  position:relative;
  width:880px;height:520px;
  background:#c0c0c0; /* salle principale */
  border:5px solid #7a7a7a;
  overflow:hidden;
  flex-shrink:0;
}

/* Grille carrelage */
#plan::before{
  content:'';position:absolute;inset:0;
  background-image:
    linear-gradient(rgba(255,255,255,.28) 1px,transparent 1px),
    linear-gradient(90deg,rgba(255,255,255,.28) 1px,transparent 1px);
  background-size:48px 48px;
  pointer-events:none;z-index:0;
}

/* ── Zones colorées ─────────────────────────────────────────── */
#zone-terrasse{
  position:absolute;left:0;top:0;
  width:245px;height:290px;
  background:#c5a675;
  border-right:5px solid #7a7a7a;
  border-bottom:5px solid #7a7a7a;
  z-index:1;
}
#zone-vip{
  position:absolute;right:0;bottom:0;
  width:250px;height: 300px;
  background:#c0c0c0;
  border:6px solid #7a4f28;
  z-index:1;
}

/* Labels de zones */
.zlabel{
  position:absolute;font-weight:700;color:#444;
  font-size:.92rem;pointer-events:none;z-index:3;user-select:none;
}

/* ── Tables (éléments déplaçables) ──────────────────────────── */
.table-el{
  position:absolute;z-index:10;
  cursor:grab;user-select:none;
  display:flex;flex-direction:column;align-items:center;
}
.table-el:active{cursor:grabbing}
.table-el .cap{
  font-size:10px;color:#444;margin-top:1px;
  pointer-events:none;font-weight:600;
}

/* ── Popup statut ───────────────────────────────────────────── */
#popup{
  display:none;position:fixed;z-index:1000;
  background:#fff;border-radius:10px;
  box-shadow:0 8px 30px rgba(0,0,0,.18),0 0 0 1px rgba(0,0,0,.07);
  padding:14px 16px;min-width:180px;
}
#popup h3{font-size:.82rem;color:#888;text-transform:uppercase;
          letter-spacing:.06em;margin-bottom:10px}
#popup .status-opts{display:flex;flex-direction:column;gap:6px}
.status-opt{
  display:flex;align-items:center;gap:9px;
  padding:7px 10px;border-radius:7px;
  cursor:pointer;font-size:.86rem;font-weight:500;
  border:2px solid transparent;transition:.12s;
}
.status-opt:hover{filter:brightness(.92)}
.status-opt.selected{border-color:#333}
.status-dot{width:13px;height:13px;border-radius:50%;flex-shrink:0}
#popup-close{
  position:absolute;top:8px;right:10px;
  background:none;border:none;font-size:1.1rem;
  cursor:pointer;color:#aaa;line-height:1;
}
#popup-close:hover{color:#333}

/* ── Légende ────────────────────────────────────────────────── */
#legend{
  background:#fff;border:1px solid #ddd;border-radius:8px;
  padding:14px 16px;min-width:165px;
}
#legend h4{font-size:.78rem;font-weight:700;color:#333;
           margin-bottom:10px;text-transform:uppercase;letter-spacing:.05em}
.leg-item{display:flex;align-items:center;gap:9px;
          font-size:.82rem;color:#444;margin-bottom:7px}
.leg-item:last-child{margin-bottom:0}
.leg-dot{width:14px;height:14px;border-radius:50%;flex-shrink:0}

/* ── Filtres (bas) ──────────────────────────────────────────── */
#controls{
  display:flex;gap:10px;margin-top:12px;align-self:flex-start;
}
#controls select{
  background:#fff;border:1.5px solid #ccc;border-radius:6px;
  padding:6px 28px 6px 10px;font-size:.85rem;color:#333;cursor:pointer;
  appearance:none;
  background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6'%3E%3Cpath d='M0 0l5 6 5-6z' fill='%23888'/%3E%3C/svg%3E");
  background-repeat:no-repeat;background-position:right 9px center;
  min-width:155px;
}
#controls select:focus{outline:none;border-color:#888}
</style>
</head>
<body>

<h1>Plan de Salle Restaurant</h1>

<div id="wrapper">
  <!-- Plan principal -->
  <div id="plan">
    <!-- Zones colorées -->
    <div id="zone-terrasse"></div>
    <div id="zone-vip"></div>

    <!-- Labels de zones -->
    <span class="zlabel" style="left:80px;top:110px">Terrasse</span>
    <span class="zlabel" style="left:490px;top:14px">Salle Principale</span>
    <span class="zlabel" style="right:80px;bottom:140px">Espace VIP</span>
  </div>

  <!-- Légende -->
  <div id="legend">
    <h4>Légende des statuts</h4>
    <div class="leg-item"><div class="leg-dot" style="background:#4db84a"></div>Libre</div>
    <div class="leg-item"><div class="leg-dot" style="background:#f5c518"></div>Réservée</div>
    <div class="leg-item"><div class="leg-dot" style="background:#e74c3c"></div>Occupée</div>
    <div class="leg-item"><div class="leg-dot" style="background:#f07230"></div>À nettoyer</div>
    <div class="leg-item"><div class="leg-dot" style="background:#a0a0a0"></div>Hors service</div>
  </div>
</div>

<!-- Filtres bas-gauche -->
<div id="controls">
  <select id="fCap" onchange="applyFilters()">
    <option value="">Filtrer par capacité</option>
    <option value="2">2 personnes</option>
    <option value="4">4 personnes</option>
    <option value="6">6 personnes</option>
    <option value="8">8+ personnes</option>
  </select>
  <select id="fZone" onchange="applyFilters()">
    <option value="">Filtrer par zone</option>
    <option value="Terrasse">Terrasse</option>
    <option value="Salle Principale">Salle Principale</option>
    <option value="Espace VIP">Espace VIP</option>
  </select>
</div>

<!-- Popup changement de statut -->
<div id="popup">
  <button id="popup-close" onclick="closePopup()">✕</button>
  <h3 id="popup-title">Table —</h3>
  <div class="status-opts" id="popup-opts"></div>
</div>

<script>
// ═══════════════════════════════════════════════════════════════════
// DONNÉES : tables avec positions initiales calquées sur l'image
// ═══════════════════════════════════════════════════════════════════
const STATUTS = {
  libre:        { label:'Libre',        color:'#4db84a', dark:'#388e3c' },
  reservee:     { label:'Réservée',     color:'#f5c518', dark:'#d4a800' },
  occupee:      { label:'Occupée',      color:'#e74c3c', dark:'#c0392b' },
  a_nettoyer:   { label:'À nettoyer',   color:'#f07230', dark:'#c75a1a' },
  hors_service: { label:'Hors service', color:'#a0a0a0', dark:'#777'    },
};

// x,y = centre de la table en px dans le plan 880×520
let tables = [
  // ── Terrasse ──────────────────────────────────────────────────
  {id:'T1',  num:'T1',  cap:2, forme:'rond',      x:50, y:60,  statut:'libre',        zone:'Terrasse'       },
  {id:'S3a', num:'S3',  cap:2, forme:'rond',      x:190, y:60, statut:'reservee',     zone:'Terrasse'       },
  {id:'T2',  num:'T2',  cap:6, forme:'rond',      x:120, y:200, statut:'reservee',     zone:'Terrasse'       },

  // ── Salle Principale ──────────────────────────────────────────
  {id:'G1',  num:'G1',  cap:4, forme:'rond',      x:320, y:70, statut:'libre',        zone:'Salle Principale'},
  {id:'S3c', num:'S3',  cap:6, forme:'rond',      x:460, y:70,  statut:'libre',        zone:'Salle Principale'},
  {id:'E2',  num:'E2',  cap:6, forme:'rond',      x:620, y:70,  statut:'libre',        zone:'Salle Principale'},
  {id:'V3a', num:'V3',  cap:8, forme:'rond',      x:780, y:70,  statut:'libre',        zone:'Salle Principale'},
  {id:'V2a', num:'V2',  cap:4, forme:'rectangle', x:460, y:320, statut:'a_nettoyer',   zone:'Salle Principale'},
  {id:'T3',  num:'T3',  cap:6, forme:'rectangle', x:320, y:210, statut:'hors_service', zone:'Salle Principale'},
  {id:'V12', num:'V12', cap:8, forme:'rectangle', x:460, y:210, statut:'hors_service', zone:'Salle Principale'},
  {id:'S1',  num:'S1',  cap:6, forme:'rond',      x:60, y:430, statut:'occupee',      zone:'Salle Principale'},
  {id:'S3d', num:'S3',  cap:6, forme:'rond',      x:220, y:430, statut:'occupee',      zone:'Salle Principale'},
  {id:'V2b', num:'V2',  cap:6, forme:'rond',      x:380, y:430, statut:'hors_service', zone:'Salle Principale'},
  {id:'S3e', num:'S3',  cap:8, forme:'rond',      x:540, y:430, statut:'a_nettoyer',   zone:'Salle Principale'},

  // ── Espace VIP ────────────────────────────────────────────────
  {id:'T1v', num:'T1',  cap:4, forme:'rond',      x:690, y:280, statut:'libre',        zone:'Espace VIP'     },
  {id:'V3b', num:'V3',  cap:4, forme:'rond',      x:810, y:280, statut:'a_nettoyer',   zone:'Espace VIP'     },
  {id:'V2c', num:'V2',  cap:4, forme:'rond',      x:690, y:430, statut:'libre',        zone:'Espace VIP'     },
  {id:'V3c', num:'V3',  cap:4, forme:'rond',      x:810, y:430, statut:'hors_service', zone:'Espace VIP'     },
];

// ═══════════════════════════════════════════════════════════════════
// SVG : construction visuelle d'une table ronde
// ═══════════════════════════════════════════════════════════════════
function tableSVG(table) {
  const s    = STATUTS[table.statut] || STATUTS.hors_service;
  const col  = s.color;
  const dark = s.dark;

  if (table.forme === 'rond') {
    // Rayon de la table selon capacité
    const R = table.cap <= 2 ? 22 : table.cap <= 4 ? 27 : table.cap <= 6 ? 30 : 33;
    const cr = 9;          // rayon des chaises
    const cd = R + 5 + cr; // distance centre-table → centre-chaise
    const sz = (cd + cr + 4) * 2; // taille du SVG
    const cx = sz / 2;

    let chairs = '';
    for (let i = 0; i < table.cap; i++) {
      const a  = (2 * Math.PI / table.cap) * i - Math.PI / 2;
      const cx2 = (cx + cd * Math.cos(a)).toFixed(1);
      const cy2 = (cx + cd * Math.sin(a)).toFixed(1);
      chairs += `<circle cx="${cx2}" cy="${cy2}" r="${cr}" fill="${dark}"/>`;
    }

    const fs = R > 28 ? 11 : 10;
    return `<svg width="${sz}" height="${sz}" viewBox="0 0 ${sz} ${sz}" style="display:block;overflow:visible">
      ${chairs}
      <circle cx="${cx}" cy="${cx}" r="${R}" fill="${col}"/>
      <text x="${cx}" y="${cx}" text-anchor="middle" dominant-baseline="middle"
            fill="white" font-weight="700" font-size="${fs}" font-family="Segoe UI,sans-serif">${table.num}</text>
    </svg>`;

  } else {
    // Table rectangulaire (banquette)
    const W = table.cap <= 4 ? 74 : table.cap <= 6 ? 92 : 108;
    const H = 48;
    const cr = 7;
    const pad = 16; // espace pour les chaises hors de la table
    const svgW = W + pad * 2;
    const svgH = H + pad * 2;
    const rx = pad, ry = pad;

    // Chaises haut et bas (réparties sur la largeur)
    const cols = Math.ceil(table.cap / 2);
    let chairs = '';
    for (let i = 0; i < cols && i < table.cap; i++) {
      const cx2 = rx + (W / (cols + 1)) * (i + 1);
      chairs += `<circle cx="${cx2.toFixed(1)}" cy="${(ry - 6).toFixed(1)}" r="${cr}" fill="${dark}"/>`;
    }
    const bottom = table.cap - cols;
    for (let i = 0; i < bottom; i++) {
      const cx2 = rx + (W / (bottom + 1)) * (i + 1);
      chairs += `<circle cx="${cx2.toFixed(1)}" cy="${(ry + H + 6).toFixed(1)}" r="${cr}" fill="${dark}"/>`;
    }

    return `<svg width="${svgW}" height="${svgH}" viewBox="0 0 ${svgW} ${svgH}" style="display:block;overflow:visible">
      ${chairs}
      <rect x="${rx}" y="${ry}" width="${W}" height="${H}" rx="6" fill="${col}"/>
      <text x="${rx + W/2}" y="${ry + H/2}" text-anchor="middle" dominant-baseline="middle"
            fill="white" font-weight="700" font-size="11" font-family="Segoe UI,sans-serif">${table.num}</text>
    </svg>`;
  }
}

// ═══════════════════════════════════════════════════════════════════
// RENDU : créer ou mettre à jour un élément DOM table
// ═══════════════════════════════════════════════════════════════════
function getOffset(table) {
  // Retourne le décalage CSS (left,top) pour centrer l'élément sur table.x, table.y
  if (table.forme === 'rond') {
    const R  = table.cap <= 2 ? 22 : table.cap <= 4 ? 27 : table.cap <= 6 ? 30 : 33;
    const cr = 9, cd = R + 5 + cr;
    const sz = (cd + cr + 4) * 2;
    return { left: table.x - sz / 2, top: table.y - sz / 2 };
  } else {
    const W  = table.cap <= 4 ? 74 : table.cap <= 6 ? 92 : 108;
    const pad = 16;
    const svgW = W + pad * 2, svgH = 48 + pad * 2;
    return { left: table.x - svgW / 2, top: table.y - svgH / 2 };
  }
}

function renderTable(table) {
  const plan = document.getElementById('plan');
  let el = document.getElementById('tbl-' + table.id);
  if (!el) {
    el = document.createElement('div');
    el.id = 'tbl-' + table.id;
    el.className = 'table-el';
    plan.appendChild(el);
    initDrag(el, table);
  }
  const off = getOffset(table);
  el.style.left = off.left + 'px';
  el.style.top  = off.top  + 'px';
  el.innerHTML  = tableSVG(table) + `<div class="cap">${table.cap} pers.</div>`;
  el.style.display = '';
}

function renderAll() {
  document.querySelectorAll('.table-el').forEach(e => e.style.display = 'none');
  const cap  = document.getElementById('fCap').value;
  const zone = document.getElementById('fZone').value;
  tables.forEach(t => {
    if (cap  && parseInt(cap) > t.cap)     return;
    if (zone && zone !== t.zone)           return;
    renderTable(t);
  });
}

function applyFilters() { renderAll(); }

// ═══════════════════════════════════════════════════════════════════
// DRAG & DROP
// ═══════════════════════════════════════════════════════════════════
let drag = null;

function initDrag(el, table) {
  el.addEventListener('mousedown', function(e) {
    if (e.button !== 0) return;
    e.preventDefault();
    const off = getOffset(table);
    drag = {
      el, table,
      startClientX: e.clientX, startClientY: e.clientY,
      startLeft: off.left, startTop: off.top,
      moved: false
    };
    el.style.zIndex = 50;
  });
}

document.addEventListener('mousemove', function(e) {
  if (!drag) return;
  const dx = e.clientX - drag.startClientX;
  const dy = e.clientY - drag.startClientY;
  if (!drag.moved && Math.hypot(dx, dy) > 5) drag.moved = true;
  if (drag.moved) {
    const newL = drag.startLeft + dx;
    const newT = drag.startTop  + dy;
    drag.el.style.left = newL + 'px';
    drag.el.style.top  = newT + 'px';
  }
});

document.addEventListener('mouseup', function(e) {
  if (!drag) return;
  drag.el.style.zIndex = 10;
  if (drag.moved) {
    // Recalcul du centre de la table à partir de la nouvelle position CSS
    const newL = parseFloat(drag.el.style.left);
    const newT = parseFloat(drag.el.style.top);
    const dx = newL - drag.startLeft;
    const dy = newT - drag.startTop;
    drag.table.x += dx;
    drag.table.y += dy;
    // Mettre à jour startLeft/Top pour éviter les dérives si re-drag
    drag.startLeft = newL;
    drag.startTop  = newT;
  } else {
    // Simple clic → popup
    showPopup(drag.table, drag.el);
  }
  drag = null;
});


// ═══════════════════════════════════════════════════════════════════
// POPUP CHANGEMENT DE STATUT
// ═══════════════════════════════════════════════════════════════════
let activeTable = null;

function showPopup(table, el) {
  activeTable = table;
  const popup = document.getElementById('popup');
  document.getElementById('popup-title').textContent = `Table ${table.num} — ${table.zone}`;

  const opts = document.getElementById('popup-opts');
  opts.innerHTML = '';
  Object.entries(STATUTS).forEach(([key, s]) => {
    const div = document.createElement('div');
    div.className = 'status-opt' + (key === table.statut ? ' selected' : '');
    div.style.background = s.color + '22';
    div.innerHTML = `<div class="status-dot" style="background:${s.color}"></div>${s.label}`;
    div.onclick = () => changeStatut(key);
    opts.appendChild(div);
  });

  // Position du popup à côté de la table
  const planRect = document.getElementById('plan').getBoundingClientRect();
  const elRect   = el.getBoundingClientRect();

  popup.style.display = 'block';
  const pw = popup.offsetWidth || 185;
  const ph = popup.offsetHeight || 210;

  // Essaie à droite, sinon à gauche
  let left = elRect.right + 10;
  if (left + pw > window.innerWidth - 10) left = elRect.left - pw - 10;
  let top = elRect.top + elRect.height / 2 - ph / 2;
  top = Math.max(10, Math.min(top, window.innerHeight - ph - 10));

  popup.style.left = left + 'px';
  popup.style.top  = top  + 'px';
}

function changeStatut(newStatut) {
  if (!activeTable) return;
  activeTable.statut = newStatut;
  renderTable(activeTable);

  // Appel API (silencieux — ne bloque pas l'UI)
  fetch(`/api/tables/${activeTable.id}/statut`, {
    method:'PATCH',
    headers:{'Content-Type':'application/json','Accept':'application/json'},
    body: JSON.stringify({ statut: newStatut })
  }).catch(() => {}); // silencieux si API indisponible

  closePopup();
}

function closePopup() {
  document.getElementById('popup').style.display = 'none';
  activeTable = null;
}

// Fermer le popup si on clique en dehors
document.addEventListener('mousedown', function(e) {
  const popup = document.getElementById('popup');
  if (popup.style.display === 'block' && !popup.contains(e.target)) {
    const isTable = e.target.closest('.table-el');
    if (!isTable) closePopup();
  }
});

// ═══════════════════════════════════════════════════════════════════
// CHARGEMENT INITIAL (API + fallback données locales)
// ═══════════════════════════════════════════════════════════════════
async function loadFromAPI() {
  try {
    const res  = await fetch('/api/tables');
    if (!res.ok) return;
    const json = await res.json();
    const data = json.data || [];
    // Overlay des statuts API sur les données locales
    data.forEach(apiT => {
      const local = tables.find(t => t.num === apiT.numero && t.zone === apiT.zone?.nom);
      if (local) local.statut = apiT.statut;
    });
  } catch(_) { /* fallback silencieux */ }
  renderAll();
}

// ═══════════════════════════════════════════════════════════════════
// INIT
// ═══════════════════════════════════════════════════════════════════
loadFromAPI();
</script>
</body>
</html>
