// The checkout: Stripe shows the ways to pay in #paymentSection and takes the payment. Card numbers never reach our site.
// Which ways are shown is set in the Stripe Dashboard. Apple Pay and Google Pay also need https, a registered domain and a device that has them.
jQuery(function() {
    var form = document.getElementById('paymentForm');
    var button = document.getElementById('makePayment');
    var problem = document.getElementById('paymentProblem');
    var label = button.textContent;
    var sorry = 'Something went wrong and nothing has been charged. Please check your connection and try again.';

    function offline() {
        form.classList.add('is-offline');
        button.disabled = true;
    }

    function say(text) {
        problem.textContent = text || '';
        problem.hidden = !text;
    }

    function working(on) {
        button.disabled = on;
        button.textContent = on ? 'Paying…' : label;
    }

    // Without Stripe there is nothing to pay with, so say so and keep the button off
    if (typeof Stripe === 'undefined') {
        offline();
        return;
    }

    var chosen;
    var ink = getComputedStyle(form).color;
    // The assistant is Stripe's own floating button for test mode; on a phone it covers our menu
    var stripe = Stripe(form.dataset.key, { developerTools: { assistant: { enabled: false } } });
    var elements = stripe.elements({
        mode: 'payment',
        amount: Number(form.elements.total.value),
        currency: form.dataset.currency,
        excludedPaymentMethodTypes: form.dataset.without.split(','),
        appearance: {
            theme: 'stripe',
            variables: { colorPrimary: getComputedStyle(button).backgroundColor, colorText: ink, colorDanger: '#b3261e', borderRadius: '12px', fontSizeBase: '16px' }
        }
    });
    var ways = elements.create('payment', {
        // On a phone tabs would hide most of the ways to pay behind a small arrow, so there it is a list
        layout: window.matchMedia('(max-width: 767px)').matches ? 'accordion' : 'tabs',
        paymentMethodOrder: ['apple_pay', 'google_pay', 'card', 'klarna', 'revolut_pay', 'amazon_pay'],
        wallets: { applePay: 'auto', googlePay: 'auto', link: 'never' }
    });

    ways.on('ready', function() { button.disabled = false; });
    ways.on('loaderror', offline);
    ways.on('change', function(event) {
        // A message about the card means nothing any more once another way to pay is chosen
        if (chosen && event.value.type !== chosen) {
            say('');
        }
        chosen = event.value.type;
    });
    ways.mount('#paymentSection');

    form.addEventListener('submit', function(event) {
        event.preventDefault();
        if (button.disabled) {
            return;
        }
        say('');
        working(true);

        elements.submit().then(function(checked) {
            if (checked.error) {
                throw { shown: checked.error.message };
            }

            return fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' }, credentials: 'same-origin' });
        }).then(function(response) {
            if (response.status === 419 || response.status === 401) {
                throw { shown: 'You have been away for a while. Please open this page again and try once more.' };
            }

            return response.json().then(function(order) {
                if (!response.ok || !order.clientSecret) {
                    throw { shown: response.status === 422 || response.status === 503 ? order.message : sorry };
                }

                return order;
            });
        }).then(function(order) {
            // On success Stripe opens the receipt page, so this only comes back with a problem
            return stripe.confirmPayment({ elements: elements, clientSecret: order.clientSecret, confirmParams: { return_url: order.returnUrl } });
        }).then(function(result) {
            if (result.error) {
                throw { shown: result.error.message };
            }
        }).catch(function(error) {
            say(error.shown || sorry);
            working(false);
        });
    });
});
