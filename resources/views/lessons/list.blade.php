@extends('layout')

@section('content')

<section class="container">

@foreach ($lessons as $lesson)
        <article class="card my-3">
            <div class="card-title bg-secondary bg-gradient p-3 text-light d-flex justify-content-between">
               <h3>{{$lesson->name}}</h3>
                @if($lesson->orders_count === 0)
                    <a href="{{ route('lessons.destroy', $lesson) }}" title="Delete good" class="btn-danger py-1 px-2 justify-content-center text-decoration-none fs-4">&#x2620;</a>
                @endif
             </div>
                <div class="card-info">
                    <p class="card-text text-black-50"><span class="text-dark">About: </span>{{$lesson->description}}</p>
                    <p class="card-text text-black-50"><span class="text-dark">Video: </span>{{$lesson->video_link}}</p>
                    <p class="card-text text-danger d-flex justify-content-end">Hours: {{ $lesson->hours }}</p>
                </div>
            </div>
        </article>
@endforeach
    </section>
@endsection