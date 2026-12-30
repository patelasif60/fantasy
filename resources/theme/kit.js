/*
 * Draws a shirt. SHIRTS is the content of shirts.json.
 * resources/theme/shirts.js puts both into public/theme/js/kit.js for the browser
 * and uses this file itself to make the picture files.
 */
var FLKit = (function () {
    var BODY = 'M148 36C166 56 234 56 252 36L302 54C308 92 306 140 304 180C303 250 305 330 309 400C309 409 305 413 297 414C240 423 160 423 103 414C95 413 91 409 91 400C95 330 97 250 96 180C94 140 92 92 98 54Z';
    var SLEEVE = 'M98 54C70 62 55 84 44 112L9 194C7 200 9 206 15 208L70 231C76 233 81 230 83 224L96 180C94 140 92 92 98 54Z';
    var CUFF = 'M16 178L9 194C7 200 9 206 15 208L70 231C76 233 81 230 83 224L88 207C84 212 78 213 72 211L22 190C17 188 15 184 16 178Z';
    var FLIP = 'matrix(-1 0 0 1 400 0)';
    var DEFS = '<clipPath id="flcb"><path d="' + BODY + '"/></clipPath>'
        + '<clipPath id="flcs"><path d="' + SLEEVE + '"/><path d="' + SLEEVE + '" transform="' + FLIP + '"/></clipPath>'
        + '<linearGradient id="flgb"><stop offset="0" stop-opacity=".26"/><stop offset=".2" stop-opacity=".02"/><stop offset=".38" stop-color="#fff" stop-opacity=".16"/><stop offset=".62" stop-opacity="0"/><stop offset="1" stop-opacity=".3"/></linearGradient>'
        + '<linearGradient id="flgl" x1="0" y1="0" x2="1" y2=".5"><stop offset="0" stop-color="#fff" stop-opacity=".2"/><stop offset=".55" stop-opacity="0"/><stop offset="1" stop-opacity=".3"/></linearGradient>'
        + '<linearGradient id="flgr" x1="0" y1="0" x2="1" y2=".5"><stop offset="0" stop-opacity=".26"/><stop offset=".5" stop-opacity=".04"/><stop offset="1" stop-opacity=".22"/></linearGradient>'
        + '<filter id="flsoft" x="-20%" y="-20%" width="140%" height="140%"><feGaussianBlur stdDeviation="7"/></filter>';
    var FOLDS = '<g filter="url(#flsoft)" fill="none" stroke-linecap="round"><path d="M112 190C150 250 124 330 142 420" stroke="#000" stroke-opacity=".2" stroke-width="12"/><path d="M134 200C170 262 150 340 170 420" stroke="#fff" stroke-opacity=".16" stroke-width="12"/><path d="M292 176C262 244 286 320 262 420" stroke="#000" stroke-opacity=".22" stroke-width="14"/><path d="M110 92C150 120 250 120 292 92" stroke="#000" stroke-opacity=".14" stroke-width="12"/><path d="M96 396C160 410 240 410 306 396" stroke="#000" stroke-opacity=".16" stroke-width="10"/></g>';

    function escape(text) {
        return String(text).replace(/[&<>"']/g, function (c) { return '&#' + c.charCodeAt(0) + ';'; });
    }

    function luminance(hex) {
        var v = [1, 3, 5].map(function (i) { return parseInt(hex.slice(i, i + 2), 16) / 255; }).map(function (x) { return x <= 0.04045 ? x / 12.92 : Math.pow((x + 0.055) / 1.055, 2.4); });
        return 0.2126 * v[0] + 0.7152 * v[1] + 0.0722 * v[2];
    }

    function shapes(pattern, colour) {
        var f = 'fill="' + colour + '"', out = '', i;
        if (pattern === 'stripes') for (i = 1; i < 6; i += 2) out += '<rect x="' + (88 + i * 32) + '" y="20" width="32" height="410" ' + f + '/>';
        if (pattern === 'hoops') for (i = 0; i < 5; i++) out += '<rect x="0" y="' + (72 + i * 78) + '" width="400" height="39" ' + f + '/>';
        if (pattern === 'pin') for (i = 0; i < 12; i++) out += '<rect x="' + (99 + i * 18.2).toFixed(1) + '" y="20" width="4" height="410" ' + f + '/>';
        if (pattern === 'sash') out = '<path d="M88 60L150 30L318 330L318 420L262 425L88 122Z" ' + f + '/>';
        if (pattern === 'halves') out = '<rect x="200" y="20" width="120" height="410" ' + f + '/>';
        if (pattern === 'band') out = '<rect x="80" y="222" width="240" height="74" ' + f + '/>';
        return out;
    }

    /* o: p, s (colours), pat, name, num, big (cloth folds, name and number), label, defs (picture file) */
    function draw(o) {
        var p = o.p, s = o.s, pat = o.pat || 'plain', name = o.big ? o.name || '' : '', num = o.num || '';
        var ink = luminance(p) > 0.42 ? '#1a1720' : '#ffffff';
        var left = pat === 'sleeves' || pat === 'halves' ? s : p, right = pat === 'sleeves' ? s : p;
        var trimL = left === s ? p : s, trimR = right === s ? p : s;
        var size = Math.min(38, 336 / Math.max(6, name.length)).toFixed(1);
        return '<svg class="kit" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 430" ' + (o.label ? 'role="img" aria-label="' + escape(o.label) + '"' : 'aria-hidden="true"') + '>'
            + (o.defs ? '<defs>' + DEFS + '</defs>' : '')
            + '<path d="M150 30C168 46 232 46 250 30L246 22C228 33 172 33 154 22Z" fill="#000" opacity=".35"/>'
            + '<path d="' + SLEEVE + '" fill="' + left + '"/><path d="' + SLEEVE + '" fill="' + right + '" transform="' + FLIP + '"/>'
            + (pat === 'hoops' ? '<g clip-path="url(#flcs)">' + shapes(pat, s) + '</g>' : '')
            + '<path d="' + CUFF + '" fill="' + trimL + '"/><path d="' + CUFF + '" fill="' + trimR + '" transform="' + FLIP + '"/>'
            + '<path d="' + SLEEVE + '" fill="url(#flgl)"/><path d="' + SLEEVE + '" fill="url(#flgr)" transform="' + FLIP + '"/>'
            + '<path d="' + BODY + '" fill="' + p + '"/><g clip-path="url(#flcb)">' + shapes(pat, s) + (o.big ? FOLDS : '') + '</g>'
            + '<path d="' + BODY + '" fill="url(#flgb)"/>'
            + (o.line ? '<path d="' + BODY + SLEEVE + '" fill="none" stroke="#1a1720" stroke-opacity=".22" stroke-width="3"/><path d="' + SLEEVE + '" transform="' + FLIP + '" fill="none" stroke="#1a1720" stroke-opacity=".22" stroke-width="3"/>' : '')
            + '<path d="M148 36C166 56 234 56 252 36L247 27C230 43 170 43 153 27Z" fill="' + s + '"/>'
            + (name ? '<text x="200" y="122" text-anchor="middle" font-size="' + size + '" class="kname" fill="' + ink + '" stroke="' + p + '">' + escape(name.toUpperCase()) + '</text>' : '')
            + (num ? '<text x="200" y="' + (name ? 282 : 270) + '" text-anchor="middle" font-size="' + (o.big ? 168 : 190) + '" class="knum" fill="' + ink + '" stroke="' + p + '">' + escape(num) + '</text>' : '')
            + '</svg>';
    }

    function team(shirt, extra) {
        var part = String(shirt).split('-'), c = SHIRTS.colours[part[0]] || SHIRTS.colours.claret, o = { p: c.p, s: c.s, pat: part[1] };
        for (var k in extra || {}) o[k] = extra[k];
        return draw(o);
    }

    function club(code, extra) {
        code = String(code).toUpperCase();
        var c = SHIRTS.clubs[SHIRTS.aliases[code] || code] || ['#8a8492', '#ffffff', 'plain'], o = { p: c[0], s: c[1], pat: c[2] };
        for (var k in extra || {}) o[k] = extra[k];
        return draw(o);
    }

    return {
        draw: draw, team: team, club: club, escape: escape, luminance: luminance,
        shared: '<svg width="0" height="0" style="position:absolute" aria-hidden="true"><defs>' + DEFS + '</defs></svg>',
        /* the last word of the team name goes on the shirt */
        word: function (name) { return (String(name || '').trim().split(/\s+/).pop() || 'United').slice(0, 12); }
    };
})();

if (typeof module !== 'undefined') module.exports = FLKit;
