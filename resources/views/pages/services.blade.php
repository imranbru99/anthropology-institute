@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Anthrospan offers Anthropology Skills Diagnostic, Ethnographic Data Coaching, Cultural Literacy Block, Santa Fe Trail Field Lab, Anthropology Field Cohort, and Ethnography Lead Progress Review across Santa Fe, Eldorado, Los Alamos, Taos & Northern New Mexico.</p>
        <div class="grid-3">
            @foreach([
                ['anthropology-skills-diagnostic','Anthropology Skills Diagnostic','https://images.unsplash.com/photo-1518533969194-3d859f1a9b68?auto=format&fit=crop&w=1600&q=80'],
                ['ethnographic-data-coaching','Ethnographic Data Coaching','https://images.unsplash.com/photo-1500530855697-b586d7ba3b2d?auto=format&fit=crop&w=1600&q=80'],
                ['cultural-literacy-block','Cultural Literacy Block','https://images.unsplash.com/photo-1476514525535-07fb3b4e736a?auto=format&fit=crop&w=1600&q=80'],
                ['santa-fe-trail-field-lab','Santa Fe Trail Field Lab','https://images.unsplash.com/photo-1559027615-cd071f6e638c?auto=format&fit=crop&w=1600&q=80'],
                ['anthropology-field-cohort','Anthropology Field Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['ethnography-lead-progress-review','Ethnography Lead Progress Review','https://images.unsplash.com/photo-1503676151724-2577492512d9?auto=format&fit=crop&w=1600&q=80'],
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
