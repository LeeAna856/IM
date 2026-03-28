@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Student Details</h1>
    <a href="{{ route('students.index') }}" class="btn btn-secondary mb-3">Back to List</a>

    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <td>{{ $student->id }}</td>
        </tr>
        <tr>
            <th>Full Name</th>
            <td>{{ $student->first_name }} {{ $student->middle_name }} {{ $student->last_name }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $student->email }}</td>
        </tr>
        <tr>
            <th>Phone Number</th>
            <td>{{ $student->phone_number }}</td>
        </tr>
        <tr>
            <th>Date of Birth</th>
            <td>{{ $student->date_of_birth }}</td>
        </tr>
        <tr>
            <th>Gender</th>
            <td>{{ $student->gender }}</td>
        </tr>
        <tr>
            <th>Course</th>
            <td>{{ $student->course }}</td>
        </tr>
        <tr>
            <th>Year Level</th>
            <td>{{ $student->year_level }}</td>
        </tr>
        <tr>
            <th>Address</th>
            <td>{{ $student->address }}</td>
        </tr>
        <tr>
            <th>Created At</th>
            <td>{{ $student->created_at }}</td>
        </tr>
        <tr>
            <th>Updated At</th>
            <td>{{ $student->updated_at }}</td>
        </tr>
    </table>
</div>
@endsection