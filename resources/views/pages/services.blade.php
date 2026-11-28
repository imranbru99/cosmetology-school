@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Velvetcoil offers full cosmetology diplomas, esthetics tracks, nail tech programs, board exam coaching, student clinic services, and continuing education workshops across Middle Tennessee.</p>
        <div class="grid-3">
            @foreach([
                ['cosmetology-diploma','Cosmetology Diploma','https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=1600&q=80'],
                ['esthetics-track','Esthetics Track','https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=1600&q=80'],
                ['nail-tech-program','Nail Tech Program','https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=1600&q=80'],
                ['board-exam-coaching','Board Exam Coaching','https://images.unsplash.com/photo-1595476108010-b4d1f102b1b1?auto=format&fit=crop&w=1600&q=80'],
                ['student-clinic-service','Student Clinic Service','https://images.unsplash.com/photo-1516975080664-ed2fc6a32937?auto=format&fit=crop&w=1600&q=80'],
                ['ce-workshop','CE Workshop','https://images.unsplash.com/photo-1522335789203-aabd92fc6283?auto=format&fit=crop&w=1600&q=80'],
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
