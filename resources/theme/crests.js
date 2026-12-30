/*
 * Draws the ready-made crests a team can choose from, in the style of football club crests:
 * a shield or roundel with a double metal rim, a striped or divided field, and one heraldic emblem. No text.
 *
 *   node resources/theme/crests.js
 *
 * Every drawing is our own. Do not copy a real club: keep away from an emblem in the colours, stripes or frame of a club
 * that uses it (an owl on blue and white stripes, a bee in a round badge), and from royal crowns and state arms.
 *
 * It writes resources/theme/crests/{name}.svg. The site itself uses the png copies (500 x 500) in
 * database/seeds/crests. After changing a drawing, save it again as png under the same name.
 */
const fs = require('fs');
const path = require('path');

const ink = '#0c1020', navy = '#12214a', royal = '#1c4199', sky = '#86b6dd', claret = '#6d1530', red = '#b01c28', forest = '#0e4030', green = '#1a6a48', black = '#17181d', coal = '#2a2c34', white = '#f4f6f9', plum = '#40235f', violet = '#573482', teal = '#0f5563', deep = '#0a3d48', olive = '#474d26', steel = '#33506f', rust = '#a8481b';

/* Metals, light to dark. The light always comes from the left, so the right half of an emblem is one step darker */
const gold = ['#fdeebc', '#ebc968', '#c4973a', '#8a6420'];
const silver = ['#ffffff', '#e6ebf1', '#b4bfcc', '#76849a'];
const copper = ['#ffc592', '#e58336', '#b95c1d', '#7a3a10'];
const bronze = ['#e2bd92', '#b07f4f', '#805634', '#52341d'];
const slate = ['#c3cddb', '#8fa0b8', '#62748f', '#3c4a63'];

const SHIELDS = {
    classic: 'M62 64H438V252C438 358 358 422 250 466C142 422 62 358 62 252Z',
    crowned: 'M250 42C304 70 374 78 436 62V250C436 356 358 424 250 466C142 424 64 356 64 250V62C126 78 196 70 250 42Z',
    round: 'M64 62H436V268C436 374 354 454 250 454C146 454 64 374 64 268Z',
    peaked: 'M250 40L434 94V262C434 360 354 424 250 464C146 424 66 360 66 262V94Z',
    roundel: 'M250 44A206 206 0 1 1 249.900 44Z',
};

const list = (n, draw) => Array.from({ length: n }, (_, i) => draw(i)).join('');
const fill = (d, c, more = '') => `<path d="${d}" fill="${c}"${more}/>`;
const line = (d, c, w, more = '') => `<path d="${d}" fill="none" stroke="${c}" stroke-width="${w}" stroke-linecap="round" stroke-linejoin="round"${more}/>`;
const dot = (x, y, r, c) => `<circle cx="${x}" cy="${y}" r="${r}" fill="${c}"/>`;
const box = (x, y, w, h, c) => `<rect x="${x}" y="${y}" width="${w}" height="${h}" fill="${c}"/>`;
const flip = body => `<g transform="translate(500 0) scale(-1 1)">${body}</g>`;
/* the left half of a shape in one tone, its mirror image in another */
const pair = (d, left, right = left) => fill(d, left) + flip(fill(d, right));
const both = body => body + flip(body);
/* place an emblem, with a dark edge around it so it stands out on stripes */
const at = (size, body, y = 0, x = 0, edge = ink) => `<g transform="translate(${250 + x} ${250 + y}) scale(${size}) translate(-250 -250)">${edge ? `<g stroke="${edge}" stroke-width="${(16 / size).toFixed(1)}" stroke-linejoin="round">${body}</g>` : ''}${body}</g>`;

const star = (x, y, r, m = gold) => list(5, i => { const p = (a, q) => { const t = (a - 90) * Math.PI / 180; return `${(x + q * Math.cos(t)).toFixed(1)} ${(y + q * Math.sin(t)).toFixed(1)}`; }; const a = i * 72; return fill(`M${x} ${y}L${p(a - 36, r * .42)}L${p(a, r)}Z`, m[0]) + fill(`M${x} ${y}L${p(a + 36, r * .42)}L${p(a, r)}Z`, m[2]); });
const wave = (y, c, h, more = 0) => fill(`M-20 ${y}${list(7, i => `q20 ${i % 2 ? 0 : -0} 40 ${i % 2 ? 16 : -16}t40 ${i % 2 ? -16 : 16}`)}V${y + h}H-20Z`, c);
const wavy = (y, c, w) => line(`M-30 ${y}${list(8, i => `q35 ${i % 2 ? 26 : -26} 70 0`)}`, c, w);

