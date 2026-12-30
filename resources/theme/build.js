/*
 * Builds the site's own stylesheets in the colours of the design.
 *
 *   node resources/theme/build.js
 *
 * Run it again after changing the site's Sass files. The originals are only read;
 * the results go to public/theme/css. The hand-written styles are in
 * public/theme/css/club.css and are not touched by this script. Shirts: see shirts.js.
 */
const fs = require('fs');
const path = require('path');
const recolor = require('./recolor');

const PUBLIC = path.join(__dirname, '../../public');
const OUT = path.join(PUBLIC, 'theme/css');

// Full copies: these replace the original stylesheet on the page.
const SITE = {
    'site-app.css': 'assets/frontend/css/app.css',
    'site-admin.css': 'css/admin/main.css',
    'site-public.css': 'frontend/css/stylesheet.css',
};

// Plugins keep their own stylesheet; only the rules that change colour are collected.
const PLUGINS = [
    'js/plugins/datatables/datatables.min.css',
    'js/plugins/datetimepicker/bootstrap-datetimepicker.min.css',
    'js/plugins/scrollbar-plugin/jquery.mCustomScrollbar.css',
    'themes/codebase/js/plugins/bootstrap-datepicker/css/bootstrap-datepicker3.min.css',
    'themes/codebase/js/plugins/datatables/dataTables.bootstrap4.css',
    'themes/codebase/js/plugins/select2/css/select2.min.css',
    'themes/codebase/js/plugins/summernote/summernote-bs4.css',
    'themes/codebase/js/plugins/sweetalert2/sweetalert2.min.css',
];

const read = file => fs.readFileSync(path.join(PUBLIC, file), 'utf8')
    .replace(/^\uFEFF/, '')
    .replace(/\/\*[\s\S]*?\*\//g, '')
    .replace(/@charset[^;]+;/g, '');

// Point relative urls at the original files, seen from public/theme/css.
const moveUrls = (css, file) => css.replace(/url\(\s*(['"]?)([^'")]+)\1\s*\)/g, (match, quote, url) => {
    if (/^(data:|https?:|\/\/|#)/.test(url)) return match;
    const target = url[0] === '/' ? url.slice(1) : path.posix.normalize(path.posix.join(path.posix.dirname(file), url));
    return `url("${path.posix.relative('theme/css', target)}")`;
});

// Split a declaration block on ";" but not inside brackets or quotes (data: urls contain ";").
function declarations(body) {
    const out = [''];
    let depth = 0;
    let quote = '';
    for (const c of body) {
        if (quote) quote = c === quote ? '' : quote;
        else if (c === '"' || c === "'") quote = c;
        else if (c === '(') depth++;
        else if (c === ')') depth--;
        if (c === ';' && !depth && !quote) out.push('');
        else out[out.length - 1] += c;
    }
    return out.map(d => d.trim()).filter(Boolean);
}

function changedRules(css) {
    let out = '';
    let at = 0;
    while (at < css.length) {
        const open = css.indexOf('{', at);
        if (open < 0) break;
        const selector = css.slice(at, open).replace(/^[\s;}]+/, '').trim();
        let depth = 1;
        let end = open + 1;
        while (end < css.length && depth) {
            if (css[end] === '{') depth++;
            if (css[end] === '}') depth--;
            end++;
        }
        const body = css.slice(open + 1, end - 1);
        at = end;
        if (/^@(media|supports)/.test(selector)) {
            const inner = changedRules(body);
            if (inner) out += `${selector}{\n${inner}}\n`;
        } else if (selector[0] !== '@') {
            const before = declarations(body);
            const after = declarations(recolor(`x{${before.join(';')}}`).slice(2, -1));
            const changed = after.filter((d, i) => d.replace(/\s/g, '') !== before[i].replace(/\s/g, ''));
            if (changed.length) out += `${selector}{${changed.join(';')}}\n`;
        }
    }
    return out;
}

// One font for everything, no capitals, and no dark picture behind the pages.
const FONT = 'Archivo, "Segoe UI", Arial, sans-serif';
const restyle = css => css.replace(/([^{}]*)\{([^{}]*)\}/g, (match, selector, body) => (/@font-face/.test(selector) ? match : `${selector}{${body
    .replace(/font-family:\s*[^;]*(TeXGyreHeros|CircularStd|Trump Gothic)[^;]*?(\s*!important)?(?=;|$)/g, (all, name, important) => `font-family: ${FONT}${important || ''}`)
    .replace(/text-transform:\s*uppercase/g, 'text-transform: none')
    .replace(/background(-image)?:[^;]*backgroung-dark[^;]*/g, 'background-image: none')}}`));

const NOTE = '@charset "UTF-8";\n/* Made by resources/theme/build.js. Do not edit by hand. */\n';
fs.mkdirSync(OUT, { recursive: true });

for (const [name, file] of Object.entries(SITE)) {
    fs.writeFileSync(path.join(OUT, name), NOTE + moveUrls(restyle(recolor(read(file))), file));
}

fs.writeFileSync(path.join(OUT, 'plugins.css'), NOTE + PLUGINS.map(file => moveUrls(changedRules(read(file)), file)).join(''));

for (const name of [...Object.keys(SITE), 'plugins.css']) {
    console.log(name, Math.round(fs.statSync(path.join(OUT, name)).size / 1024) + ' KB');
}
