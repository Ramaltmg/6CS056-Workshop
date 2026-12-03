
@extends('layouts.app')

@section('title', 'Students')

@section('content')

<h1>Students</h1>

{{-- Only admin can add students --}}
@if(auth()->user()->role === 'admin')
    <a href="{{ route('students.create') }}">Add Student</a>
@endif

@if(session('success'))
    <x-alert type="success">
        {{ session('success') }}
    </x-alert>
@endif

<table border="1">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Date of Birth</th>

            @if(auth()->user()->role === 'admin')
                <th>Actions</th>
            @endif
        </tr>
    </thead>

    <tbody>
        @foreach($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td>{{ $student->address }}</td>
                <td>{{ $student->date_of_birth }}</td>

                {{-- Only admin can edit or delete --}}
                @if(auth()->user()->role === 'admin')
                    <td>
                        <a href="{{ route('students.edit', $student->id) }}">
                            Edit
                        </a>

                        <form
                            action="{{ route('students.destroy', $student->id) }}"
                            method="POST"
                            style="display:inline;"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                onclick="return confirm('Are you sure you want to delete this student?')"
                            >
                                Delete
                            </button>
                        </form>
                    </td>
                @endif
            </tr>
        @endforeach
    </tbody>
</table>

@endsection
