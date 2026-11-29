@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Margincove provides intake briefs, chapter-match desks, prose itinerary stacks, desk lodging logistics, draft packet routing, and retreat-week support across Taos writing therapy corridors.</p>
        <div class="grid-3">
            @foreach([
                ['intake-brief','Intake Brief','https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?auto=format&fit=crop&w=1600&q=80'],
                ['chapter-match-desk','Chapter Match Desk','https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=1600&q=80'],
                ['prose-itinerary','Prose Itinerary','https://images.unsplash.com/photo-1452860606245-08befc0ff44b?auto=format&fit=crop&w=1600&q=80'],
                ['desk-lodging','Desk Lodging','https://images.unsplash.com/photo-1505686994434-297fdb3edbc1?auto=format&fit=crop&w=1600&q=80'],
                ['draft-packet','Draft Packet','https://images.unsplash.com/photo-1511467687858-23d96c32e4ae?auto=format&fit=crop&w=1600&q=80'],
                ['retreat-week-support','Retreat-Week Support','https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1600&q=80'],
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
