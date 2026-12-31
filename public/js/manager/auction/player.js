var Players = function() {

    var filters = {}, listLoaded = 0, saving = false;

    var initFormValidationMethod = function() {
        jQuery.validator.addMethod("bidIncrement", function(value, element) {

            if(Global.check_number_is_divisible(value, Site.bidIncrement)) {

                return true;
            }

            return false;

        }, 'Bid must be a multiple of &pound;'+Site.bidIncrement+"m");
    }

    // Lower case without accents, so that "odegaard" finds "Ødegaard"
    var plain = function(text) {
        return String(text || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase()
            .replace(/ø/g, 'o').replace(/đ/g, 'd').replace(/ł/g, 'l').replace(/ı/g, 'i').replace(/æ/g, 'ae').replace(/ß/g, 'ss');
    };

    // What can be done with a player of the list. The server checks the same rules again.
    var stateOf = function(row) {
        if(row.bid && row.team_name) {
            return Site.team.id == row.team_id ? (Site.canEnterBids ? 'mine' : 'look') : 'sold';
        }
        if(!Site.canEnterBids) {
            return 'look';
        }
        if(Site.defaultSquadSize == Site.totalTeamPlayers) {
            return 'full';
        }
        if(Number(Site.teamClubsPlayer[row.club_id] || 0) >= Number(Site.maxClubPlayers)) {
            return 'quota';
        }

        var position = row.playerPositionFull == Site.allPositionEnum.DEFENSIVE_MIDFIELDER ? 'MF' : row.position;

        return _.includes(Site.availablePostions, position) ? 'open' : 'formation';
    };

    // The link that opens the window to buy a player, or to change the bid
    var bidLink = function(row, inside) {
        var name = Global.get_player_name('fullName', row.player_first_name, row.player_last_name);

        if(stateOf(row) == 'mine') {
            return '<a href="javascript:void(0);" class="text-dark js-detail-player-bid" data-bid="'+row.bid+'" data-player-id="'+row.id+'" data-team="'+row.team_id+'" data-player="'+name+'" data-club-short="'+row.short_code+'" data-club="'+row.club_name+'" data-id="'+row.id+'" data-position="'+row.position+'">'+inside+'</a>';
        }

        return '<a href="javascript:void(0);" class="text-dark js-create-player-bid" data-player="'+name+'" data-club-id="'+row.club_id+'" data-club="'+row.short_code+'" data-id="'+row.id+'" data-position="'+row.position+'">'+inside+'</a>';
    };

    var initDatatablePlayers = function() {
        var table = $('.manager-teams-list-table');

        // The whole list is loaded once. Choosing a position or club and typing a name only filter it here.
        $.fn.dataTable.ext.search.push(function(settings, texts, index, row) {
            if(settings.nTable !== table[0]) {
                return true;
            }

            return (!filters.position || row.position == filters.position)
                && (!filters.club || row.club_id == filters.club)
                && (filters.boughtPlayers != 'no' || !row.bid)
                && row.find.indexOf(plain($.trim(filters.player))) >= 0;
        });

        datatablePlayers = table.DataTable({
                ajax: {
                    url: table.data('url'),
                    method: 'post',
                    dataSrc: function(answer) {
                        var positions = [];
                        $.each(answer.data, function(index, row) {
                            if(positions.indexOf(row.position) < 0) {
                                positions.push(row.position);
                            }
                            row.rank = positions.indexOf(row.position);
                            row.find = plain([row.player_first_name+' '+row.player_last_name, row.short_code, row.player_short_code].join('\n'));
                        });
                        listLoaded = Date.now();

                        return answer.data;
                    }
                },
                dom: 'rt',
                responsive: true,
                paging: false,
                info: false,
                deferRender: true,
                autoWidth:false,
                processing: true,
                rowCallback: function(tr, row) {
                    $(tr).toggleClass('is-disabled', ['sold', 'full', 'quota', 'formation'].indexOf(stateOf(row)) >= 0);
                },
                columns: [
                {
                    data: 'player_short_code',
                    title: 'CODE',
                    name: 'player_short_code',
                    width:'4%',
                    defaultContent: '-',
                    render: function(data,display) {
                        return display === 'sort' ? Number(data) : data;
                    }
                },
                {
                    data: 'player_last_name',
                    title: 'Player',
                    name: 'playerPositionShort',
                    render: function(data,display,row) {

                        if(display !== 'display') {
                            return plain(data);
                        }

                        var name = '<span class="team-name">'+Global.get_player_name('firstNameFirstCharAndFullLastName', row.player_first_name, row.player_last_name)+'</span>';

                        return '<div class="player-wrapper"><span class="custom-badge custom-badge-lg is-square is-'+row.position.toLowerCase()+'">'+row.position+'</span><div>'+(['mine', 'open'].indexOf(stateOf(row)) >= 0 ? bidLink(row, name) : name)+'</div></div>';
                    }
                },
                {
                    data: 'short_code',
                    title: 'CLUB',
                    name: 'clubShortCode',
                    className: "text-center"
                },
                {
                    data: 'bid',
                    title: 'BID',
                    name: 'bid',
                    className: "text-center",
                    render: function(data) {
                        return data ? '&pound;'+parseFloat(data)+'m' : '-';
                    }
                },
                {
                    data: 'total_game_played',
                    title: 'PLD',
                    name: 'total_game_played',
                    className: "text-center",
                    defaultContent: '0',
                },
                {
                    data: 'total',
                    title: 'PTS',
                    name: 'total',
                    className: "text-center",
                    defaultContent: '0'
                },
                {
                    data: null,
                    title: '',
                    name: '',
                    className: "text-center",
                    render: function(data,display,row) {

                        switch(stateOf(row)) {
                            case 'mine':
                                return '<div class="text-muted text-uppercase won-by"><div class="icon-edit">'+bidLink(row, '<span><img src="'+Site.assetUrl+'/img/auction/bid-edit.svg" draggable="false"></span>')+'</div></div>';
                            case 'open':
                                return '<div class="text-muted text-uppercase won-by"><div class="icon-edit">'+bidLink(row, '<span><img src="'+Site.assetUrl+'/img/auction/bid-add.svg" draggable="false"></span>')+'</div></div>';
                            case 'sold':
                                return '<div class="text-muted text-uppercase won-by"><span><strong>won by</strong> <br> '+row.team_name+'</span></div>';
                            case 'full':
                                return '<div class="quota-player"><span class="text-muted text-uppercase"><strong>Full</strong> <i class="fas fa-tshirt"></i></span></div>';
                            case 'quota':
                                return '<div class="quota-player"><span class="text-muted text-uppercase"><strong>CLUB QUOTA</strong></span></div>';
                            case 'formation':
                                return '<div class="formation-validation d-flex justify-content-center align-items-center"><div class="text-uppercase"><strong>Invalid <br> formation</strong></div></div>';
                        }

                        return '';
                    }
                },
                {
                    data: 'rank',
                    visible: false
                },
            ],
            aoColumnDefs: [
                   { aTargets: [ 0, 1, 2 ], bSortable: true },
                   { aTargets: [ 3, 4, 5, 6 ], bSortable: false },
            ],
            // goalkeepers first and strikers last, whatever the list is sorted by
            orderFixed: { pre: [[ 7, 'asc' ]] },
            order: []
        });

        $( datatablePlayers.table().header() ).addClass('thead-dark table-dark-header');
    };

    var readFilters = function() {

        var position =  $('.js-filter-position').val() || null;
        var club =  $('.js-filter-club').val() || null;
        var name =  $('.js-player_name').val() || null;
        var bought_player = $(".js-boughtPlayers").is(':checked') ? 'no' : 'yes';


        var auctionFilters = {
            'position' : position,
            'club' : club,
            'player' : name,
            'boughtPlayers' : bought_player,
        };

        localStorage.setItem("offlineAuctionFilters", JSON.stringify(auctionFilters));

        return auctionFilters;
    };

    var defaultFilterPlayer = function() {
        var auctionFilters = localStorage.getItem("offlineAuctionFilters");
        if (typeof(auctionFilters) !== "undefined" && auctionFilters !== null) {
            auctionFilters = JSON.parse(auctionFilters);
            $('.js-filter-position').val(auctionFilters.position);
            $('.js-filter-club').val(auctionFilters.club);
            $('.js-player_name').val(auctionFilters.player);
            if(auctionFilters.boughtPlayers == 'no') {
                $('.js-boughtPlayers').prop('checked',true);
            }
        }

        filters = readFilters();
        initDatatablePlayers();
    };

    var filterPlayerUrl = function() {

        filters = readFilters();
        datatablePlayers.draw();

        // Other teams buy players too, so an older list is renewed in the background
        if(listLoaded && Date.now() - listLoaded > 30000) {
            listLoaded = 0;
            datatablePlayers.ajax.reload(null, false);
        }
    };

    // Every change is saved in the background. The answer is how the team looks now.
    var change = function(url, data, done, failed) {
        if(saving) {
            return;
        }
        saving = true;

        $.ajax({ url: url, method: 'POST', data: data, dataType: 'json' }).always(function() {
            saving = false;
        }).done(function(answer) {
            showTeam(answer.team);
            showPlayer(answer.player);
            done();
            sweet.success({ title: answer.message });
        }).fail(function(xhr) {
            // signed out, or sent to another page
            if([200, 401, 419].indexOf(xhr.status) >= 0) {
                window.location.reload();
                return;
            }

            var answer = xhr.responseJSON || {};
            if(answer.team) {
                showTeam(answer.team);
                datatablePlayers.ajax.reload(null, false);
            }
            failed([403, 422].indexOf(xhr.status) >= 0 && answer.message ? answer.message : 'This could not be saved. Please try again.');
        });
    };

    var showTeam = function(team) {
        Site.teamBudget = team.teamBudget;
        Site.totalTeamPlayers = team.totalTeamPlayers;
        Site.teamClubsPlayer = team.teamClubsPlayer;
        Site.availablePostions = team.availablePostions;

        $('.player-position-view').html(team.pitch);
        $('.remaining-budget .amount').html('&pound;'+parseFloat(team.teamBudget)+'m');
        $('.js-team-size').text(team.totalTeamPlayers+' / '+Site.defaultSquadSize+' players');
        $('.js-empty-team').toggleClass('d-none', team.totalTeamPlayers > 0);

        fitNames();
        setTimeout(matchHeights, 200);
    };

    // A bought player can fill the squad, a club or a position, so every row is drawn again
    var showPlayer = function(player) {
        datatablePlayers.rows(function(index, row) {
            return row.id == player.id;
        }).every(function() {
            $.extend(this.data(), { bid: player.bid, team_id: player.team_id, team_name: player.team_name });
        });
        datatablePlayers.rows().invalidate().draw(false);
    };

    var sendForm = function(form, modal, validator) {
        var button = $(form).find('[type="submit"]'), text = button.text();
        var ready = function() {
            button.attr('disabled', false).text(text);
        };

        button.attr('disabled', true).text('Saving…');
        change($(form).attr('action'), $(form).serialize(), function() {
            ready();
            $(modal).modal('hide');
        }, function(message) {
            ready();
            validator.showErrors({ amount: message });
        });
    };

    var removePlayer = function() {
        $(document).on('delete-confirmed', '.delete-confirmation-button', function(event) {
            event.preventDefault();
            var player = $(this).closest('.player-position-col').addClass('is-saving');

            change($(this).attr('href'), { _method: 'DELETE' }, $.noop, function(message) {
                player.removeClass('is-saving');
                sweet.error({ title: message });
            });
        });
    };

    var initPlayerFilters = function () {

        $('.js-filter-position').on('change', function(e) {
            filterPlayerUrl();
        });
        
        $('.js-filter-club').on('change', function(e) {
            filterPlayerUrl();
        });

        $(".js-player_name").on('input', function(){
            filterPlayerUrl();
        });

        $('.js-boughtPlayers').on('click', function(e) {
            filterPlayerUrl();
        });
    };

    var createPlayerBidModal = function() {

        $(document).on('click', '.js-create-player-bid', function(event) {
            $('.js-create-player-bid-modal #player_id').val($(this).data('id'));
            $('.js-create-player-bid-modal #club_id').val($(this).data('club-id'));
            $('.js-create-player-bid-modal #amount').val(0);
            $('.js-player-bid-create-form').validate().resetForm();
            $('.js-create-player-bid-modal .form-group').removeClass('is-invalid');
            $('.js-create-player-bid-modal .player-bid-modal-title').html($(this).data('player'))
            $('.js-create-player-bid-modal .player-bid-modal-text').html($(this).data('club'));
            var tshirtClass = $('.js-create-player-bid-modal .positionJs');
            removeTshirtClass(tshirtClass);

            tshirtClass.html($(this).data('position'));
            tshirtClass.addClass('is-'+$(this).data('position').toLowerCase());
            $(".js-create-player-bid-modal").modal('show');
        });
    }

    var editPlayerBidModal = function() {

        $(document).on('click', '.js-edit-player-bid', function(event) {
            $('.js-edit-player-bid-modal #player_id').val($(this).data('id'));
            $('.js-edit-player-bid-modal #team_id').val($(this).data('team'));
            $('.js-edit-player-bid-modal #amount').val(parseFloat($(this).data('bid')));
            $('.js-edit-player-bid-modal #old_amount').val(parseFloat($(this).data('bid')));
            $(".js-edit-player-bid-modal .modal-title").html($(this).data('player')+' ('+$(this).data('club-short')+') '+$(this).data('position')+' ');
            $(".js-edit-player-bid-modal").modal('show');
        });

        $('.js-edit-player-bid-modal').on('shown.bs.modal', function (e) {
          $('body').addClass('modal-open');
        });
    }

    var detailPlayerBidModal = function() {

        $(document).on('click', '.js-detail-player-bid', function(event) {
            // The X on a player removes that player, it does not open the bid
            if($(event.target).closest('.delete-confirmation-button').length) {
                return;
            }

            $('.js-edit-player-bid-modal #team_id').val($(this).data('team'));
            $('.js-detail-player-bid-modal #amount').val('');
            $('.js-detail-player-bid-modal .player-bid-modal-title').html($(this).data('player'))
            $('.js-detail-player-bid-modal .player-bid-modal-text').html($(this).data('club-short'));

            var tshirtClass = $('.js-detail-player-bid-modal .positionJs');
            removeTshirtClass(tshirtClass);
            tshirtClass.html($(this).data('position'));
            tshirtClass.addClass('is-'+$(this).data('position').toLowerCase());

            $('.js-detail-player-bid-modal').modal('show');


            $('.js-player-bid-edit-form').validate().resetForm();
            $('.js-edit-player-bid-modal .form-group').removeClass('is-invalid');
            $('.js-edit-player-bid-modal #player_id').val($(this).data('player-id'));
            $('.js-edit-player-bid-modal #team_id').val($(this).data('team'));
            $('.js-edit-player-bid-modal #amount').val(parseFloat($(this).data('bid')));
            $('.js-edit-player-bid-modal #old_amount').val(parseFloat($(this).data('bid')));
            $('.js-edit-player-bid-modal .player-bid-modal-title').html($(this).data('player'))
            $('.js-edit-player-bid-modal .player-bid-modal-text').html($(this).data('club-short'));
            var tshirtClass = $('.js-edit-player-bid-modal .positionJs');
            removeTshirtClass(tshirtClass);
            $('.js-edit-player-bid-modal .positionJs').html($(this).data('position'));
            $('.js-edit-player-bid-modal .positionJs').addClass('is-'+$(this).data('position').toLowerCase());

            $('.js-detail-player-bid-modal .delete-confirmation-button').attr('href',route('manage.division.team.contract.destroy', { division: Site.division.id, team: $(this).data('team'), player: $(this).data('player-id')}));
        });
    }

    var openPlayerEditModal = function() {

        $(document).on('click', '.edit-button-modal', function(event) {

            $(".js-detail-player-bid-modal").modal('toggle');
            $(".js-edit-player-bid-modal").modal('show');
        });
    }

     var editPlayerBid = function () {
        $('.js-player-bid-edit-form').validate(Global.buildValidateParams({
            rules: {
                'player_id': {
                    required: true,
                },
                'amount': {
                    required: true,
                    number: true,
                    min:0,
                    bidIncrement : true,
                    max: function() {
                        return parseFloat(Site.teamBudget) + parseFloat($('.js-edit-player-bid-modal #old_amount').val());
                    }
                },
                'old_amount': {
                    required: true,
                    number: true,
                },
            },
            messages: {
                amount: {
                    max : jQuery.validator.format("The remaining budget is £{0}m."),
                }
            },
            submitHandler: function(form) {
                sendForm(form, '.js-edit-player-bid-modal', this);
            }
        }));
    }

    var positionClick = function(){

        $(document).on('click', '.js-player-positions', function(e) {
            if(isMobileScreen()) {
                $('#full-screen-modal').modal('show');
            }
            $('.js-filter-position').val($(this).data('position')).trigger('change');
        });

        $('#full-screen-modal').on('shown.bs.modal', function (e) {
            $(".modal-card-body").scrollTop(0);
        })

        // The amount is ready to be typed over: number, Enter, done
        $(document).on('shown.bs.modal', '.js-create-player-bid-modal, .js-edit-player-bid-modal', function() {
            $(this).find('[name="amount"]').trigger('focus').trigger('select');
        });

        // Bootstrap lets the page scroll again after any window closes, also when the list is still open behind it
        $(document).on('hidden.bs.modal', '.nested-modal', function() {
            $('body').toggleClass('modal-open', $('.modal.show, .full-screen-modal.show').length > 0);
        });
    }

    var createPlayerBid = function () {
        $('.js-player-bid-create-form').validate(Global.buildValidateParams({
            rules: {
                'player_id': {
                    required: true,
                },
                'amount': {
                    required: true,
                    number: true,
                    min:0,
                    bidIncrement : true,
                    max: function() {
                        return parseFloat(Site.teamBudget);
                    }
                },
                'team_id': {
                    required: true,
                    number: true,
                },
                'club_id': {
                    required: true,
                    number: true,
                },
            },
            messages: {
                amount: {
                    max : jQuery.validator.format("The remaining budget is £{0}m."),
                }
            },
            submitHandler: function(form) {
                sendForm(form, '.js-create-player-bid-modal', this);
            }
        }));
    }

    var initSelect2 = function() {
        var options = {};
        if(isMobileScreen()) {
            options = { dropdownParent: $('#full-screen-modal') };
        }

        $('.js-select2').select2(options);

    }

    var getPosition = function(mystring) {
        return  Site.playerPositions[mystring].toLowerCase();
    }

    var removeTshirtClass = function(className){
        className.removeClass (function (index, className) {
            return (className.match (/\is\S+/g) || []).join(' ');
        });
    }

    // The list beside the pitch is as high as the pitch
    var matchHeights = function() {
        if($(window).width() > 991) {
            $('.player-data').height($('.js-left-pitch-area').height());
        }
    }

    var fitNames = function() {
        fitty('.player-wrapper-title', {
            minSize: 7,
            maxSize: 11
        });
    }

    var slimScroll = function(){

        if($(window).width() > 991) {

            $('.scrollbar').mCustomScrollbar({
                scrollButtons:{enable:true},
                theme:"light-thick",
                scrollbarPosition:"outside",
                mouseWheel:{ enable: true }
            });

            $(matchHeights);
        } else {
            $('.scrollbar').mCustomScrollbar("destroy");
        }
    }

   var pageLoad = function(){
        $(window).bind("load", function() {
            slimScroll();
        });

        $(window).on("orientationchange, resize", function(event) {
            slimScroll();
        });

        $(document).ready(fitNames);
   }

   var initMoibleOrDeskTop = function() {
        if(isMobileScreen()) {
            $('.js-player-filters').remove();
        } else {
            $('.full-screen-modal').remove();
        }
    }

    var isMobileScreen = function() {
        // the page has its own column for the list from 992 pixels (Bootstrap's "lg")
        return window.innerWidth < 992;
    }

    return {
        init: function() {
            initMoibleOrDeskTop();
            pageLoad();
            defaultFilterPlayer();
            initPlayerFilters();
            createPlayerBidModal();
            editPlayerBidModal();
            detailPlayerBidModal();
            openPlayerEditModal();
            removePlayer();
            editPlayerBid();
            createPlayerBid();
            positionClick();
            initSelect2();
            isMobileScreen();
            slimScroll();
            initFormValidationMethod();
        }
    };
}();

// Initialize when page loads
jQuery(function() {
    Players.init();
});
