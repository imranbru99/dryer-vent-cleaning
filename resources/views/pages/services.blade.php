@extends('layouts.app')
@section('title', 'Dryer Vent Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ventwright handles residential cleaning, camera inspections, multifamily stacks, booster fans, exterior caps, and light commercial laundry across Columbus and Central Ohio.</p>
        <div class="grid-3">
            @foreach([
                ['residential-vent-cleaning','Residential Dryer Vent Cleaning','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1200&q=80'],
                ['camera-inspection','Camera Vent Inspections','https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1200&q=80'],
                ['multifamily-laundry','Multifamily Laundry Stacks','https://images.unsplash.com/photo-1460317440166-cc28afee0d78?auto=format&fit=crop&w=1200&q=80'],
                ['booster-fan-service','Booster Fans & Long Runs','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80'],
                ['exterior-cap-repair','Exterior Caps & Terminations','https://images.unsplash.com/photo-1563453392212-326f5e854473?auto=format&fit=crop&w=1200&q=80'],
                ['commercial-laundry','Light Commercial Laundry','https://images.unsplash.com/photo-1600489000022-c2086d79f9d4?auto=format&fit=crop&w=1200&q=80'],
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
