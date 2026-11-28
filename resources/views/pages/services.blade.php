@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Turnnest handles same-day turnovers, deep cleans, linen swaps, mid-stay refreshes, and owner quality checks for short-term rentals across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['same-day-turnover','Same-Day Turnover','https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1600&q=80'],
                ['deep-clean','Deep Clean','https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1600&q=80'],
                ['linen-swap','Linen Swap','https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=1600&q=80'],
                ['mid-stay-refresh','Mid-Stay Refresh','https://images.unsplash.com/photo-1560448204-61dc36dc98c8?auto=format&fit=crop&w=1600&q=80'],
                ['owner-quality-check','Owner Quality Check','https://images.unsplash.com/photo-1584622650111-993a426fbf0a?auto=format&fit=crop&w=1600&q=80'],
                ['offsite-laundry','Offsite Laundry','https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
