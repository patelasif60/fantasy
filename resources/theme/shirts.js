/*
 * Makes the shirt pictures from shirts.json.
 *
 *   node resources/theme/shirts.js
 *
 * Run it after changing a colour or adding a club. It writes
 *   public/theme/shirts/{colour}-{pattern}.svg   team shirts
 *   public/theme/shirts/clubs/{CODE}.svg         club shirts
 *   public/theme/css/shirts.css                  club shirts on the pitch (class names used by the line-up page)
 *   public/theme/js/kit.js                       the drawing code for the browser
 */
const fs = require('fs');
const path = require('path');

global.SHIRTS = require('./shirts.json');
const kit = require('./kit');

const OUT = path.join(__dirname, '../../public/theme');
const save = (file, text) => fs.writeFileSync(path.join(OUT, file), text);
fs.mkdirSync(path.join(OUT, 'shirts/clubs'), { recursive: true });

for (const colour of Object.keys(SHIRTS.colours)) {
    for (const pattern of Object.keys(SHIRTS.patterns)) {
        save(`shirts/${colour}-${pattern}.svg`, kit.team(`${colour}-${pattern}`, { defs: true }));
    }
}

const codes = Object.keys(SHIRTS.clubs);
for (const code of [...codes, 'other']) {
    save(`shirts/clubs/${code}.svg`, kit.club(code, { defs: true, line: true }));
}

const rule = (code, file) => ['player', 'gk'].map(kind => `.${code}_${kind},.${code}_${kind}-selected`).join(',') + `{background-image:url("../shirts/clubs/${file}.svg")!important;background-position:center!important;background-size:contain!important;background-repeat:no-repeat!important}`;
save('css/shirts.css', '/* Made by resources/theme/shirts.js. Do not edit by hand. */\n'
    + [...codes.map(code => rule(code.toLowerCase(), code)), ...Object.entries(SHIRTS.aliases).map(([alias, code]) => rule(alias.toLowerCase(), code))].join('\n') + '\n');

save('js/kit.js', '/* Made by resources/theme/shirts.js from shirts.json and kit.js. Do not edit by hand. */\n'
    + `var SHIRTS = ${JSON.stringify(SHIRTS)};\n`
    + fs.readFileSync(path.join(__dirname, 'kit.js'), 'utf8').replace(/^\/\*[\s\S]*?\*\/\n/, '').replace(/\nif \(typeof module[^\n]*\n/, ''));

console.log(`${Object.keys(SHIRTS.colours).length * Object.keys(SHIRTS.patterns).length} team shirts, ${codes.length + 1} club shirts`);
