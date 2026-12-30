@extends('public-website.layouts.default')

@section('page-title', 'Contact')
@section('page-lead', 'We are happy to help with your league or your auction.')
@section('page-art', 'talk')

@section('content')
<div class="wrap ct">
    <section>
        <span class="ck" data-shirt="{{ $club['shirt'] ?? 'claret-sleeves' }}" data-num="1"></span>
        <div>
            <h2>Customer service and games enquiries</h2>
            <p>Leagues, auctions, payments and accounts</p>
            <p><a href="mailto:auctionsupport@fantasyleague.com">auctionsupport@fantasyleague.com</a></p>
        </div>
    </section>
    <section>
        <span class="ck" data-shirt="royal-halves" data-num="10"></span>
        <div>
            <h2>Commercial and partner enquiries</h2>
            <p>Partners, press and sponsors</p>
            <p><a href="mailto:corporate@fantasyleague.com">corporate@fantasyleague.com</a></p>
        </div>
    </section>
</div>
@endsection
