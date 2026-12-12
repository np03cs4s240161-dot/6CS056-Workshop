@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="page-header">
        <div>
            <p class="eyebrow">Catalogue</p>
            <h1>Courses</h1>
        </div>
        <a href="{{ route('courses.create') }}" class="btn">Create course</a>
    </div>

    <div class="form-group list-search">
        <label for="course-search">Search courses</label>
        <input type="search" id="course-search" class="form-control" placeholder="Search by course name…"
               data-url="{{ route('courses.search') }}" aria-controls="course-results">
    </div>
    <p id="course-feedback" class="list-feedback" role="status"></p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Duration</th>
                    <th scope="col">Fee</th>
                    <th scope="col">Difficulty</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="actions-column">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td class="primary-cell">{{ $course->name }}</td>
                        <td>{{ $course->duration }} weeks</td>
                        <td>{{ number_format((float) $course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>
                            <span class="status {{ $course->is_active ? 'status-active' : 'status-inactive' }}">
                                {{ $course->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td>
                            <x-record-actions resource="courses" :record="$course" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-state">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <template id="course-row">
        <tr>
            <td></td>
            <td class="primary-cell"></td>
            <td></td>
            <td></td>
            <td></td>
            <td><span class="status"></span></td>
            <td><x-record-actions resource="courses" record="__record__" /></td>
        </tr>
    </template>
    <script type="module" src="{{ asset('js/course-search.js') }}"></script>
@endsection
