@extends('layout')

@section('content')
<div class="container py-5">
        <h1 class="mb-4">Goods of category: <span>{{ $course->name }}</span></h1>
        <div class="d-flex justify-content-end mb-4">
            <a href="{{ route('lessons.create', $course) }}" class="btn btn-primary fs-3">Add good</a>
        </div>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle fs-5">
                <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Video</th>
                    <th>Hours</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>

            @foreach ($lessons as $lesson)
                <tr>
                    <td>{{$lesson->id}}</td>
                    <td>{{$lesson->name}}</td>
                    <td>{{$lesson->description}}</td>
                    <td>{{$lesson->video_link}}</td>
                    <td>{{$lesson->hours}}</td>
                    <td class="text-end">
                        <div class="btn-group" role="group">
                            <a href="{{ route('lessons.list', $lesson) }}"  type="button" class="btn btn-lg btn-outline-primary no-reverse">
                                <img src="{{ asset('assets/img/icons/eye.svg') }}" alt="eye" class="action-image">
                            </a>
                            <a href="{{route('lessons.edit', $lesson)}}"  type="button" class="btn btn-lg btn-outline-success no-reverse">
                                <img src="{{ asset('assets/img/icons/pencil.svg') }}" alt="eye" class="action-image">
                            </a>
                            @if ($lesson->orders_count === 0)
                            <a href="{{ route('lessons.destroy', $lesson) }}" type="button" class="btn btn-lg btn-outline-danger no-reverse">
                                <img src="{{ asset('assets/img/icons/trash.svg') }}" alt="eye" class="action-image">
                            </a>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection