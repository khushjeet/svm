@extends('layouts.app')

@section('content_one')
<div class="d-flex justify-content-center" style="margin-top: auto; margin-bottom: auto; height: 1200px;">
    <div class="col-md-10">
        <div class="card shadow-sm">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2>Subjects List</h2>
                    <a class="btn btn-primary" href="{{ route('subjects.create') }}">+ Add Subject</a>
                </div>

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                {{-- 🔍 Single Search --}}
                <div class="mb-4">
                    <input type="text" id="searchInput" class="form-control" placeholder="Search by Subject or Class...">
                </div>

                {{-- 📋 Table --}}
                <div class="table-responsive">
                    <table class="table table-bordered" id="subjectsTable">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Subject Code</th>
                                <th class="searchable">Subject</th>
                                <th class="searchable">Class (Words)</th>
                                <th class="searchable">Class (Number)</th>
                                <th>Session</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse ($subjects as $subject)
                            <tr>
                                <td>{{ $subject->id }}</td>
                                <td>{{ $subject->subject_code }}</td>
                                <td class="searchable">{{ $subject->subject }}</td>
                                <td class="searchable">{{ $subject->class_name_in_words }}</td>
                                <td class="searchable">{{ $subject->class_name_in_number }}</td>
                                <td>{{ $subject->session }}</td>
                                <td>
                                    <a class="btn btn-sm btn-info" href="{{ route('subjects.edit', $subject->id) }}">Edit</a>
                                    <form action="{{ route('subjects.destroy', $subject->id) }}" method="POST" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7">No subjects found.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchInput');
        const rows = document.querySelectorAll('#subjectsTable tbody tr');

        searchInput.addEventListener('input', function () {
            const filter = searchInput.value.toLowerCase();

            rows.forEach(row => {
                const searchableCells = row.querySelectorAll('.searchable');
                const match = Array.from(searchableCells).some(cell =>
                    cell.textContent.toLowerCase().includes(filter)
                );
                row.style.display = match ? '' : 'none';
            });
        });
    });
</script>
