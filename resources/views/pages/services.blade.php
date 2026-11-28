@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Harborpack runs animal intake, foster placement, adoption matching, medical hold coordination, community spay/neuter vouchers, and donor stewardship across Western North Carolina.</p>
        <div class="grid-3">
            @foreach([
                ['animal-intake','Animal Intake','https://images.unsplash.com/photo-1548686304-89d188a8000c?auto=format&fit=crop&w=1600&q=80'],
                ['foster-placement','Foster Placement','https://images.unsplash.com/photo-1601758174114-e711c0cbaa69?auto=format&fit=crop&w=1600&q=80'],
                ['adoption-match','Adoption Match','https://images.unsplash.com/photo-1415369629372-26f2fe60c467?auto=format&fit=crop&w=1600&q=80'],
                ['medical-hold','Medical Hold Coordination','https://images.unsplash.com/photo-1516734212186-a967f81ad0d7?auto=format&fit=crop&w=1600&q=80'],
                ['spay-neuter-voucher','Spay/Neuter Voucher','https://images.unsplash.com/photo-1450778869180-41d0601e046e?auto=format&fit=crop&w=1600&q=80'],
                ['donor-stewardship','Donor Stewardship','https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=1600&q=80'],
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
