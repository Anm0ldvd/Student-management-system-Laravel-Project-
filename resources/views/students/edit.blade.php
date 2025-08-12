@extends('layout')

@section('content')
<form method="POST" action="{{ route('students.update', $student->id) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Name:</label>
        <input type="text" name="name" value="{{ $student->name }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Email:</label>
        <input type="email" name="email" value="{{ $student->email }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Course:</label>
        <input type="text" name="course" value="{{ $student->course }}" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Year:</label>
        <input type="number" name="year" value="{{ $student->year }}" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Update Student</button>
</form>
@endsection

