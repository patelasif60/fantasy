/*
 * Turns the colours of an existing stylesheet into the site's light design.
 * The old site was dark blue with white text and green buttons. Here the page is white,
 * and the buttons use the colours of the manager's own team (the CSS variables in club.css).
 * Sizes, positions and everything else stay as they are.
 */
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
    const hue = max === r ? ((g - b) / range + 6) % 6 : max === g ? (b - r) / range + 2 : (r - g) / range + 4;
    return [hue * 60, saturation, light];
}

const fade = (colour, alpha) => (alpha >= 1 ? colour : `color-mix(in srgb, ${colour} ${Math.round(alpha * 100)}%, transparent)`);

// what a colour means on the old site
function meaning([r, g, b]) {
    const [hue, saturation, light] = toHsl([r, g, b]);
    if (hue > 228 && hue < 252) return ['grey', light];
    if (hue > 95 && hue < 175 && saturation > 0.25) return ['team', light];
    if (hue > 175 && hue <= 228 && saturation > 0.4 && light > 0.25 && light < 0.93) return ['team', light];
    if (saturation > 0.35 && light > 0.12 && light < 0.95) return [hue < 22 || hue > 335 ? 'red' : hue < 75 ? 'amber' : 'other', light];
    return ['grey', light];
}

function background(token) {
    const [r, g, b, alpha = 1] = parse(token);
    const [kind, light] = meaning([r, g, b]);
    if (alpha === 0) return token;
    if (kind === 'team') return light > 0.72 ? 'var(--tint2)' : fade('var(--deep)', alpha);
    if (kind === 'red') return light > 0.8 ? '#fbe3e1' : fade('var(--bad)', alpha);
    if (kind === 'amber') return light > 0.8 ? '#fdf0cf' : token;
    if (kind === 'other') return token;
    if (alpha < 1) return light < 0.12 && alpha > 0.3 ? token : fade('var(--tint2)', Math.min(1, alpha * 1.6));
    if (light > 0.94 || light < 0.3) return '#fff';
    return light > 0.62 ? '#f4f1f5' : '#ebe6ee';
}

function text(token, onColour) {
    const [r, g, b, alpha = 1] = parse(token);
    const [kind, light] = meaning([r, g, b]);
    if (alpha === 0) return token;
    if (onColour && light > 0.6) return token;
    if (kind === 'team') return 'var(--deep)';
    if (kind === 'red') return 'var(--bad)';
    if (kind === 'amber') return '#8a5a00';
    if (kind === 'other') return token;
    if (light > 0.85) return alpha > 0.75 ? 'var(--ink)' : 'var(--soft)';
    return light > 0.35 ? 'var(--soft)' : 'var(--ink)';
}

function line(token) {
    const [r, g, b, alpha = 1] = parse(token);
    const [kind] = meaning([r, g, b]);
    if (alpha === 0) return token;
    return kind === 'team' ? fade('var(--deep)', alpha) : kind === 'red' ? 'var(--bad)' : kind === 'grey' ? 'var(--line)' : token;
}

function kindOf(property) {
    if (/shadow/.test(property)) return null;
    if (/^(color|fill|stroke|-webkit-text-fill-color|caret-color|text-decoration-color)$/.test(property)) return 'text';
    if (/^(border|outline|column-rule)/.test(property)) return 'line';
    return /^background/.test(property) ? 'background' : null;
}

const DECLARATION = /(^|[;\s])([a-z-]+)\s*:\s*([^;]+)(?=;|$)/gi;
const each = (value, change) => value.split(/(url\((?:"[^"]*"|'[^']*'|[^)]*)\))/).map((part, i) => (i % 2 ? part : part.replace(COLOUR, change))).join('');

function block(body) {
    // white text stays white when the same rule gives it a strong background
    let onColour = false;
    body.replace(DECLARATION, (match, before, property, value) => {
        if (kindOf(property.toLowerCase()) === 'background' && !/^none|transparent/.test(value)) onColour = /var\(--(deep|bad)\)/.test(each(value, background));
        return match;
    });
    return body.replace(DECLARATION, (match, before, property, value) => {
        const kind = kindOf(property.toLowerCase());
        if (!kind) return match;
        return `${before}${property}: ${each(value, token => (kind === 'text' ? text(token, onColour) : kind === 'line' ? line(token) : background(token)))}`;
    });
}

module.exports = css => css.replace(/\{([^{}]*)\}/g, (match, body) => `{${block(body)}}`);
