import Echo from "laravel-echo";

window.Pusher = require('pusher-js');

const broadcasting = (window.FantasyLeague && window.FantasyLeague.broadcasting) || {};

window.echo = new Echo({
    broadcaster: 'pusher',
    key: broadcasting.key || process.env.MIX_PUSHER_APP_KEY,
    wsHost: window.location.hostname,
    wsPort: broadcasting.port || 8880,
    wssPort: broadcasting.port || 8880,
    encrypted: window.location.protocol === 'https:',
    disableStats: true,
    enabledTransports: ['ws', 'wss'],
});
