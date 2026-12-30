// Choosing teams to pay for: keeps the total up to date
jQuery(function() {
    var $teams = $('.js-league-team-selection-form .teams');

    function update() {
        var total = 0;
        var $ticked = $teams.filter(':checked').each(function() {
            total += parseFloat($(this).data('price'));
        });

        $('#lblAmount').text(total.toFixed(2));
        $('#makePayment').prop('disabled', !$ticked.length);
    }

    $teams.on('change', update);
    update();
});
