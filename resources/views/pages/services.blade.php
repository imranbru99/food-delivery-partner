@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Routecove offers restaurant partner onboarding, last-mile delivery, scheduled catering drops, courier shift staffing, branded bag programs, and route analytics across metro Austin.</p>
        <div class="grid-3">
            @foreach([
                ['partner-onboarding','Partner Onboarding','https://images.unsplash.com/photo-1576866209830-589e1bfbaa4d?auto=format&fit=crop&w=1600&q=80'],
                ['last-mile-delivery','Last-Mile Delivery','https://images.unsplash.com/photo-1556741533-6e6a62bd8b49?auto=format&fit=crop&w=1600&q=80'],
                ['catering-drop','Catering Drops','https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1600&q=80'],
                ['courier-staffing','Courier Staffing','https://images.unsplash.com/photo-1556740749-887f6717d7e4?auto=format&fit=crop&w=1600&q=80'],
                ['branded-bags','Branded Bag Program','https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=1600&q=80'],
                ['route-analytics','Route Analytics','https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1600&q=80'],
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
