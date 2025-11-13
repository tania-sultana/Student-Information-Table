@extends('layouts.app')
@section('content')
<div class="container mt-5">
   <div class="d-flex justify-content-between">
     <h2 class="fw-bold mb-3">Edit Student</h2>

    <a href="{{ route('student.index') }}" class="btn btn-primary mb-3">Back to List</a>
   </div>

    <form action="{{ route('student.update', $student->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('GET')

        <div class="row">

            <div class="col-md-6 mb-3">
                <label for="name" class="form-label fw-semibold">Name</label>
                <input type="text" name="name" id="name" class="form-control" value="{{$student->name}}">
                @error('name')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="roll" class="form-label fw-semibold">Roll</label>
                <input type="text" name="roll" id="roll" class="form-control" value="{{$student->roll }}">
                @error('roll')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="address" class="form-label fw-semibold">Address</label>
                <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $student->address) }}">
                @error('address')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="phone" class="form-label fw-semibold">Phone</label>
                <input type="text" name="phone" id="phone" class="form-control" value="{{$student->phone }}">
                @error('phone')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="image" class="form-label fw-semibold">Image</label>
                <input type="file" name="image" id="image" class="form-control">
                @if($student->image)
                    <img src="{{ asset('assets/images/students/' . $student->image) }}" alt="Student" width="100" class="mt-2">
                @endif
                @error('image')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="col-12 d-flex justify-content-end">
                <button type="submit" class="btn btn-success">Update Student</button>
            </div>

        </div>
    </form>
</div>
@endsection