/* Fields */
const pales = (a, b, n = 7) => box(0, 0, 500, 500, a) + list(n, i => i % 2 ? box(62 + i * 376 / n, 0, 376 / n, 500, b) : '');
const halves = (a, b) => box(0, 0, 250, 500, a) + box(250, 0, 250, 500, b);
const quarters = (a, b) => halves(a, b) + box(0, 246, 250, 300, b) + box(250, 246, 250, 300, a);
const sash = (a, b, c) => box(0, 0, 500, 500, a) + fill('M20 40L130 -20L500 400L390 480Z', b) + (c ? line('M4 48L396 494M120 -20L506 418', c, 7) : '');
const hoops = (a, b, h = 58) => box(0, 0, 500, 500, a) + list(4, i => box(0, 40 + h + i * h * 2, 500, h, b));
const plain = a => box(0, 0, 500, 500, a);
const chief = (c, m, y = 142) => box(0, 0, 500, y, c) + box(0, y - 4, 500, 9, m[1]);

function crest(shape, field, metal, rim, emblem) {
    const d = SHIELDS[shape];
    return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 500" width="500" height="500">
<defs><clipPath id="f"><path d="${d}"/></clipPath><linearGradient id="m" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="${metal[0]}"/><stop offset=".45" stop-color="${metal[1]}"/><stop offset="1" stop-color="${metal[2]}"/></linearGradient></defs>
<g clip-path="url(#f)">${field}<rect x="250" width="250" height="500" fill="#000" opacity=".13"/>${emblem}</g>
<g fill="none" stroke-linejoin="miter"><path d="${d}" stroke="${ink}" stroke-width="42"/><path d="${d}" stroke="url(#m)" stroke-width="30"/><path d="${d}" stroke="${rim}" stroke-width="12"/></g>
</svg>\n`;
}

/* a roundel with a ring in a second colour, like the ring that holds the name on a club badge */
const ring = (c, m, marks) => `<path d="M250 44A206 206 0 1 1 249.900 44ZM250 104A146 146 0 1 0 250.100 104Z" fill="${c}" fill-rule="evenodd"/><circle cx="250" cy="250" r="146" fill="none" stroke="${m[1]}" stroke-width="8"/>` + marks;
const around = (n, draw, from = 0) => list(n, i => `<g transform="rotate(${from + i * 360 / n} 250 250)">${draw(i)}</g>`);

/* Emblems. m: metal, k: the dark for eyes and noses */
const lion = (m, k) => pair('M250 92L214 80L198 106L158 100L152 140L112 154L122 196L88 230L114 262L96 306L132 326L134 370L176 374L196 414L250 438Z', m[2], m[3])
    + pair('M250 120L208 124L170 152L148 202L146 260L160 316L192 362L250 402Z', m[3], '#6b4a14') + pair('M172 176L156 146L188 142L204 160Z', m[1], m[2])
    + pair('M250 142L212 156L184 190L176 232L188 262L198 316L222 356L250 372Z', m[1], m[2]) + pair('M250 142L230 152L236 226L226 290L250 296Z', m[0], m[1])
    + pair('M180 206L236 236L230 256L186 236Z', k) + pair('M194 242L226 256L206 262Z', m[0]) + pair('M216 288L250 282V322L232 312Z', k)
    + pair('M216 296L232 316L250 326L246 344L212 350L200 318Z', m[0], m[1]) + pair('M250 326V346L214 356L222 364L250 358Z', k);
const wolf = (m, k) => pair('M156 74L212 158L250 148V432L214 400L196 364L148 352L166 322L116 306L146 268L124 236L148 200Z', m[2], m[3]) + pair('M168 112L204 168L174 196L160 176Z', k)
    + pair('M250 148L212 158L186 204L236 244L250 232Z', m[1], m[2]) + pair('M172 224L236 262L226 330L196 364L148 352L166 322L116 306L146 268L136 250Z', m[1], m[2]) + pair('M250 232L236 246L224 330L212 372L250 404Z', m[0], m[1])
    + pair('M180 234L234 262L226 276L194 268Z', k) + pair('M198 254L224 266L206 268Z', gold[1]) + pair('M224 362L250 356V398L234 386Z', k) + pair('M250 160L240 204L250 226Z', m[3]);
const fox = (m, k) => pair('M122 84L204 168L250 162V428L94 248Z', m[1], m[2]) + pair('M136 124L184 178L132 218Z', k) + pair('M94 248L202 278L250 428Z', silver[0], silver[2]) + pair('M250 162L222 176L230 286L238 398L250 428Z', m[0], m[1])
    + pair('M154 232L220 266L212 280L172 272Z', k) + pair('M226 384L250 378V428L238 414Z', k);
const bear = (m, k) => pair('M138 150C122 112 160 84 192 106L212 132L250 124V420L204 408L154 372L116 306L112 236L128 194Z', m[2], m[3]) + pair('M150 146C142 122 164 108 184 120L196 142L160 176Z', k)
    + pair('M250 148L200 166L158 214L150 286L176 352L214 390L250 398Z', m[1], m[2]) + pair('M250 148L224 158L230 238L250 250Z', m[0], m[1]) + pair('M164 218L234 246L226 264L184 252Z', k)
    + pair('M250 240L220 258L188 316L198 372L226 396L250 400Z', m[0], m[1]) + pair('M206 280L250 272V322L222 308Z', k) + pair('M250 322L245 344L206 352L218 368L250 360Z', k);
const bull = (m, k) => pair('M210 172C150 172 106 142 100 74C66 134 88 214 178 226Z', silver[0], silver[2]) + pair('M182 214L100 226L128 256L188 262Z', m[2], m[3])
    + pair('M250 146L206 162L180 214L188 272L210 332L204 376L226 410L250 416Z', m[2], m[3]) + pair('M250 146L216 164L228 216L250 240Z', m[3], k) + pair('M250 240L228 216L200 238L212 332L250 352Z', m[1], m[2])
    + pair('M186 230L230 256L222 268L196 260Z', k) + pair('M250 348L212 332L204 376L226 410L250 416Z', m[0], m[1]) + pair('M214 364L240 374L222 388Z', k);
const stag = (m, k) => pair('M230 220C212 178 150 172 126 112C124 96 126 82 120 60L146 98C166 140 214 150 244 206Z', m[0], m[2]) + pair('M154 146C128 142 100 120 86 84C112 112 138 118 168 126Z', m[0], m[2]) + pair('M190 174C162 180 130 170 104 144C136 156 162 156 190 154Z', m[0], m[2]) + pair('M200 160C190 128 196 98 216 74C212 104 216 134 228 174Z', m[0], m[2])
    + pair('M208 238L122 214L154 266L206 274Z', m[1], m[2]) + pair('M250 204L214 218L198 264L212 334L226 402L250 420Z', m[1], m[3]) + pair('M250 226L232 262L228 346L250 380Z', m[0], m[1]) + pair('M202 266L234 286L212 294Z', k) + pair('M226 382H250V420L234 410Z', k);
const owl = (m, k) => pair('M126 86L194 134L250 124V430L190 404L144 348L122 270L134 190Z', m[2], m[3]) + pair('M250 262L206 292L164 286L178 344L206 386L250 412Z', m[1], m[2])
    + pair('M148 190L206 180L246 240L210 286L158 270L142 228Z', m[0], m[1]) + both(dot(200, 232, 30, k) + dot(200, 232, 22, gold[1]) + dot(203, 232, 11, k)) + pair('M126 86L250 200V262L232 230L168 204L140 178Z', m[1], m[2])
    + pair('M250 238L228 262L250 322Z', gold[0], gold[2]) + both(line('M196 322L212 336L228 322M212 356L228 370L244 356', m[3], 9));
const elephant = (m, k) => pair('M200 132L128 104L74 152L70 238L108 308L168 322L194 272Z', m[2], m[3]) + pair('M184 158L132 138L98 170L96 232L124 282L166 294Z', m[3], k)
    + pair('M250 100L206 118L180 176L186 252L214 300L250 306Z', m[1], m[2]) + pair('M250 100L230 110L236 210L250 224Z', m[0], m[1]) + pair('M250 222L220 262L222 356L234 418L250 428Z', m[0], m[1])
    + both(line('M228 292H250M228 322H250M229 352H250M232 382H250', m[3], 6)) + pair('M208 296L176 334L180 392L200 420L200 356L218 330Z', silver[0], silver[1]) + pair('M188 208L230 228L204 240Z', k);
const cobra = (m, k) => pair('M250 88L204 94L146 124L104 186L112 252L160 300L200 330L194 380L174 420L206 408L216 446L238 416L250 452Z', m[2], m[3]) + pair('M250 132L196 128L148 154L124 196L134 240L178 280L220 312L214 384L206 408L238 416L250 440Z', m[1], m[2]) + pair('M144 190L188 166L196 196L160 214Z', m[3], '#5f4414')
    + pair('M250 190L222 200L214 262L226 312L224 392L250 420Z', m[0], m[1]) + both(line('M221 236H250M218 266H250M223 296H250M228 326H250M227 356H250M226 386H250', m[3], 6))
    + fill('M246 186H254V222L272 244L250 232L228 244L246 222Z', red) + pair('M250 66L214 78L194 118L208 168L230 194L250 198Z', m[0], m[1]) + pair('M250 66L236 72L240 150L250 158Z', silver[0], m[0]) + pair('M200 118L240 142L236 154L210 142Z', k);
const bee = (m, k) => pair('M210 190L152 126L80 134L62 184L106 226L190 226Z', silver[0], silver[2]) + pair('M204 226L138 236L98 284L124 318L182 298L212 250Z', silver[1], silver[3]) + both(line('M200 200L112 164M196 210L104 198M192 246L128 288', silver[3], 5) + fill('M244 112C236 84 214 68 186 70L190 80C210 80 226 92 234 116Z', m[2]))
    + pair('M250 106L224 118L218 146L250 160Z', m[2], m[3]) + pair('M250 152L212 164L200 204L222 234L250 240Z', m[1], m[2]) + pair('M250 236L212 246L194 296L210 352L250 424Z', m[1], m[2]) + pair('M250 268L202 274L195 300L250 298Z', k) + pair('M250 326L202 324L210 352L250 358Z', k) + pair('M250 384L228 384L250 424Z', k);
const horse = (m, k) => fill('M222 74L236 112C310 118 368 184 368 296C368 346 360 388 350 424H188C186 352 254 326 248 264L212 282L188 318L154 328L128 300L136 272L166 232L174 184L202 138Z', m[1])
    + fill('M222 74L236 112L292 126L280 146L332 172L310 186L356 232L330 238L368 296L338 296L364 356L334 346L350 424H286C318 330 306 226 232 158L208 142Z', m[2]) + fill('M236 112L292 126L280 146L332 172L310 186L356 232L330 238L368 296L338 296L364 356L334 346L350 424H322C340 310 316 204 236 140Z', m[3])
    + fill('M202 138L174 184L166 232L136 272L128 300L154 328L172 288L204 240L214 180Z', m[0]) + fill('M188 192L222 186L212 208L192 208Z', k) + fill('M142 290L156 286L150 302Z', k) + line('M150 322L186 292M248 264C262 240 260 214 248 196', m[3], 7);
const shark = (m, k) => fill('M56 236C112 178 178 156 244 156L286 72L322 166C356 178 380 194 400 212L462 136L440 236L470 318L396 268C356 300 316 316 270 322L238 404L206 324L150 306L128 292Z', m[2]) + fill('M56 236C112 178 178 156 244 156L322 166C240 178 150 200 56 236Z', m[1]) + fill('M286 72L322 166L292 160Z', m[3]) + fill('M462 136L440 236L470 318L424 240Z', m[3])
    + fill('M88 252L150 262C230 276 310 272 396 248L396 268C356 300 316 316 270 322L238 404L206 324L150 306L128 292L140 280Z', silver[0]) + fill('M150 306C230 312 320 300 396 252V268C356 300 316 316 270 322L238 404L206 324Z', silver[2])
    + fill('M84 250L160 250L148 276L116 290L104 270Z', k) + fill('M100 251L106 262L112 251ZM116 251L123 264L130 251ZM134 250L141 262L148 250ZM112 286L118 274L125 285ZM128 283L134 271L140 279Z', silver[0]) + line('M212 206C200 224 200 246 212 262M238 204C226 222 226 246 238 262M264 204C252 222 252 244 264 260', k, 9) + fill('M136 220L170 212L160 230Z', k);
function feather(x, y, tx, ty, w, a, b) { const l = Math.hypot(tx - x, ty - y), nx = -(ty - y) / l * w, ny = (tx - x) / l * w, mx = x + (tx - x) * .7, my = y + (ty - y) * .7, p = (u, v) => `${u.toFixed(1)} ${v.toFixed(1)}`; return fill(`M${p(x, y)}L${p(mx + nx, my + ny)}L${p(tx, ty)}Z`, a) + fill(`M${p(x, y)}L${p(mx - nx, my - ny)}L${p(tx, ty)}Z`, b); }
const eagle = (m, k) => { const wing = (a, b) => [[104, 128, 52, 196], [124, 130, 56, 244], [144, 136, 70, 288], [164, 146, 92, 326], [184, 158, 120, 354], [202, 174, 152, 372], [218, 194, 186, 378]].map(q => feather(...q, 13, a, b)).join('') + fill('M246 190C222 132 160 96 92 108L80 140C136 142 188 170 222 236Z', a) + line('M108 128C158 130 200 154 228 196', b, 7);
    return wing(m[1], m[2]) + flip(wing(m[2], m[3])) + list(5, i => feather(250, 300, 250 + (i - 2) * 34, 436 - Math.abs(i - 2) * 12, 12, i < 3 ? m[1] : m[2], i < 2 ? m[2] : m[3])) + pair('M250 150L214 176L208 244L228 318L250 348Z', m[1], m[2]) + both(line('M224 214L236 226L250 214M224 246L236 258L250 246M230 278L240 288L250 278', m[3], 6))
        + fill('M274 172C290 142 284 96 248 90C226 86 208 98 202 112L176 122L170 146L190 138L206 146C218 150 222 160 220 176Z', m[0]) + fill('M202 112L176 122L170 146L190 138L206 140Z', copper[1]) + fill('M216 112L236 114L224 124Z', k); };

const anchor = m => `<path d="M250 58A42 42 0 1 1 249.900 58ZM250 80A20 20 0 1 0 250.100 80Z" fill="${m[1]}" fill-rule="evenodd"/>` + pair('M250 136H232V170H160V196H232V372C182 366 150 330 142 286L172 296L118 222L86 312L112 302C122 376 180 420 250 440Z', m[1], m[2]) + both(dot(158, 183, 20, m[0])) + pair('M250 136H242V430H250Z', m[0], m[1]);
const bolt = m => fill('M318 52L122 272H226L176 450L382 208H270Z', m[1]) + fill('M318 52L122 272H226L250 216Z', m[0]) + fill('M270 208H382L176 450L236 262Z', m[2]);
const tower = (x, y, w, bottom, m, k) => { const u = w / 5, d = side => `M${x} ${y}H${x + side * w / 2}`; return fill(`M${x - w / 2} ${bottom}V${y}h${u}v${u}h${u}v${-u}h${u}v${u}h${u}v${-u}h${u}V${bottom}Z`, m[1]) + fill(`M${x} ${bottom}V${y}h${u / 2}v${u}h${u}v${-u}h${u}V${bottom}Z`, m[2]) + box(x - w / 2, y + u * 1.9, w, u * .42, m[3]); };
const castle = (m, k) => box(120, 250, 260, 170, m[2]) + tower(250, 96, 110, 420, m, k) + tower(138, 196, 84, 420, m, k) + tower(362, 196, 84, 420, m, k) + fill('M212 420V346A38 38 0 0 1 288 346V420Z', k) + both(line('M232 420V322', m[3], 5)) + line('M250 420V310M214 350H286M214 384H286', m[3], 5) + ['M242 222V190A8 8 0 0 1 258 190V222Z', 'M130 292V264A8 8 0 0 1 146 264V292Z', 'M354 292V264A8 8 0 0 1 370 264V292Z'].map(d => fill(d, k)).join('') + fill('M250 96V34', k) + line('M250 92V38', m[1], 7) + fill('M253 36L306 50L253 66Z', red);
const compass = (m, k) => `<circle cx="250" cy="250" r="118" fill="none" stroke="${m[2]}" stroke-width="12"/>` + list(4, i => `<g transform="rotate(${45 + i * 90} 250 250)">${fill('M250 126L250 250L226 226Z', m[1]) + fill('M250 126L250 250L274 226Z', m[3])}</g>`) + list(4, i => `<g transform="rotate(${i * 90} 250 250)">${fill('M250 56V250L218 218Z', m[0]) + fill('M250 56V250L282 218Z', m[2])}</g>`) + dot(250, 250, 22, k) + dot(250, 250, 12, m[1]);
const crown = (m, k) => pair('M112 140C100 158 100 174 108 188C94 178 76 186 80 204C84 218 98 220 108 212L122 262L138 252L128 204C140 206 150 196 146 184C142 170 126 170 118 184C122 170 122 156 112 140Z', m[0], m[2]) + pair('M250 236C228 262 214 262 200 250C176 268 150 262 120 214L142 340H250Z', m[1], m[2]) + pair('M250 86C236 108 236 126 244 142C230 128 208 132 208 152C208 170 226 176 240 168L232 240H250Z', m[0], m[2])
    + both(line('M180 252V196', m[2], 9) + dot(180, 186, 15, silver[1])) + pair('M250 326C210 326 172 330 140 340L148 398C176 388 212 384 250 384Z', m[1], m[2]) + pair('M250 332C210 332 172 336 141 346L143 356C172 346 212 342 250 342Z', m[0], m[1]) + both(fill('M206 350L220 366L206 382L192 366Z', teal) + dot(168, 372, 8, silver[0])) + fill('M250 344L268 364L250 384L232 364Z', '#7f121c');
const torch = (m, k) => pair('M250 58C262 96 204 128 206 176C186 168 180 146 186 122C152 152 140 196 158 234C172 262 208 274 250 274Z', '#f2a531', '#d9701f') + pair('M250 130C250 160 214 176 212 212C212 246 232 264 250 266Z', '#fde38c', '#f6bd45')
    + pair('M250 266H170L180 298H250Z', m[0], m[2]) + pair('M250 298H190L212 330H250Z', m[2], m[3]) + pair('M250 330H222L236 452H250Z', m[1], m[2]) + both(line('M226 352H250M230 384H250M233 416H250', m[3], 6));
const laurel = (m, r = 168) => both(list(7, i => { const a = (200 + i * 20) * Math.PI / 180 - Math.PI / 2 + .35, x = 250 + r * Math.cos(a + 1.9), y = 250 + r * Math.sin(a + 1.9), t = (a + 1.9) * 180 / Math.PI; return `<g transform="translate(${x.toFixed(1)} ${y.toFixed(1)}) rotate(${(t + 12).toFixed(0)})">${fill('M0 26C-20 8 -18 -16 0 -34Z', m[0]) + fill('M0 26C20 8 18 -16 0 -34Z', m[2])}</g>`; }));
const key = (m, turn) => `<g transform="rotate(${turn} 250 250)"><path d="M250 52A28 28 0 0 1 276 92A28 28 0 0 1 272 144A32 32 0 0 1 228 144A28 28 0 0 1 224 92A28 28 0 0 1 250 52ZM250 74A12 12 0 1 0 250.100 74ZM232 110A11 11 0 1 0 232.100 110ZM268 110A11 11 0 1 0 268.100 110Z" fill="${m[1]}" fill-rule="evenodd"/>${box(230, 150, 40, 12, m[0]) + box(240, 158, 20, 278, m[1]) + box(250, 158, 10, 278, m[2]) + fill('M260 340H310V364H292V376H310V424H290V402H276V424H260Z', m[1])}</g>`;
const lighthouse = (m, k) => both(fill('M228 134L40 74V186Z', gold[0], ' opacity=".55"')) + pair('M250 176H222L204 400H250Z', silver[0], silver[2]) + pair('M250 226H218L213 280H250Z', red, '#7f121c') + pair('M250 330H209L205 384H250Z', red, '#7f121c') + pair('M250 162H206V180H250Z', m[1], m[3]) + pair('M250 112H224V162H250Z', gold[0], gold[1]) + both(line('M236 114V160', k, 5)) + pair('M250 62L212 114H250Z', m[1], m[3]) + pair('M250 396H176L156 426H250Z', slate[2], slate[3]);
const crescent = m => fill('M296 84A172 172 0 1 0 414 326A138 138 0 1 1 296 84Z', m[1]) + fill('M296 84A172 172 0 0 0 130 344A172 172 0 0 1 270 98Z', m[0]) + fill('M414 326A172 172 0 0 1 150 360A172 172 0 0 0 398 334Z', m[2]);
const peaks = (m, k) => fill('M330 152L470 420H210Z', slate[2]) + fill('M330 152L470 420H346L318 300Z', slate[3]) + fill('M330 152L366 221L342 214L326 236L306 208L298 218Z', silver[1]) + fill('M198 92L30 420H380Z', slate[1]) + fill('M198 92L380 420H232L254 300L212 214Z', slate[2]) + fill('M198 92L146 194L168 184L186 214L206 190L228 220L240 196L258 200Z', silver[0]) + fill('M198 92L212 196L228 220L240 196L258 200Z', silver[2]);
const pine = m => box(236, 380, 28, 52, m[3]) + ['M250 62L196 156H222L170 236H204L142 322H186L116 398H250Z'].map(d => pair(d, m[0], m[2])).join('') + both(fill('M250 156H222L212 172H250ZM250 236H204L193 252H250ZM250 322H186L172 338H250Z', m[2], ' opacity=".55"'));
const rose = (m, p) => around(5, () => fill('M250 58L228 118H272Z', green) + fill('M250 58L250 118H272Z', '#0f4a31'), 36) + around(5, () => fill('M250 232C190 214 170 152 196 116C216 92 238 96 250 110C262 96 284 92 304 116C330 152 310 214 250 232Z', p[1]) + fill('M250 232C250 190 250 150 250 110C262 96 284 92 304 116C330 152 310 214 250 232Z', p[2])) + around(5, () => fill('M250 240C214 230 202 192 216 172C228 158 242 160 250 168C258 160 272 158 284 172C298 192 286 230 250 240Z', silver[0]) + fill('M250 240V168C258 160 272 158 284 172C298 192 286 230 250 240Z', silver[2])) + dot(250, 250, 34, m[2]) + dot(247, 247, 28, m[1]) + list(7, i => { const a = i * 60 * Math.PI / 180; return i < 6 ? dot(+(248 + 15 * Math.cos(a)).toFixed(1), +(248 + 15 * Math.sin(a)).toFixed(1), 4.500, m[3]) : dot(248, 248, 4.500, m[3]); });
const sun = (m, k) => around(16, i => i % 2 ? fill('M250 74C262 100 238 118 250 142C262 160 258 168 262 180H238C244 160 234 150 240 126C244 106 240 96 250 74Z', m[2]) : fill('M250 50L250 180H230Z', m[0]) + fill('M250 50L250 180H270Z', m[2])) + dot(250, 250, 84, m[3]) + dot(250, 250, 74, m[1]) + `<path d="M250 176A74 74 0 0 1 250 324Z" fill="${m[2]}"/>`;
const trident = (m, k) => pair('M250 46L226 104L240 100V262H214C178 262 160 236 160 196V150L176 158L148 88L120 158L138 150V200C138 254 168 288 214 288H238V456H250Z', m[0], m[2]) + pair('M250 268H222V304H250Z', m[1], m[3]) + pair('M250 46L240 100V262H250Z', m[1], m[2]);
const bridge = (m, k) => { const sag = (x, a, b) => a + (b - a) * x; return both(line('M42 262Q108 244 158 116', m[2], 9)) + line('M158 116Q250 330 342 116', m[1], 9) + list(9, i => { const x = 176 + i * 18.500, t = (x - 158) / 184, y = 116 + 428 * t * (1 - t); return line(`M${x} ${y.toFixed(0)}V288`, m[2], 4); }) + both(list(4, i => { const x = 66 + i * 22; return line(`M${x} ${(262 - i * i * 11 - i * 4).toFixed(0)}V288`, m[2], 4); }))
    + [158, 342].map(x => fill(`M${x - 17} 396V96L${x} 78L${x + 17} 96V396Z`, m[0]) + fill(`M${x} 78L${x + 17} 96V396H${x}Z`, m[2]) + fill(`M${x - 7} 240V150A7 7 0 0 1 ${x + 7} 150V240Z`, k)).join('') + box(20, 282, 460, 20, m[1]) + box(20, 302, 460, 8, m[3]); };
const lozenge = (x, y, r, m) => fill(`M${x} ${y - r}L${x + r * .7} ${y}L${x} ${y + r}L${x - r * .7} ${y}Z`, m[1]) + fill(`M${x} ${y - r}L${x + r * .7} ${y}L${x} ${y + r}Z`, m[2]);
const chevrons = m => [0, 1, 2].map(i => fill(`M40 ${318 + i * 84}L250 ${156 + i * 84}V${206 + i * 84}L40 ${368 + i * 84}Z`, m[0]) + fill(`M460 ${318 + i * 84}L250 ${156 + i * 84}V${206 + i * 84}L460 ${368 + i * 84}Z`, m[2])).join('');
const spark = (x, y, r, m) => fill(`M${x} ${y - r}L${x + r * .24} ${y - r * .24}L${x + r} ${y}L${x + r * .24} ${y + r * .24}L${x} ${y + r}L${x - r * .24} ${y + r * .24}L${x - r} ${y}L${x - r * .24} ${y - r * .24}Z`, m[1]);
const comb = (a, b) => plain(a) + list(8, r => list(6, c => { const x = 40 + c * 87 + (r % 2 ? 43.500 : 0), y = 50 + r * 75; return `<path d="M${x} ${y - 46}L${x + 40} ${y - 23}V${y + 23}L${x} ${y + 46}L${x - 40} ${y + 23}V${y - 23}Z" fill="${b}"/>`; }));
const studs = (n, m, from = 0) => around(n, () => fill('M250 62L260 74L250 86L240 74Z', m[1]), from);
const sea = (a, b, y = 330) => box(0, y, 500, 200, a) + wavy(y, b, 16) + wavy(y + 42, b, 12) + wavy(y + 80, b, 12);

const CRESTS = {
    lion: crest('crowned', pales(black, coal), gold, black, at(.8, lion(gold, ink), -4)),
    eagle: crest('classic', halves(plum, violet), gold, plum, at(.84, eagle(gold, ink), -2)),
    wolf: crest('peaked', halves(deep, teal), silver, deep, at(.82, wolf(silver, ink))),
    fox: crest('round', pales(forest, green, 5), gold, forest, at(.8, fox(copper, ink), -2)),
    bear: crest('classic', quarters(claret, '#54102a'), gold, claret, at(.84, bear(bronze, ink), -18)),
    bull: crest('round', sash(olive, black, gold[2]), gold, black, at(.84, bull(bronze, ink), 4)),
    stag: crest('crowned', halves(navy, steel), silver, navy, at(.82, stag(silver, ink), 6)),
    owl: crest('peaked', halves(rust, '#c05a24'), gold, black, at(.8, owl(bronze, ink), 4)),
    elephant: crest('classic', quarters(royal, navy), gold, navy, at(.82, elephant(slate, ink), -14)),
    snake: crest('crowned', pales(black, forest, 5), gold, forest, at(.78, cobra(gold, ink), -2)),
    bee: crest('peaked', comb(navy, '#1b2f63'), gold, navy, at(.82, bee(gold, ink), 0)),
    horse: crest('round', pales(claret, '#80203c', 5), gold, claret, at(.82, horse(gold, ink), -2, -4)),
    shark: crest('classic', plain(gold[1]) + sea(navy, silver[1], 336), silver, navy, at(.7, shark(slate, ink), -16)),
    anchor: crest('round', plain(navy), gold, navy, at(.8, anchor(gold), -2)),
    bolt: crest('peaked', halves(claret, '#8a2342'), gold, claret, at(.84, bolt(gold), 2)),
    bridge: crest('classic', plain(steel) + sea(navy, sky, 350), silver, navy, at(.86, bridge(silver, ink), -10)),
    castle: crest('crowned', plain(rust), gold, black, at(.76, castle(slate, ink), 4)),
    climb: crest('round', plain(navy), silver, steel, at(.9, chevrons(silver), 4) + star(250, 126, 34, gold)),
    compass: crest('roundel', plain(navy) + ring(claret, gold, studs(4, gold, 45)), gold, navy, at(.84, compass(gold, ink))),
    crown: crest('classic', quarters(red, claret), gold, claret, at(.88, crown(gold, ink), -8)),
    flame: crest('peaked', plain(black), gold, red, at(.86, torch(gold, ink), 0)),
    star: crest('crowned', quarters(steel, navy), gold, navy, at(1, star(250, 256, 142, gold), -8)),
    keys: crest('round', halves(deep, teal), gold, deep, at(.82, key(gold, 40) + key(gold, -40), -4)),
    lighthouse: crest('peaked', plain(navy) + sea(royal, sky, 392), silver, red, at(.92, lighthouse(gold, ink), 6)),
    moon: crest('roundel', plain(plum) + ring(black, silver, studs(12, silver)), silver, black, at(.54, crescent(silver), 0, -12) + spark(306, 200, 28, silver) + spark(282, 262, 17, silver) + spark(330, 262, 13, silver)),
    peaks: crest('classic', plain(sky) + box(0, 366, 500, 140, forest), silver, forest, at(.86, peaks(silver, ink), -4)),
    pine: crest('peaked', halves(white, silver[1]), gold, forest, at(.84, pine(['#2f8a61', '#1a6a48', '#0e4030', '#6b4a2a']), 6)),
    rose: crest('round', halves(plum, violet), gold, plum, at(.84, rose(gold, ['', '#e2a0b0', '#b8607a']), -6)),
    sunrise: crest('round', plain(steel), gold, navy, at(.94, sun(gold, ink), 66) + sea(navy, gold[1], 318)),
    tide: crest('classic', plain(white) + list(5, i => wavy(196 + i * 56, i % 2 ? '#5fa7ad' : teal, 28)) + chief(deep, silver, 156) + lozenge(250, 112, 26, silver) + lozenge(176, 112, 20, silver) + lozenge(324, 112, 20, silver), silver, deep, ''),
    trident: crest('crowned', hoops(black, coal), silver, teal, at(.84, trident(silver, ink), 0)),
};
const OUT = process.argv[2] || path.join(__dirname, 'crests');
fs.mkdirSync(OUT, { recursive: true });
Object.entries(CRESTS).forEach(([name, svg]) => fs.writeFileSync(path.join(OUT, `${name}.svg`), svg));
console.log(`${Object.keys(CRESTS).length} crests`);
