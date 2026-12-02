@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Masscomforge offers Mass Media Skills Diagnostic, Audience Metrics Coaching, Broadcast Script Block, University Park Studio Lab, Mass Comm Scholar Cohort, and Program Director Progress Review across Los Angeles, Downtown, USC, Koreatown & Greater LA.</p>
        <div class="grid-3">
            @foreach([
                ['mass-media-skills-diagnostic','Mass Media Skills Diagnostic','https://images.unsplash.com/photo-1611162616475-46b635cb6858?auto=format&fit=crop&w=1600&q=80'],
                ['audience-metrics-coaching','Audience Metrics Coaching','https://images.unsplash.com/photo-1598897126739-66db1ad93c40?auto=format&fit=crop&w=1600&q=80'],
                ['broadcast-script-block','Broadcast Script Block','https://images.unsplash.com/photo-1574717196671-2d075d3f961f?auto=format&fit=crop&w=1600&q=80'],
                ['university-park-studio-lab','University Park Studio Lab','https://images.unsplash.com/photo-1615879570892-4d9437781299?auto=format&fit=crop&w=1600&q=80'],
                ['mass-comm-scholar-cohort','Mass Comm Scholar Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['program-director-progress-review','Program Director Progress Review','https://images.unsplash.com/photo-1576090539228-017a6d810e9b?auto=format&fit=crop&w=1600&q=80'],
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
