/*
 * The home page: the bids, the title race and the row of shirts follow the club made at the top.
 * Loaded after kit.js and club.js.
 */
(function () {
'use strict';
const $ = (s, el = document) => el.querySelector(s);
const esc = FLKit.escape, still = matchMedia('(prefers-reduced-motion:reduce)').matches;
const me = { shirt: $('[name=shirt]').value, name: $('.make [name=name]').value };
/* sample teams; the first one is the visitor's club */
const TEAMS = [me, ['green-hoops', 'Top Bin Town'], ['yellow-sash', 'Offside Orphans'], ['red-stripes', 'Midfield Mavericks'], ['royal-halves', 'Nutmeg Rovers'], ['navy-band', 'Parked Bus FC'], ['orange-plain', 'Route One United'], ['pink-pin', 'Hat-Trick Heroes']].map(t => (Array.isArray(t) ? { shirt: t[0], name: t[1] } : t));
const NUMBERS = ['9', '4', '7', '11', '8', '5', '10', '14'];

/* ---------- the bids ---------- */
const STEPS = [[2, 21], [5, 22], [0, 24], [3, 25], [0, 27], [1, 28], [0, 30]]; let at = 2;
function bids() {
    const now = STEPS.slice(Math.max(0, at - 2), at + 1).reverse();
    $('#lotbid').textContent = `£${now[0][1]}m`;
    $('#lotbids').innerHTML = now.map(([t, v]) => `<li>${FLKit.team(TEAMS[t].shirt)}${esc(TEAMS[t].name)}<b class="num">£${v}m</b></li>`).join('');
}
if (!still) setInterval(() => { at = at + 1 < STEPS.length ? at + 1 : 2; if (!document.hidden) bids(); }, 1900);

/* ---------- the title race: made-up points, the same on every visit ---------- */
const WEEKS = 20;
const RACE = (() => {
    let seed = 58182; const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;
    for (let k = 0; k < 3; k++) rnd();
    const weekly = [9.3, 9.4, 9.2, 9, 8.8, 8.6, 8.4, 8].map(f => Array.from({ length: WEEKS }, () => Math.max(0, Math.round(f + (rnd() - .5) * 17))));
    const totals = weekly.map(a => a.reduce((r, v) => [...r, (r[r.length - 1] || 0) + v], [])), ranks = totals.map(() => []);
    for (let w = 0; w < WEEKS; w++) TEAMS.map((_, i) => i).sort((a, b) => totals[b][w] - totals[a][w] || weekly[b][w] - weekly[a][w] || a - b).forEach((t, r) => { ranks[t][w] = r + 1; });
    return { ranks, table: TEAMS.map((_, i) => i).sort((a, b) => ranks[a][WEEKS - 1] - ranks[b][WEEKS - 1]) };
})();
const box = $('#race'); let picked = 0;
function race() {
    const W = box.clientWidth, phone = W < 620, first = phone ? 10 : 0, n = WEEKS - first;
    const row = phone ? 44 : 50, top = 34, H = top + row * 8, right = phone ? 52 : 210, left = 30;
    const x = w => left + (W - left - right) * (w - first) / (n - 1), y = r => top + row * (r - .5);
    const path = i => { let d = ''; for (let w = first; w < WEEKS; w++) { const X = x(w), Y = y(RACE.ranks[i][w]); if (w === first) d = `M${X},${Y}`; else { const m = (X + x(w - 1)) / 2; d += `C${m},${y(RACE.ranks[i][w - 1])} ${m},${Y} ${X},${Y}`; } } return d; };
    const order = [1, 2, 3, 4, 5, 6, 7, 0].filter(i => i !== picked).concat(picked);
    box.innerHTML = `<svg width="${W}" height="${H + 6}" viewBox="0 0 ${W} ${H + 6}" role="img" aria-label="League position each week">
        ${Array.from({ length: n }, (_, k) => k + first).filter(w => (phone ? w % 3 === 0 : w % 2 === 0 || w === WEEKS - 1)).map(w => `<text x="${x(w)}" y="16" text-anchor="middle" font-size="13" fill="currentColor" opacity=".75">${w === first ? 'Week ' : ''}${w + 1}</text>`).join('')}
        ${[1, 2, 3, 4, 5, 6, 7, 8].map(r => `<text x="0" y="${y(r) + 5}" font-size="14" font-weight="700" fill="currentColor" opacity=".75">${r}</text>`).join('')}
        ${order.map(i => `<path d="${path(i)}" fill="none" stroke="${i === 0 ? '#fff' : i === picked ? SHIRTS.colours[TEAMS[i].shirt.split('-')[0]].field : '#ffffff6b'}" stroke-width="${i === picked ? 8 : i === 0 ? 6 : 3}" stroke-linecap="round"/>`).join('')}
        ${RACE.table.map((i, r) => `<g data-i="${i}" tabindex="0" role="button" aria-label="Show ${esc(TEAMS[i].name)}"><rect x="${W - right + 4}" y="${y(r + 1) - row / 2}" width="${right - 4}" height="${row}" fill="transparent"/><svg x="${W - right + 14}" y="${y(r + 1) - 21}" width="38" height="42" viewBox="0 0 400 430">${FLKit.team(TEAMS[i].shirt).replace(/^<svg[^>]*>|<\/svg>$/g, '')}</svg>
        ${phone ? '' : `<text x="${W - right + 62}" y="${y(r + 1) + 5}" font-size="15" font-weight="${i === picked || i === 0 ? 800 : 600}" fill="currentColor">${esc(TEAMS[i].name.length > 18 ? TEAMS[i].name.slice(0, 17) + '…' : TEAMS[i].name)}</text>`}</g>`).join('')}</svg>`;
}
const pick = e => { const g = e.target.closest('[data-i]'); if (g && +g.dataset.i !== picked) { picked = +g.dataset.i; race(); } };
['pointerover', 'focusin', 'click'].forEach(type => box.addEventListener(type, pick));
box.addEventListener('pointerleave', () => { if (picked) { picked = 0; race(); } });
new ResizeObserver(race).observe(box);

/* ---------- everyone's shirt on one rail ---------- */
const rail = () => { $('#line').innerHTML = TEAMS.map((t, i) => `<div class="hang">${FLKit.team(t.shirt, { name: FLKit.word(t.name), num: NUMBERS[i], big: true })}</div>`).join(''); };

const draw = () => { bids(); race(); rail(); };
document.addEventListener('fl:club', e => { me.shirt = e.detail.shirt; me.name = e.detail.name; draw(); });
draw();
})();
