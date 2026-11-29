@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Larkwing provides pediatric ED pathways, inpatient admissions, specialty surgery OR coordination, respiratory care, family liaison updates, and discharge planning across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['pediatric-ed-pathway','Pediatric ED Pathway','https://images.unsplash.com/photo-1558618666-fcd25c85f82e?auto=format&fit=crop&w=1600&q=80'],
                ['inpatient-admission','Inpatient Admission','https://images.unsplash.com/photo-1584467735871-8e8578274891?auto=format&fit=crop&w=1600&q=80'],
                ['specialty-or-coord','Specialty OR Coord','https://images.unsplash.com/photo-1527613426602-eca45ddb3a3b?auto=format&fit=crop&w=1600&q=80'],
                ['respiratory-care','Respiratory Care','https://images.unsplash.com/photo-1516302752625-fcc3c50ae61f?auto=format&fit=crop&w=1600&q=80'],
                ['family-liaison-update','Family Liaison Update','https://images.unsplash.com/photo-1543286386-713bdd548da4?auto=format&fit=crop&w=1600&q=80'],
                ['discharge-planning','Discharge Planning','https://images.unsplash.com/photo-1666214280557-f1b502b0c4f1?auto=format&fit=crop&w=1600&q=80'],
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
