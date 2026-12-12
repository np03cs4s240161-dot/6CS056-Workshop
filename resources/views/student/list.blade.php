@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="page-header">
        <div>
            <p class="eyebrow">Records</p>
            <h1>Students</h1>
        </div>
        <a href="{{ route('students.create') }}" class="btn">Create student</a>
    </div>

    <div class="form-group list-search">
        <label for="student-search">Search students</label>
        <input type="search" id="student-search" class="form-control" placeholder="Search by name or email…"
               data-url="{{ route('students.data') }}" aria-controls="student-table-body">
    </div>
    <p id="student-feedback" class="list-feedback" role="status"></p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Phone</th>
                    <th scope="col" class="actions-column">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body"></tbody>
        </table>
    </div>

    <nav id="student-pagination" class="pagination" aria-label="Student pages">
        <button type="button" id="student-previous" class="btn btn-secondary" disabled>Previous</button>
        <span id="student-page" aria-live="polite">Page 1</span>
        <button type="button" id="student-next" class="btn btn-secondary" disabled>Next</button>
    </nav>

    <template id="student-row">
        <tr>
            <td></td>
            <td class="primary-cell"></td>
            <td><a></a></td>
            <td></td>
            <td><x-record-actions resource="students" record="__record__" /></td>
        </tr>
    </template>
    <script type="module" src="{{ asset('js/student-list.js') }}"></script>
@endsection
