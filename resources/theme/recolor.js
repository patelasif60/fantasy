/*
 * Turns the colours of an existing stylesheet into the theme's colours.
 * Sizes, positions and everything else stay as they are.
 */
const THEME = {
    page: [30, 30, 47],
    card: [39, 41, 61],
    cardLight: [50, 53, 80],
    cardLighter: [58, 61, 92],
    line: [255, 255, 255, 0.1],
    text: [255, 255, 255],
    muted: [154, 154, 176],
    accent: [0, 201, 154],
    blue: [29, 140, 248],
};

const COLOUR = /#[0-9a-f]{6}\b|#[0-9a-f]{3}\b|rgba?\([^)]*\)|\b(white|black)\b(?![-\w])/gi;

function parse(text) {
    text = text.toLowerCase();
    if (text === 'white') return [255, 255, 255];
    if (text === 'black') return [0, 0, 0];
    if (text[0] === '#') {
        let hex = text.slice(1);
        if (hex.length === 3) hex = [...hex].map(c => c + c).join('');
        return [0, 2, 4].map(i => parseInt(hex.slice(i, i + 2), 16));
    }
    return text.match(/[\d.]+/g).map(Number);
}

function toHsl([r, g, b]) {
    r /= 255; g /= 255; b /= 255;
    const max = Math.max(r, g, b);
    const min = Math.min(r, g, b);
    const light = (max + min) / 2;
    const range = max - min;
    if (!range) return [0, 0, light];
    const saturation = range / (1 - Math.abs(2 * light - 1));
    let hue = max === r ? ((g - b) / range + 6) % 6 : max === g ? (b - r) / range + 2 : (r - g) / range + 4;
    return [hue * 60, saturation, light];
}

function write(colour, alpha = 1) {
    const opacity = colour.length > 3 ? colour[3] * alpha : alpha;
    const rgb = colour.slice(0, 3).join(', ');
    return opacity >= 1 ? `rgb(${rgb})` : `rgba(${rgb}, ${+opacity.toFixed(3)})`;
}

function convert(token, kind) {
    const [r, g, b, alpha] = parse(token);
    const [hue, saturation, light] = toHsl([r, g, b]);
    const isNavy = hue > 228 && hue < 252;

    if (kind === 'shadow') return token;

    // the site's green becomes the theme's green, its blue the theme's blue
    if (hue > 95 && hue < 175 && saturation > 0.25) {
        return write(THEME.accent, light > 0.6 && kind !== 'text' ? (alpha === undefined ? 1 : alpha) * 0.35 : alpha);
    }
    if (hue > 198 && hue < 215 && saturation > 0.5 && light > 0.3 && light < 0.75) return write(THEME.blue, alpha);

    // other strong colours (red, orange...) carry meaning, so they stay; pale ones become a tint
    if (saturation > 0.35 && !isNavy && light > 0.12 && light < 0.93) {
        return light > 0.8 && kind === 'background' ? write([r, g, b], 0.16) : token;
    }

    if (kind === 'text') {
        if (light < 0.42) return write(THEME.text, (alpha === undefined ? 1 : alpha) * 0.86);
        return light < 0.8 ? write(THEME.muted, alpha) : token;
    }

    if (kind === 'line') return alpha === 0 ? token : write(THEME.line, light > 0.93 ? 1 : 0.9);

    if (alpha !== undefined && alpha < 1) {
        if (light > 0.6) return write([255, 255, 255], alpha * 0.13);
        return light < 0.2 && isNavy ? write(THEME.page, alpha) : token;
    }
    if (light > 0.9) return write(THEME.card);
    if (light > 0.62) return write(THEME.cardLight);
    if (light > 0.3) return write(THEME.cardLighter);
    return isNavy || saturation < 0.12 ? write(THEME.page) : token;
}

function kindOf(property) {
    if (/shadow/.test(property)) return 'shadow';
    if (/^(color|fill|stroke|-webkit-text-fill-color|caret-color|text-decoration-color)$/.test(property)) return 'text';
    if (/^(border|outline|column-rule)/.test(property)) return 'line';
    return /^background/.test(property) ? 'background' : null;
}

module.exports = css => css.replace(/(^|[;{\s])([a-z-]+)\s*:\s*([^;{}]+)(?=[;}])/gi, (match, before, property, value) => {
    const kind = kindOf(property.toLowerCase());
    if (!kind || /^data:/.test(value)) return match;
    const converted = value.split(/(url\([^)]*\))/)
        .map((part, i) => (i % 2 ? part : part.replace(COLOUR, token => convert(token, kind))))
        .join('');
    return `${before}${property}: ${converted}`;
});
