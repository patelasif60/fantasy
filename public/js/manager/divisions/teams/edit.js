var ManagerTeamsUpdate = function() {
    var initFormValidations = function () {
        $('.js-teams-update-form').validate(Global.buildValidateParams({
            rules: {
                name: {
                    required: true,
                },
            },
        }));
    };

    var initOwnCrestImageUpload = function() {
        $('#crest').fileuploader(Global.buildImageCropParams({
            ratio: '1:1',
            minWidth: 250,
            minHeight: 250,
            showGrid: true
        }));
    }

    var initSelectCrestDefault = function() {
        $('.js-crest-default-images-radio').on('click', function () {
            var api = $.fileuploader.getInstance('#crest');
            if(!api.isEmpty()) {
                api.remove(api.getFileList()[0]);
            }
        });
    };

    return {
        init: function() {
            initFormValidations();
            initOwnCrestImageUpload();
            initSelectCrestDefault();
        },
    };
}();

// Initialize when page loads
jQuery(function() {
    ManagerTeamsUpdate.init();
});

var onCroperImageLoad = function() {
    $('.js-crest-default-images-radio').prop('checked', false);
}
