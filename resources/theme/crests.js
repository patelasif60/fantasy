/*
 * Draws the ready-made crests a team can choose from: flat shapes, two or three colours, no text.
 *
 *   node resources/theme/crests.js
 *
 * It writes resources/theme/crests/{name}.svg. The site itself uses the png copies (500 x 500) in
 * database/seeds/crests. After changing a drawing, save it again as png under the same name.
 */
const fs = require('fs');
const path = require('path');

const night = '#14162e', ink = '#1a1720', white = '#ffffff', cream = '#fff4e0', coral = '#ff6b57', orange = '#ff7a2f', sun = '#ffc42e', lime = '#c9f24e', mint = '#8de8c5',
    forest = '#0d4a3a', green = '#14a06f', sky = '#8ccbf2', blue = '#2b50f0', deep = '#1b2f9e', lilac = '#c3b1ff', violet = '#5b33c9', pink = '#ff9fc2', claret = '#7b1e3b', sand = '#ecd3a6', red = '#e0263f', steel = '#aab4cf';

const SHAPES = {
    cup: 'M76 50H424V274A174 174 0 0 1 76 274Z',
    arch: 'M76 226A174 174 0 0 1 424 226V446H76Z',
    circle: 'M250 40A210 210 0 1 1 249.900 40Z',
    hex: 'M250 42L430 146V354L250 458L70 354V146Z',
    pill: 'M112 188A138 138 0 0 1 388 188V312A138 138 0 0 1 112 312Z',
    tile: 'M130 62H370A68 68 0 0 1 438 130V370A68 68 0 0 1 370 438H130A68 68 0 0 1 62 370V130A68 68 0 0 1 130 62Z',
    leaf: 'M70 70H280A150 150 0 0 1 430 220V430H220A150 150 0 0 1 70 280Z',
    blade: 'M76 50H424V312L250 456L76 312Z',
    gem: 'M250 34L466 250L250 466L34 250Z',
};

const mirror = body => `<g>${body}</g><g transform="translate(500 0) scale(-1 1)">${body}</g>`;
const many = (n, draw) => Array.from({ length: n }, (_, i) => draw(i)).join('');
const fill = (d, c, more = '') => `<path d="${d}" fill="${c}"${more}/>`;
const line = (d, c, w, more = '') => `<path d="${d}" fill="none" stroke="${c}" stroke-width="${w}" stroke-linecap="round" stroke-linejoin="round"${more}/>`;
const dot = (x, y, r, c) => `<circle cx="${x}" cy="${y}" r="${r}" fill="${c}"/>`;
const at = (size, body, x = 0, y = 0) => `<g transform="translate(${250 + x} ${250 + y}) scale(${size}) translate(-250 -250)">${body}</g>`;

