var ManagerDivisionCreateTeam = function() {

    var initCreateTeamFormValidations = function () {
        $('.js-create-team-form').validate(Global.buildValidateParams({
            rules: {
                'name': {
                    required: true,
                    remote: {
                        url: route('manager.valid.team.check'),
                        type: "post",
                    }
                },
            },
            messages: {
                name: {
                    remote: "Team name is not invalid.",
                }
            }
        }));
    };

    return {
        init: function() {
            initCreateTeamFormValidations();
        }
    };
}();

// Initialize when page loads
jQuery(function() {
    ManagerDivisionCreateTeam.init();
});
