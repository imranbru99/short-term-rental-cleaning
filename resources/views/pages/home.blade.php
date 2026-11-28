@extends('layouts.app')

@section('title', 'Turnnest Clean')
@section('meta_description', 'Austin STR turnovers with linen swaps, restock notes, and photo checklists — ERP-tracked so hosts know the unit is guest-ready before the next check-in.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Turnnest<br>Clean</h1>
        <p>Austin STR turnovers with linen swaps, restock notes, and photo checklists — ERP-tracked so hosts know the unit is guest-ready before the next check-in.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a turnover</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View STR cleaning services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Turnnest handles same-day turnovers, deep cleans, linen swaps, mid-stay refreshes, and owner quality checks for short-term rentals across Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['same-day-turnover','Same-Day Turnover','Photo-proven guest resets.','https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1600&q=80'],
                ['linen-swap','Linen Swap','Tracked sheets and towels.','https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1600&q=80'],
                ['deep-clean','Deep Clean','Seasonal reset beyond the turn.','https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Austin hosts book Turnnest</h2>
        <p class="lede">Cleaners who treat the next guest review as the product — with photos that prove the turn happened.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Photo checklists</h3>
                <p>Beds, baths, and kitchens documented before checkout confirmation.</p>
            </div>
            <div class="panel">
                <h3>Linen + restock notes</h3>
                <p>Towels, toiletries, and coffee tracked per property.</p>
            </div>
            <div class="panel">
                <h3>ERP-run turns</h3>
                <p>Calendars, invoices, and supplies on one job record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Turnnest ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>54</strong> Turns/week</div>
                    <div class="metric"><strong>$78k</strong> Pipeline</div>
                    <div class="metric"><strong>210</strong> Linen sets</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