/* rim: the outer colour; field: the colour inside. inside is cut to the field; over may cross the rim */
function crest(shape, rim, field, inside, over = '') {
    const d = SHAPES[shape];
    return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 500 500" width="500" height="500">
<defs><clipPath id="f"><path d="${d}" transform="translate(250 250) scale(.9) translate(-250 -250)"/></clipPath></defs>
<path d="${d}" fill="${rim}" stroke="${rim}" stroke-width="34" stroke-linejoin="round"/>
<g clip-path="url(#f)"><rect width="500" height="500" fill="${field}"/>${inside}</g>${over}
</svg>\n`;
}

const waves = (y, c, w = 24, shift = 0) => line(`M${-60 + shift} ${y}${many(9, i => `q36 ${i % 2 ? 34 : -34} 72 0`)}`, c, w);
const spark = (x, y, r, c) => fill(`M${x} ${y - r}Q${x} ${y} ${x + r} ${y}Q${x} ${y} ${x} ${y + r}Q${x} ${y} ${x - r} ${y}Q${x} ${y} ${x} ${y - r}Z`, c);

const CRESTS = {
    fox: crest('blade', night, night, at(1.02, fill('M112 104L196 190H304L388 104L402 262L250 410L98 262Z', orange) + mirror(fill('M98 262L212 278L250 410Z', white) + fill('M134 148L176 192L126 226Z', night) + fill('M160 246L220 274L178 284Z', night)) + fill('M220 381H280L250 410Z', night), 0, -14)),
    wolf: crest('hex', lilac, violet, at(.98, fill('M150 84L212 178H288L350 84L376 236L412 300L364 300L380 350L322 340L250 424L178 340L120 350L136 300L88 300L124 236Z', night) + mirror(fill('M164 128L198 182L146 208Z', lilac) + fill('M178 340L198 268L250 306V424Z', white) + fill('M160 236L226 268L184 280Z', lime)) + fill('M250 190L268 292L250 312L232 292Z', lilac) + fill('M224 376H276L250 408Z', night), 0, -4)),
    owl: crest('pill', sand, forest, at(.92, fill('M136 112C186 150 314 150 364 112V300A114 114 0 0 1 136 300Z', sand) + mirror(dot(194, 214, 58, white) + dot(202, 218, 28, forest) + dot(212, 208, 9, white)) + fill('M226 244H274L250 300Z', orange) + line('M196 332L223 354L250 332L277 354L304 332M223 382L250 402L277 382', forest, 13))),
    bull: crest('cup', red, red, at(1.04, mirror(fill('M118 96C112 168 150 196 206 190V244C124 254 52 200 72 92Z', white) + fill('M164 226L84 236L156 288Z', ink)) + fill('M178 186H322L350 262L306 330V392A56 44 0 0 1 194 392V330L150 262Z', ink) + mirror(fill('M182 258L228 282L188 290Z', sun) + dot(226, 374, 11, ink)) + `<ellipse cx="250" cy="376" rx="66" ry="42" fill="${white}"/>` + mirror(dot(226, 370, 11, ink)) + line('M224 402A28 28 0 1 0 276 402', sun, 13), 0, -14)),
    stag: crest('arch', forest, mint, at(1.02, mirror(line('M222 236C206 176 146 178 132 92M168 172C128 172 104 146 96 110M200 200C186 146 206 118 194 76', forest, 19) + fill('M200 238L118 222L182 290Z', forest)) + fill('M202 226H298L320 286L278 404H222L180 286Z', forest) + fill('M250 250L276 404H224Z', green) + mirror(dot(214, 288, 10, mint)) + fill('M222 378H278L266 408H234Z', ink), 0, 8)),
    shark: crest('circle', night, sky, dot(160, 156, 48, sun) + fill('M112 350C146 214 232 128 356 104C308 184 316 274 372 350Z', night) + fill('M244 350C246 246 286 160 356 104C308 184 316 274 372 350Z', deep) + `<rect y="340" width="500" height="200" fill="${blue}"/>` + waves(340, white, 20) + waves(396, sky, 16, 36)),
    whale: crest('tile', blue, blue, fill('M250 424C236 296 214 236 108 206C64 192 58 132 76 112C142 146 222 128 250 196C278 128 358 146 424 112C442 132 436 192 392 206C286 236 264 296 250 424Z', white) + fill('M250 196C278 128 358 146 424 112C442 132 436 192 392 206C286 236 264 296 250 424Z', sky) + `<rect y="352" width="500" height="150" fill="${deep}"/>` + waves(352, mint, 20)),
    bear: crest('leaf', coral, cream, at(1, mirror(dot(158, 158, 52, claret) + dot(158, 158, 26, coral)) + fill('M250 128C346 128 390 196 390 264C390 350 332 398 250 398C168 398 110 350 110 264C110 196 154 128 250 128Z', claret) + `<ellipse cx="250" cy="318" rx="80" ry="62" fill="${cream}"/>` + mirror(dot(192, 238, 14, cream)) + fill('M216 284H284Q282 324 250 326Q218 324 216 284Z', ink) + line('M250 322V346M220 350Q236 362 250 346Q264 362 280 350', ink, 9), 0, 2)),
    bee: crest('hex', sun, night, at(1.04, mirror(`<ellipse cx="164" cy="206" rx="88" ry="42" transform="rotate(28 164 206)" fill="${white}"/><ellipse cx="180" cy="272" rx="62" ry="28" transform="rotate(-14 180 272)" fill="${sky}"/>` + line('M236 122C230 98 214 90 200 88', sun, 11)) + dot(250, 150, 38, sun) + `<clipPath id="b"><path d="M250 178C300 178 318 232 314 288C310 344 280 386 250 412C220 386 190 344 186 288C182 232 200 178 250 178Z"/></clipPath><g clip-path="url(#b)"><rect x="170" y="170" width="160" height="250" fill="${sun}"/>${many(3, i => `<rect x="170" y="${222 + i * 58}" width="160" height="30" fill="${night}"/>`)}</g>`)),
    octopus: crest('circle', violet, pink, at(1, mirror(line('M170 246C170 326 88 296 92 350A30 30 0 0 0 146 366', violet, 33) + line('M204 256C204 350 150 350 156 400A28 28 0 0 0 208 412', violet, 33) + line('M234 262V400', violet, 30)) + fill('M250 78A108 108 0 0 1 358 186V240A50 50 0 0 1 308 290H192A50 50 0 0 1 142 240V186A108 108 0 0 1 250 78Z', violet) + mirror(dot(206, 208, 29, white) + dot(213, 212, 14, night)) + line('M228 256Q250 272 272 256', pink, 10), 0, 6)),
    snake: crest('blade', forest, lime, at(1, line('M318 128H214A62 62 0 0 0 214 252H290A60 60 0 0 1 290 372H172', forest, 58) + line('M318 128H214A62 62 0 0 0 214 252H290A60 60 0 0 1 290 372H172', green, 58, ' style="stroke-linecap:butt;stroke-dasharray:20 34"') + fill('M296 92H344A40 40 0 0 1 344 164H296Z', forest) + line('M386 128H414M414 128L432 114M414 128L432 142', red, 9) + dot(346, 116, 9, lime), -30, -10)),
    hare: crest('arch', orange, orange, at(1, mirror(`<rect x="170" y="62" width="62" height="190" rx="31" fill="${white}" transform="rotate(-9 200 240)"/><rect x="188" y="92" width="26" height="130" rx="13" fill="${pink}" transform="rotate(-9 200 240)"/>`) + fill('M250 212C330 212 366 264 366 322C366 390 316 430 250 430C184 430 134 390 134 322C134 264 170 212 250 212Z', white) + mirror(dot(196, 310, 16, ink) + line('M160 366L206 360M166 394L208 376', orange, 8)) + fill('M226 342H274L250 370Z', coral) + line('M250 368V388', ink, 9), 0, 14)),
    elephant: crest('tile', night, steel, at(1.02, mirror(fill('M206 128C132 86 58 134 64 226C68 302 130 330 190 302Z', night) + fill('M194 168C146 142 102 172 106 230C108 274 146 290 186 272Z', violet)) + fill('M172 130H328V290A78 60 0 0 1 172 290Z', night) + mirror(fill('M180 306C176 356 196 384 226 392C208 362 214 330 216 306Z', white) + dot(206, 218, 12, white)) + line('M250 270V374A34 34 0 0 0 318 382', night, 56) + line('M228 322H272M228 352H272', steel, 8), 0, 8)),
    tide: crest('circle', deep, white, many(5, r => many(6, i => { const x = (i - .5) * 100 + (r % 2 ? 50 : 0) - 0, y = 110 + r * 72; return [[70, deep], [54, white], [38, blue], [22, mint]].map(([q, c]) => dot(x, y + 70, q, c)).join(''); }))),
    peaks: crest('leaf', night, coral, dot(338, 158, 50, sun) + fill('M-10 430L176 158L268 292L338 206L510 430V500H-10Z', night) + fill('M176 158L268 292L310 430H200Z', violet) + fill('M338 206L510 430H400Z', violet) + fill('M176 158L222 226L198 244L176 218L152 246L128 228Z', white) + fill('M338 206L374 254L346 262L330 246L306 246Z', white)),
    sunrise: crest('cup', orange, claret, many(11, i => fill('M250 312L226 24H274Z', i % 2 ? orange : sun, ` transform="rotate(${(i - 5) * 18} 250 312)"`)) + dot(250, 312, 92, cream) + `<rect y="312" width="500" height="200" fill="${claret}"/>` + many(4, i => `<rect x="${108 + i * 32}" y="${330 + i * 28}" width="${284 - i * 64}" height="${15 - i}" rx="7" fill="${[sun, orange, coral, sun][i]}"/>`)),
    bolt: crest('hex', lime, ink, at(1.08, fill('M304 58L128 280H232L196 442L374 210H266Z', lime) + fill('M266 210H374L196 442L232 280Z', green))),
    moon: crest('pill', night, night, at(.94, fill('M284 86A166 166 0 1 0 398 330A136 136 0 1 1 284 86Z', cream, ' transform="rotate(-14 250 250)"') + spark(292, 208, 40, sun) + spark(342, 124, 22, lilac) + spark(338, 288, 18, lilac), -10, 0)),
    flame: crest('circle', ink, ink, at(1.02, fill('M262 54C286 146 386 184 386 304A136 136 0 0 1 114 304C114 232 160 204 170 140C206 164 216 196 214 226C254 184 272 122 262 54Z', red) + fill('M262 172C282 232 342 256 342 326A92 92 0 0 1 158 326C158 276 190 262 200 224C222 238 228 254 228 270C252 246 266 212 262 172Z', orange) + fill('M254 280C262 312 298 322 298 360A48 48 0 0 1 202 360C202 328 246 318 254 280Z', sun), 0, 0)),
    pine: crest('arch', sand, forest, dot(250, 232, 142, sand) + ['M250 74L342 200H158Z', 'M250 146L366 294H134Z', 'M250 226L390 388H110Z'].map((d, i) => fill(d, i % 2 ? green : forest) + fill(d.replace(/H\d+Z/, 'H250Z'), i % 2 ? '#0e8059' : '#093528')).join('') + `<rect x="230" y="386" width="40" height="80" fill="${orange}"/>` + `<rect y="428" width="500" height="80" fill="${sand}"/>`),
    rose: crest('tile', claret, claret, mirror(fill('M150 330C96 326 74 366 72 410C122 414 160 396 166 352Z', mint)) + at(1, [[128, pink], [104, red], [82, pink], [60, red], [38, cream], [17, red]].map(([r, c], i) => `<rect x="${250 - r}" y="${250 - r}" width="${r * 2}" height="${r * 2}" rx="${r * .62}" fill="${c}" transform="rotate(${i * 21} 250 250)"/>`).join(''), 0, -16)),
    cactus: crest('blade', coral, sun, dot(250, 214, 130, coral) + `<rect y="368" width="500" height="150" fill="${claret}"/>` + line('M250 380V146', forest, 82) + line('M250 296H154V218', forest, 50) + line('M250 330H348V242', forest, 50) + line('M250 136V360M154 214V270M348 240V300', green, 11) + dot(250, 100, 17, pink)),
    anchor: crest('pill', sky, deep, at(.8, line('M250 152V398', white, 34) + `<circle cx="250" cy="112" r="38" fill="none" stroke="${coral}" stroke-width="26"/>` + line('M186 198H314', coral, 30) + line('M130 296A120 104 0 0 0 370 296', white, 34) + mirror(fill('M130 238L172 318H86Z', white)))),
    crown: crest('gem', violet, violet, at(.86, fill('M104 356V166L180 244L250 116L320 244L396 166V356Z', sun) + fill('M250 116L320 244L396 166V356H250Z', orange) + `<rect x="104" y="352" width="292" height="42" fill="${white}"/>` + mirror(dot(104, 150, 22, white)) + dot(250, 98, 24, white) + fill('M250 254L280 294L250 334L220 294Z', violet), 0, -8)),
    keys: crest('circle', sun, claret, [45, -45].map(r => `<g transform="rotate(${r} 250 250)"><circle cx="250" cy="138" r="48" fill="none" stroke="${r > 0 ? sun : white}" stroke-width="30"/>${line('M250 190V392', r > 0 ? sun : white, 30)}${line('M264 340H304M264 386H314', r > 0 ? sun : white, 28)}</g>`).join('')),
    climb: crest('blade', blue, white, [[72, sky], [160, blue], [248, night]].map(([y, c]) => fill(`M60 ${y + 146}L250 ${y}L440 ${y + 146}V${y + 210}L250 ${y + 64}L60 ${y + 210}Z`, c)).join('')),
    compass: crest('tile', mint, night, `<circle cx="250" cy="250" r="138" fill="none" stroke="${mint}" stroke-width="12"/>` + many(4, i => `<g transform="rotate(${45 + i * 90} 250 250)">${fill('M250 142L274 250H226Z', green)}</g>`) + many(4, i => `<g transform="rotate(${i * 90} 250 250)">${fill('M250 74L282 250H250Z', i ? steel : coral)}${fill('M250 74L218 250H250Z', i ? white : red)}</g>`) + dot(250, 250, 18, night)),
    lighthouse: crest('arch', red, night, mirror(fill('M236 152L20 78V226Z', sun)) + fill('M202 420L218 180H282L298 420Z', white) + fill('M215 226H285L288.500 280H211.500ZM207.500 336H292.500L296 390H204Z', red) + `<rect x="206" y="166" width="88" height="20" rx="6" fill="${red}"/><rect x="224" y="122" width="52" height="46" fill="${cream}"/>` + fill('M212 124L250 78L288 124Z', red) + `<rect y="410" width="500" height="90" fill="${blue}"/>` + waves(410, sky, 16)),
    bridge: crest('cup', coral, coral, dot(250, 204, 104, cream) + [150, 350].map(x => `<rect x="${x - 13}" y="112" width="26" height="250" fill="${claret}"/>`).join('') + line('M40 262Q110 250 150 124Q250 330 350 124Q390 250 460 262', claret, 12) + many(11, i => { const x = 175 + i * 15; const t = (x - 150) / 200, y = 124 + 412 * t * (1 - t); return line(`M${x} ${y.toFixed(0)}V290`, claret, 4); }) + `<rect y="284" width="500" height="26" fill="${claret}"/><rect y="344" width="500" height="160" fill="${deep}"/>` + waves(344, sky, 16) + waves(392, blue, 14, 36)),
    rocket: crest('circle', sky, deep, spark(140, 150, 28, white) + spark(370, 340, 22, sky) + dot(120, 300, 7, white) + dot(300, 108, 7, white) + `<g transform="rotate(42 250 250)">${fill('M214 352C214 402 236 420 250 452C264 420 286 402 286 352Z', orange) + fill('M232 352C232 380 242 392 250 410C258 392 268 380 268 352Z', sun) + mirror(fill('M196 240L138 316V368L200 336Z', coral)) + fill('M250 58C318 124 328 236 304 344H196C172 236 182 124 250 58Z', white) + fill('M250 58C318 124 328 236 304 344H250Z', steel) + fill('M250 58C276 84 294 116 304 148H196C206 116 224 84 250 58Z', coral)}${dot(250, 212, 33, deep)}${dot(250, 212, 20, sky)}</g>`),
    gem: crest('hex', pink, ink, at(1, fill('M156 126H344L424 226L250 424L76 226Z', sky) + fill('M156 126L198 226H76Z', white) + fill('M344 126L302 226H424Z', blue) + fill('M156 126H250L198 226Z', sky) + fill('M250 126H344L302 226Z', mint) + fill('M250 126L302 226H198Z', white) + fill('M76 226H198L250 424Z', mint) + fill('M302 226H424L250 424Z', deep) + fill('M198 226H302L250 424Z', blue), 0, -8)),
};

const OUT = path.join(__dirname, 'crests');
fs.mkdirSync(OUT, { recursive: true });
Object.entries(CRESTS).forEach(([name, svg]) => fs.writeFileSync(path.join(OUT, `${name}.svg`), svg));
console.log(`${Object.keys(CRESTS).length} crests`);
