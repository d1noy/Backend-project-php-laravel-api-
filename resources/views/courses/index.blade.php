@extends('layout')

@section('content')

    <div class="container py-5">
        <h1 class="mb-4">Курсы</h1>
        <a href="{{ route('courses.create') }}">Создать курс</a>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle fs-5">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Hours</th>
                        <th>Price</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($course as $courses)

                        <tr>
                            <td>{{$courses->id}}</td>
                            <td>{{$courses->name}}</td>
                            <td>{{$courses->description}}</td>
                            <td>{{$courses->hours}}</td>
                            <td>{{$courses->price}}</td>
                            <td>{{$courses->start_date}}</td>
                            <td>{{$courses->end_date}}</td>
                            <td class="text-end">
                                <div class="btn-group" role="group">
                                    <a href="{{route('lessons.index', $courses)}}" type="button"
                                        class="btn btn-lg btn-outline-primary no-reverse">
                                        <img src="assets/img/icons/eye.svg" alt="eye" class="action-image">
                                    </a>
                                    <a href="{{route('courses.edit', $courses)}}" type="button"
                                        class="btn btn-lg btn-outline-success no-reverse">
                                        <img src="assets/img/icons/pencil.svg" alt="eye" class="action-image">
                                    </a>
                                    <a href="{{ route('courses.destroy', $courses) }}" type="button"
                                        class="btn btn-lg btn-outline-danger no-reverse">
                                        <img src="assets/img/icons/trash.svg" alt="eye" class="action-image">
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach

        </div>
    </div>
    </tbody>
    </table>
    <div>
        {{ $course->links() }}
    </div>
@endsection