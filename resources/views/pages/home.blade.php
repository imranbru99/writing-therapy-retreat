@extends('layouts.app')

@section('title', 'Margincove Chapter Desk')
@section('meta_description', 'Taos writing therapy with chapter boards, desk-suite windows, and draft holds on one chart - not a flyer that loses the next prompt wing.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Margincove<br>Chapter Desk</h1>
        <p>Taos writing therapy with chapter boards, desk-suite windows, and draft holds on one chart - not a flyer that loses the next prompt wing.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan writing retreat</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse writing services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Margincove provides intake briefs, chapter-match desks, prose itinerary stacks, desk lodging logistics, draft packet routing, and retreat-week support across Taos writing therapy corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','Chapter and desk first.','https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80'],
                ['chapter-match-desk','Chapter Match Desk','Chapter notes before deposits.','https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=1600&q=80'],
                ['prose-itinerary','Prose Itinerary','Days through last checkout close.','https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Taos travelers choose Margincove</h2>
        <p class="lede">A writing therapy desk that treats intake briefs, desk suites, and chapter lodging as one continuum guests can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Chapter boards that stick</h3>
                <p>Desk notes and draft windows live with the stay.</p>
            </div>
            <div class="panel">
                <h3>Desk windows that do not drift</h3>
                <p>Retreat holds sit beside prompt maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run writing therapy retreat ops</h3>
                <p>Stays, kit packs, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Margincove ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>17</strong> Writing stays in pipeline</div>
                    <div class="metric"><strong>$710k</strong> Booking pipeline</div>
                    <div class="metric"><strong>11</strong> Open intake slots</div>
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
