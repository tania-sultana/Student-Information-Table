@extends('layouts.app')
@section('content')
    <div class="container ">
        <div class="mt-5 d-flex justify-content-center ">
            <h1 class="fw-bold">Student List</h1>
        </div>
        <div class="d-flex justify-content-end my-3">
            <a href="{{ route('student.create') }}" class="btn btn-primary">Add Student</a>
        </div>

        @if (session('success'))
            <div id="successMessage" class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif


        <table class="table w-100 text-center align-middle">
            <thead class="">
                <tr>
                    <th>Serial No</th>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Roll</th>
                    <th>Address</th>
                    <th>Phone</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students ?? [] as $key => $student)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>
                            <img src="{{ asset('assets/images/students/' . ($student->image ?? 'default.jpg')) }}"
                                class="rounded user-image" alt="{{ $student->name }}">
                        </td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->roll }}</td>
                        <td>{{ $student->address }}</td>
                        <td>{{ $student->phone }}</td>
                        <td>
                            <a href="{{ route('student.edit', $student->id) }}" class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('student.delete', $student->id) }}" method="POST"
                                class="d-inline-block"
                                onsubmit="return confirm('Are you sure you want to delete this student?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
