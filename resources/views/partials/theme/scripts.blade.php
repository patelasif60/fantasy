{{-- The shirts and pictures of the design. $club: the manager's team and the other teams in the league --}}
<script>window.FLClub = @json($club ?? ['teams' => []]);</script>
<script src="{{ asset('theme/js/kit.js') }}"></script>
<script src="{{ asset('theme/js/club.js') }}"></script>
