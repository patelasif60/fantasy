/* Made by resources/theme/shirts.js from shirts.json and kit.js. Do not edit by hand. */
var SHIRTS = {"colours":{"claret":{"label":"Claret and sky","p":"#7b1e3b","s":"#8ccbf2","deep":"#7b1e3b","field":"#8ccbf2","on":"#35091a"},"royal":{"label":"Royal blue and white","p":"#1f52d6","s":"#ffffff","deep":"#1a45b8","field":"#2457db","on":"#ffffff"},"red":{"label":"Red and white","p":"#d4213d","s":"#ffffff","deep":"#b8152f","field":"#cf1f3a","on":"#ffffff"},"yellow":{"label":"Yellow and blue","p":"#ffcb2e","s":"#1b3f9c","deep":"#1b3f9c","field":"#ffcb2e","on":"#14265c"},"orange":{"label":"Orange and black","p":"#f36b21","s":"#20222b","deep":"#20222b","field":"#ff8a47","on":"#20160f"},"green":{"label":"Green and white","p":"#0e6b4a","s":"#ffffff","deep":"#0b5a3e","field":"#0e6b4a","on":"#ffffff"},"pink":{"label":"Pink and black","p":"#f59bbb","s":"#1e1b22","deep":"#1e1b22","field":"#f7afc8","on":"#1e1b22"},"navy":{"label":"Navy and red","p":"#1a2650","s":"#e4364b","deep":"#1a2650","field":"#e9ecf5","on":"#1a2650"}},"patterns":{"sleeves":"Contrast sleeves","stripes":"Stripes","hoops":"Hoops","sash":"Sash","halves":"Halves","pin":"Pinstripe","band":"Chest band","plain":"Plain"},"clubs":{"ARS":["#db0007","#ffffff","sleeves"],"AVL":["#670e36","#95bfe5","sleeves"],"BHA":["#0057b8","#ffffff","stripes"],"BIR":["#1c3f94","#ffffff","plain"],"BLB":["#1d5ba4","#ffffff","halves"],"BLP":["#f68712","#ffffff","plain"],"BOL":["#ffffff","#263c7e","plain"],"BOU":["#b50e12","#1a1720","stripes"],"BRE":["#e30613","#ffffff","stripes"],"BUR":["#6c1d45","#99d6ea","sleeves"],"CAR":["#0070b5","#ffffff","plain"],"CHE":["#034694","#ffffff","plain"],"CRY":["#1b458f","#c4122e","stripes"],"DER":["#ffffff","#1a1720","plain"],"EVE":["#003399","#ffffff","plain"],"FUL":["#ffffff","#1a1720","plain"],"HUD":["#0e63ad","#ffffff","stripes"],"HUL":["#f5971d","#1a1720","stripes"],"IPS":["#1b478c","#ffffff","sleeves"],"LEE":["#ffffff","#1d428a","plain"],"LEI":["#003090","#fdbe11","plain"],"LIV":["#c8102e","#ffffff","plain"],"LUT":["#f78f1e","#002d62","plain"],"MCI":["#6cabdd","#ffffff","plain"],"MID":["#e21a23","#ffffff","band"],"MUN":["#da291c","#1a1720","plain"],"NEW":["#241f20","#ffffff","stripes"],"NFO":["#c8102e","#ffffff","plain"],"NOR":["#fff200","#00a650","plain"],"POR":["#001489","#ffffff","plain"],"QPR":["#ffffff","#1d5ba4","hoops"],"REA":["#ffffff","#004494","hoops"],"SHU":["#ee2737","#ffffff","stripes"],"SOU":["#d71920","#ffffff","stripes"],"STK":["#e03a3e","#ffffff","stripes"],"SUN":["#eb172b","#ffffff","stripes"],"SWA":["#ffffff","#1a1720","plain"],"TOT":["#ffffff","#132257","plain"],"WAT":["#fbee23","#1a1720","stripes"],"WBA":["#122f67","#ffffff","stripes"],"WHU":["#7a263a","#1bb1e7","sleeves"],"WIG":["#1d59af","#ffffff","stripes"],"WOL":["#fdb913","#231f20","plain"]},"aliases":{"AV":"AVL","BB":"BLB","BLA":"BLB","BOR":"BOU","BHM":"BIR","BRI":"BHA","BRN":"BUR","CP":"CRY","CPL":"CRY","HC":"HUL","HDD":"HUD","IPT":"IPS","LC":"LEI","LU":"LEE","MC":"MCI","MU":"MUN","NF":"NFO","NU":"NEW","SC":"SWA","SOT":"SOU","STO":"STK","SU":"SHU","SHF":"SHU","SWAN":"SWA","WB":"WBA","WH":"WHU"}};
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
