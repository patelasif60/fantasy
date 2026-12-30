/*
 * The moving parts of the design: menus, the shirts and pictures, the dressing rooms and the pitch.
 * The page gives the manager's team and the other teams in window.FLClub; kit.js draws the shirts.
 */
(function () {
'use strict';
const $ = (s, el = document) => el.querySelector(s);
const $$ = (s, el = document) => [...el.querySelectorAll(s)];
const css = name => getComputedStyle(document.documentElement).getPropertyValue(name).trim();
const CLUB = Object.assign({ shirt: 'claret-sleeves', name: 'Your club', number: '9', badge: null, league: null, teams: [] }, window.FLClub);
document.body.insertAdjacentHTML('afterbegin', FLKit.shared);

/* shirts for the empty places, so a new league does not look bare */
const SPARE = ['green-hoops', 'yellow-sash', 'red-stripes', 'royal-halves', 'orange-plain', 'pink-pin', 'navy-band', 'claret-stripes'].filter(s => s.split('-')[0] !== CLUB.shirt.split('-')[0]);
const others = CLUB.teams.filter(t => !t.me);
const other = i => others[i] || { shirt: SPARE[i % SPARE.length], name: '', number: String(4 + i * 3 % 8), manager: '' };
const own = (x = {}) => FLKit.team(CLUB.shirt, { name: FLKit.word(CLUB.name), num: CLUB.number, big: true, ...x });
const their = (i, x = {}) => FLKit.team(other(i).shirt, { name: other(i).name ? FLKit.word(other(i).name) : '', num: other(i).number, big: true, ...x });
const small = i => FLKit.team(other(i).shirt);
const real = (code, num) => FLKit.club(code, { num: num, big: true });
const badge = url => (url ? `<img class="bdg" src="${FLKit.escape(url)}" alt="">` : '');
const peg = (label, shirt, more = '', crest = null) => `<div class="peg ${more}">${label ? `<div class="plate">${badge(crest)}<span>${FLKit.escape(label)}</span></div>` : '<div class="plate blankp"></div>'}<div class="hang">${shirt}</div></div>`;
const SWAP = '<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h15l-4-4M20 16H5l4 4"/></svg>';
const BALL = '<svg viewBox="0 0 100 100"><ellipse cx="54" cy="96" rx="40" ry="5" fill="#0004"/><circle cx="50" cy="50" r="45" fill="#fff"/><path d="M50 32l17 12-6 20H39l-6-20Z M50 5l12 9-12 9-12-9Z M93 40l-3 16-13-6 2-14Z M7 40l3 16 13-6-2-14Z M75 87l-15 7-1-14 12-7Z M25 87l15 7 1-14-12-7Z" fill="#1a1720"/><path d="M95 50a45 45 0 0 1-85 21 48 48 0 0 0 85-21Z" fill="#0003"/></svg>';
const BOOTS = (c, d) => `<svg viewBox="0 0 170 70"><g fill="${c}"><path d="M10 8h28l6 18c10 8 26 10 32 18 3 5 2 12-3 12H12C6 46 6 22 10 8Z"/><path d="M92 8h28l6 18c10 8 26 10 32 18 3 5 2 12-3 12H94c-6-10-6-34-2-48Z"/></g><path d="M10 56h68v5H12ZM92 56h68v5H94Z" fill="${d}"/><path d="M42 24l10-5M50 30l10-5M124 24l10-5M132 30l10-5" stroke="#fff" stroke-width="3"/></svg>`;
const BENCH = `<div class="bench">${BALL.replace('<svg', '<svg class="b1"')}${BOOTS('#1a1720', '#fff').replace('<svg', '<svg class="b2"')}</div>`;

/* ---------- pictures beside the page titles ---------- */
const CUPS = {
        cup: ['#e9edf2', '#aab4c0', 'M62 40H178C178 104 160 140 134 150V186H152V204H88V186H106V150C80 140 62 104 62 40Z', 'M62 58C24 54 20 112 76 116M178 58C216 54 220 112 164 116'],
        ears: ['#eef1f5', '#a3aebb', 'M76 34H164C166 96 156 150 136 178C130 188 134 200 146 206H94C106 200 110 188 104 178C84 150 74 96 76 34Z', 'M78 44C8 28 18 140 98 164M162 44C232 28 222 140 142 164'],
        vase: ['#e3e8ee', '#97a3b1', 'M84 34H156C150 60 160 86 158 118C156 150 138 158 138 178L150 206H90L102 178C102 158 84 150 82 118C80 86 90 60 84 34Z', ''],
        shield: ['#f0d38a', '#b98a35', 'M56 40C90 46 106 38 120 28C134 38 150 46 184 40V112C184 160 150 186 120 204C90 186 56 160 56 112Z', ''],
    };
const cup = k => { const [l, d, path, ears] = CUPS[k]; return `<svg class="cup1" viewBox="0 0 240 260" aria-hidden="true"><defs><linearGradient id="mt" x1="0" x2="1"><stop offset="0" stop-color="${d}"/><stop offset=".3" stop-color="#fff"/><stop offset=".55" stop-color="${l}"/><stop offset="1" stop-color="${d}"/></linearGradient></defs><ellipse cx="128" cy="244" rx="92" ry="10" fill="#1a1720" opacity=".18"/>${ears ? `<path d="${ears}" fill="none" stroke="${d}" stroke-width="13" stroke-linecap="round"/><path d="${ears}" fill="none" stroke="${l}" stroke-width="5" stroke-linecap="round"/>` : ''}<path d="${path}" fill="url(#mt)"/><path d="M78 206H162L170 240H70Z" fill="#2b2630"/><rect x="92" y="216" width="56" height="14" rx="3" fill="${l}"/>${k === 'shield' ? `<path d="M76 58C98 60 110 54 120 47C130 54 142 60 164 58V112C164 148 142 166 120 182C98 166 76 148 76 112Z" fill="var(--p)"/><path d="M120 47C130 54 142 60 164 58V112C164 148 142 166 120 182Z" fill="var(--s)"/>` : `<path d="M72 60C54 96 60 130 44 164L62 156L70 172C84 136 80 98 88 62Z" fill="var(--p)"/><path d="M168 60C186 96 180 130 196 164L178 156L170 172C156 136 160 98 152 62Z" fill="var(--s)" stroke="#1a1720" stroke-opacity=".12"/>`}</svg>`; };
const CUPPED = k => `<div class="cupart"><div class="ck1">${their(0)}</div>${cup(k)}<div class="ck2">${own()}</div></div>`;
const ART = {
    cup: () => CUPPED('cup'), ears: () => CUPPED('ears'), vase: () => CUPPED('vase'), shield: () => CUPPED('shield'),
    versus: () => `<div class="cupart vs"><div class="ck1">${own()}</div><b>v</b><div class="ck2">${their(0)}</div></div>`,
    pegs: () => `<div class="room pg3"><div class="lockers owl-carousel">${peg('You', own(), '', CLUB.badge)}${Array.from({ length: Math.max(2, others.length) }, (_, i) => peg(other(i).manager, their(i), '', other(i).badge)).join('')}</div><div class="bench"></div></div>`,
    players: () => `<div class="row1">${[['AVL', '9'], ['LIV', '11'], ['MCI', '8'], ['CRY', '6'], ['NEW', '2']].map(([c, n]) => real(c, n)).join('')}</div>`,
    swap: () => `<div class="cupart sw1"><div class="ck1">${real('TOT', '7')}</div>${SWAP}<div class="ck2">${real('CHE', '10')}</div></div>`,
    env: () => `<div class="fan">${[-12, 0, 11].map((r, i) => `<div style="--r:${r}deg"><span>${i === 1 ? FLKit.team(CLUB.shirt) : small(i ? 1 : 0)}</span></div>`).join('')}</div>`,
    pads: () => `<div class="pads">${[34, 0, 52, 20].map((y, i) => { const s = i === 1 ? CLUB.shirt : other(i).shirt; return `<div style="--c:${SHIRTS.colours[s.split('-')[0]].p};--y:${y}px"><span>${FLKit.team(s)}</span></div>`; }).join('')}</div>`,
    own: () => `<div class="one">${badge(CLUB.badge)}${own()}</div>`,
    board: () => `<svg class="board" viewBox="0 0 560 250" aria-hidden="true"><rect x="10" y="22" width="540" height="240" rx="14" fill="#b98a55"/><rect x="24" y="36" width="512" height="230" fill="#fff"/><g fill="none" stroke="#1a1720" stroke-opacity=".22" stroke-width="3"><path d="M280 36V266M24 76H92V226H24M536 76H468V226H536"/><circle cx="280" cy="151" r="44"/></g><g fill="none" stroke-width="7" stroke-linecap="round"><g stroke="var(--deep)"><circle cx="70" cy="151" r="13"/><circle cx="150" cy="84" r="13"/><circle cx="150" cy="214" r="13"/><circle cx="236" cy="118" r="13"/><circle cx="244" cy="200" r="13"/><circle cx="352" cy="96" r="13"/><path d="M372 98C420 104 444 124 462 144M462 144L446 142M462 144L458 128"/><path d="M262 196C300 180 330 184 356 206" stroke-dasharray="2 15"/></g><g stroke="#d4213d"><path d="M404 176l22 22m0-22l-22 22M430 78l22 22m0-22l-22 22M318 160l20 20m0-20l-20 20M494 140l20 20m0-20l-20 20"/></g></g></svg>`,
    sign: () => `<div class="wall"><div class="plq">${FLKit.escape(CLUB.league || 'Your league')}</div><div class="hks">${[0, 1, 2, 3, 4].map(i => `<div>${i === 1 ? FLKit.team(CLUB.shirt) : small(i)}</div>`).join('')}</div></div>`,
    talk: () => `<div class="talk"><div>${small(0)}<p>Still top. Just saying.</p></div><div class="me">${FLKit.team(CLUB.shirt)}<p>Enjoy it while it lasts.</p></div></div>`,
    pack: () => `<div class="sheets">${['Player list', 'Team sheet', 'Bid sheet'].map((t, i) => `<div style="--r:${[-8, 2, 10][i]}deg"><b>${t}</b>${'<i></i>'.repeat(7)}</div>`).join('')}</div>`,
};

/* the pegs of a league slide sideways, so every team can be seen. Without Owl Carousel they can still be scrolled */
const PHONE = matchMedia('(max-width:1000px)'), CALM = matchMedia('(prefers-reduced-motion:reduce)');
const ARROW = d => `<svg class="ic" viewBox="0 0 24 24" aria-hidden="true"><path d="${d}"/></svg>`;
const slide = el => {
    const row = $('.lockers', el), jq = window.jQuery;
    if (!row || !jq || !jq.fn.owlCarousel) return;
    const more = row.children.length > 3, move = more && !CALM.matches;
    jq(row).owlCarousel({ items: 3, loop: more, nav: more, dots: false, mouseDrag: more, touchDrag: more, navText: [ARROW('M15 5l-7 7 7 7'), ARROW('M9 5l7 7-7 7')], smartSpeed: CALM.matches ? 0 : 600, autoplay: move, autoplayTimeout: 4000, autoplayHoverPause: true });
    if (!more) return;
    el.removeAttribute('aria-hidden'); el.setAttribute('role', 'group'); el.setAttribute('aria-label', 'Teams in your league');
    $$('.owl-nav button', row).forEach((b, i) => { b.removeAttribute('role'); b.setAttribute('aria-label', i ? 'Next teams' : 'Previous teams'); });
    $$('.cloned', row).forEach(copy => copy.setAttribute('aria-hidden', 'true'));
    /* it stops moving by itself as soon as someone uses it */
    ['click', 'focusin', 'touchstart'].forEach(e => row.addEventListener(e, () => jq(row).trigger('stop.owl.autoplay'), { passive: true }));
};
$$('[data-art]').forEach(el => { if (ART[el.dataset.art]) { el.innerHTML = ART[el.dataset.art](); slide(el); } });

/* ---------- dressing rooms ---------- */
const ROOMS = {
    /* one peg for every manager in the league: three rows on a big screen, one on a phone. Each slide is a column */
    league() {
        const teams = CLUB.teams.length ? CLUB.teams : [{ me: true, manager: 'You', shirt: CLUB.shirt, name: CLUB.name, number: CLUB.number }];
        const cells = teams.map(t => peg(t.me ? 'You' : t.manager, FLKit.team(t.shirt, { name: FLKit.word(t.name), num: t.number, big: true }), '', t.badge));
        const rows = PHONE.matches ? 1 : cells.length > 6 ? 3 : 2, page = rows * 3;
        while (cells.length % page) cells.push(peg('', FLKit.team(CLUB.shirt), 'free'));
        const columns = Array.from({ length: cells.length / rows }, (_, c) => cells.filter((_, i) => Math.floor(i / page) * 3 + i % 3 === c));
        return `<div class="sign"><div>${FLKit.escape(CLUB.league || 'Your league')}</div></div><div class="pegs lockers owl-carousel">${columns.map(c => `<div class="shelf">${c.join('')}</div>`).join('')}</div>`;
    },
    /* the shirt that is being designed */
    solo: () => `<div class="room solo"><div class="peg you"><div class="plate"><span data-club-badge>${badge(CLUB.badge)}</span><span data-club-name>${FLKit.escape(CLUB.name)}</span></div><div class="hang" data-club-shirt>${own()}</div></div>${BENCH}</div>`,
    /* the top of the home page */
    home: () => peg('Top Bin Town', FLKit.team('green-hoops', { name: 'Town', num: '4', big: true })) + `<div class="peg you"><div class="plate" data-club-name>${FLKit.escape(CLUB.name)}</div><div class="hang" data-club-shirt>${own()}</div></div>` + peg('Midfield Mavericks', FLKit.team('red-stripes', { name: 'Mavericks', num: '7', big: true }), 'far') + BENCH,
    /* on both sides of the sign-in door */
    left: () => peg(other(2).manager, their(2), 'x') + peg(other(0).manager, their(0)),
    right: () => peg(CLUB.name === 'Your club' ? '' : CLUB.name, own(), 'you') + peg(other(1).manager, their(1)) + BENCH,
};
$$('[data-room]').forEach(el => {
    if (el.dataset.room !== 'around') {
        const draw = () => { el.innerHTML = ROOMS[el.dataset.room](); slide(el); };
        draw();
        if (el.dataset.room === 'league') PHONE.addEventListener('change', draw);
        return;
    }
    el.insertAdjacentHTML('beforebegin', ROOMS.left()); el.insertAdjacentHTML('afterend', ROOMS.right());
});
$$('[data-shirt]').forEach(el => { el.innerHTML = FLKit.team(el.dataset.shirt, { name: el.dataset.name ? FLKit.word(el.dataset.name) : '', num: el.dataset.num || '', big: !!el.dataset.name }); });
$$('[data-club-kit]').forEach(el => { el.innerHTML = FLKit.club(el.dataset.clubKit, { name: el.dataset.name || '', num: el.dataset.num || '', big: true }); });

/* ---------- menus ---------- */
$$('.drop').forEach(drop => {
    const button = $('button', drop), pop = $('.pop', drop);
    const show = open => { pop.hidden = !open; button.setAttribute('aria-expanded', open); };
    button.addEventListener('click', () => show(pop.hidden));
    document.addEventListener('click', e => { if (!drop.contains(e.target)) show(false); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape' && !pop.hidden) { show(false); button.focus(); } });
});
$$('.subnav .wrap, .snav, .ab nav').forEach(row => { const on = $('[aria-current]', row); if (on) row.scrollLeft = on.getBoundingClientRect().left - row.getBoundingClientRect().left - 60; });

/* ---------- the shirt designer ---------- */
const maker = $('[data-designer]');
if (maker) {
    const input = $('[name=shirt]', maker), form = maker.closest('form'), name = $('[name=name]', form) || $('#name');
    /* a club made on the home page is still there when the visitor gets to the "Create your team" page */
    const KEEP = 'fl-new-club', fresh = maker.hasAttribute('data-new'), home = maker.hasAttribute('data-keep');
    if (fresh || home) {
        let saved = null;
        try { saved = JSON.parse(localStorage.getItem(KEEP)); } catch (e) { /* nothing saved */ }
        if (saved && SHIRTS.colours[String(saved.shirt).split('-')[0]]) { input.value = saved.shirt; if (name && saved.name) name.value = saved.name; }
        form.addEventListener('submit', () => { try { if (home) localStorage.setItem(KEEP, JSON.stringify({ shirt: input.value, name: name.value.trim() })); else localStorage.removeItem(KEEP); } catch (e) { /* private window */ } });
    }
    let [colour, pattern] = input.value.split('-');
    const paint = swing => {
        input.value = `${colour}-${pattern}`;
        const c = SHIRTS.colours[colour], strong = c.on === '#ffffff', root = document.documentElement.style;
        ['p', 's', 'deep', 'field', 'on'].forEach(k => root.setProperty('--' + k, c[k]));
        root.setProperty('--cta', strong ? '#ffffff' : c.deep); root.setProperty('--ctat', strong ? c.deep : '#ffffff');
        $$('[data-colour]', maker).forEach(b => b.setAttribute('aria-pressed', b.dataset.colour === colour));
        $$('[data-pattern]', maker).forEach(b => { b.setAttribute('aria-pressed', b.dataset.pattern === pattern); b.innerHTML = FLKit.team(`${colour}-${b.dataset.pattern}`); });
        const text = (name && name.value.trim()) || CLUB.name;
        $$('[data-club-name]').forEach(el => { el.textContent = text; });
        $$('[data-club-shirt]').forEach(el => {
            el.innerHTML = FLKit.team(input.value, { name: FLKit.word(text), num: CLUB.number, big: true });
            if (swing) { el.classList.remove('go'); void el.offsetWidth; el.classList.add('go'); }
        });
        document.dispatchEvent(new CustomEvent('fl:club', { detail: { shirt: input.value, name: text } }));
    };
    maker.addEventListener('click', e => {
        const c = e.target.closest('[data-colour]'), p = e.target.closest('[data-pattern]');
        if (c) colour = c.dataset.colour; else if (p) pattern = p.dataset.pattern; else return;
        paint(true);
    });
    if (name) name.addEventListener('input', () => paint(false));
    const crest = () => { const on = $('[name=crest_id]:checked', maker); $$('[data-club-badge]').forEach(el => { el.innerHTML = on ? badge($('img', on.parentNode).src) : ''; }); };
    maker.addEventListener('change', e => { if (e.target.name === 'crest_id') crest(); });
    if ($('[name=crest_id]:checked', maker)) crest();
    paint(false);
}

/* ---------- the pitch: the players of the page stand in a stadium in the club's colours ---------- */
const HEADS = (() => {
    let seed = 7; const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;
    const tone = ['var(--p)', 'var(--p)', 'var(--s)', 'var(--s)', '#fff'], skin = ['#f0c9a5', '#d9a47c', '#8a5a3c', '#5a3a28'];
    return Array.from({ length: 6 * 34 }, (_, i) => { const r = Math.floor(i / 34), x = (i % 34) * 10 + (r % 2 ? 5 : 0) + rnd() * 2; return `<g transform="translate(${x.toFixed(1)} ${r * 13 + 3})"><path d="M0 13V8q0-3 4-3t4 3v5Z" fill="${tone[Math.floor(rnd() * 5)]}"/><circle cx="4" cy="3" r="2.700" fill="${skin[Math.floor(rnd() * 4)]}"/></g>`; }).join('');
})();
function stadium(W, tall) {
    const phone = W < 700, k = phone ? .34 : .62, G = tall || (phone ? 540 : 590), S = phone ? 92 : 132, top = S + 26, H = top + G;
    const half = Math.min(W * (phone ? .49 : .47), 640), far = 1 / (1 + k), LINES = 'fill="none" stroke="#fff" stroke-opacity=".9"';
    const sc = v => 1 / (1 + k * v), P = (u, v) => [W / 2 + u * half * sc(v), top + 14 + (G - 14 - (phone ? 48 : 44)) * (sc(v) - far) / (1 - far)];
    const poly = pts => 'M' + pts.map(([u, v]) => P(u, v).map(n => n.toFixed(1)).join(',')).join('L');
    const ring = (cv, a0, a1, r = .24) => { const pts = []; for (let i = 0; i <= 40; i++) { const a = a0 + (a1 - a0) * i / 40; pts.push([Math.cos(a) * r, cv + Math.sin(a) * r * .62]); } return poly(pts); };
    const wide = W / half / far + .4, bands = 12;
    const stripes = Array.from({ length: bands + 3 }, (_, i) => { const a = (i - 1) / bands, b = i / bands; return `<path d="${poly([[-wide, a], [wide, a], [wide, b], [-wide, b]])}Z" fill="${i % 2 ? '#55ad5c' : '#4aa153'}"/>`; }).join('');
    const [gx, gy] = P(0, 1), g = phone ? 34 : 52, gh = g * .62, name = CLUB.name.toUpperCase(), ww = phone ? 210 : 300, words = 2 * Math.ceil(W / ww / 2) + 2;
    const aisle = Array.from({ length: 13 }, (_, i) => { const u = (i - 6) / 6; return `<path d="M${W / 2 + u * W * .62} ${S}L${W / 2 + u * W * .5} 22" stroke="#fff" stroke-opacity=".5" stroke-width="4"/>`; }).join('');
    const svg = `<svg width="${W}" height="${H}" viewBox="0 0 ${W} ${H}" aria-hidden="true">
<defs><pattern id="crowd" width="340" height="78" patternUnits="userSpaceOnUse"><rect width="340" height="78" fill="var(--deep)"/><rect width="340" height="78" fill="#1a1720" opacity=".18"/>${HEADS}</pattern>
<linearGradient id="roofsh" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#1a1720" stop-opacity=".62"/><stop offset=".7" stop-color="#1a1720" stop-opacity="0"/></linearGradient>
<linearGradient id="sun" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#fff" stop-opacity=".26"/><stop offset=".6" stop-color="#fff" stop-opacity="0"/></linearGradient></defs>
${stripes}<rect y="${top}" width="${W}" height="${G}" fill="url(#sun)"/>
<rect y="14" width="${W}" height="${S - 14}" fill="url(#crowd)"/>${aisle}
<rect y="${14 + (S - 14) * .47}" width="${W}" height="11" fill="#fff"/><rect y="${14 + (S - 14) * .47 + 11}" width="${W}" height="6" fill="#1a1720" opacity=".3"/>
<rect y="14" width="${W}" height="${S - 14}" fill="url(#roofsh)"/>
<path d="M0 0H${W}V20H0Z" fill="#fff"/><path d="M0 20H${W}V26H0Z" fill="var(--p)"/>${Array.from({ length: Math.ceil(W / 46) }, (_, i) => `<path d="M${i * 46} 20l23-20 23 20" fill="none" stroke="#1a1720" stroke-opacity=".18" stroke-width="2"/>`).join('')}
<rect y="${S}" width="${W}" height="28" fill="var(--p)"/><rect y="${S + 28}" width="${W}" height="7" fill="#1a1720" opacity=".28"/>
${Array.from({ length: words }, (_, i) => { const x = W / 2 + (i - (words - 1) / 2) * ww, odd = Math.abs(i - Math.floor((words - 1) / 2)) % 2; return `<rect x="${x - ww / 2 + 1}" y="${S}" width="${ww - 2}" height="28" fill="${odd ? '#fff' : 'var(--p)'}"/><text x="${x}" y="${S + 20}" text-anchor="middle" font-size="${phone ? 13 : 16}" class="kname" stroke="none" fill="${odd ? '#1a1720' : FLKit.luminance(css('--p')) > .42 ? '#1a1720' : '#fff'}">${odd ? 'FANTASY LEAGUE' : FLKit.escape(name.slice(0, 22))}</text>`; }).join('')}
<g ${LINES} stroke-width="${phone ? 2.5 : 3.5}"><path d="${poly([[-1, 0], [1, 0], [1, 1], [-1, 1]])}Z"/><path d="${poly([[-1, .5], [1, .5]])}"/><path d="${ring(.5, 0, 6.2832)}"/><path d="${poly([[-.46, 1], [-.46, .84], [.46, .84], [.46, 1]])}"/><path d="${poly([[-.2, 1], [-.2, .945], [.2, .945], [.2, 1]])}"/><path d="${poly([[-.46, 0], [-.46, .16], [.46, .16], [.46, 0]])}"/><path d="${poly([[-.2, 0], [-.2, .055], [.2, .055], [.2, 0]])}"/></g>
<g transform="translate(${gx} ${gy})"><path d="M${-g} 0V${-gh}H${g}V0" fill="#fff" fill-opacity=".18"/><path d="${Array.from({ length: 13 }, (_, i) => `M${-g + i * g / 6} 0V${-gh}`).join('')}${Array.from({ length: 5 }, (_, i) => `M${-g} ${-gh * i / 5}H${g}`).join('')}" stroke="#fff" stroke-opacity=".5" stroke-width="1"/><path d="M${-g} 0V${-gh}H${g}V0" fill="none" stroke="#fff" stroke-width="4"/></g>`;
    return { svg: svg + '</svg>', width: W, height: H, P: P, scale: sc, phone: phone };
}

function dress(area) {
    const image = $('.pitch-image', area), men = $('.pitch-players-standing', area);
    if (!image || !men) return;
    const W = area.clientWidth;
    /* on the auction and transfer pages the pitch grows with the squad */
    const fit = Math.max(1, Math.floor((W - 70) / 90)), lines = $$('.player-position-grid', men).reduce((n, row) => n + Math.max(1, Math.ceil($$('.player-position-col', row).length / fit)), 0);
    const tall = lines * 112 > 540 ? lines * 112 + 40 : 0, size = W + 'x' + tall;
    if (!W || (image.dataset.size === size && $('svg.stadium', image))) return;
    image.dataset.size = size;
    const s = stadium(W, tall);
    image.innerHTML = s.svg.replace('<svg ', '<svg class="stadium" ');
    area.style.setProperty('--high', s.height + 'px');
    /* where each row of players stands, and how big it looks from here */
    (s.phone ? [.11, .4, .65, .89] : [.07, .35, .62, .89]).forEach((v, i) => { area.style.setProperty('--y' + (i + 1), s.P(0, v)[1].toFixed(0) + 'px'); area.style.setProperty('--z' + (i + 1), s.scale(v).toFixed(3)); area.style.setProperty('--w' + (i + 1), (s.P(1, v)[0] - s.P(-1, v)[0]).toFixed(0) + 'px'); });
    area.style.setProperty('--sky', s.P(0, 1)[1].toFixed(0) + 'px');
    area.classList.toggle('is-small', s.phone);
}
/* a pitch on a closed tab has no size until the tab is opened, so watch each one */
const seen = new WeakSet(), watch = new ResizeObserver(list => list.forEach(e => dress(e.target)));
const pitches = () => $$('.pitch-area').forEach(area => { dress(area); if (!seen.has(area)) { seen.add(area); watch.observe(area); } });
if ($('.pitch-area') || $('#app, [id$="-page"], [id^="vue"]')) {
    let wait;
    const later = () => { cancelAnimationFrame(wait); wait = requestAnimationFrame(pitches); };
    new MutationObserver(later).observe($('main') || document.body, { childList: true, subtree: true });
    addEventListener('resize', later); later();
}

/* on the line-up page a player's figures are under the pitch */
document.addEventListener('click', e => {
    const data = $('#team-lineup-page .player-data');
    if (data && e.target.closest('#Squad .player-wrapper') && matchMedia('(min-width:992px)').matches) setTimeout(() => data.scrollIntoView({ behavior: matchMedia('(prefers-reduced-motion:reduce)').matches ? 'auto' : 'smooth', block: 'start' }), 120);
});
window.FLScene = { stadium: stadium, own: own, peg: peg, BENCH: BENCH };
})();
