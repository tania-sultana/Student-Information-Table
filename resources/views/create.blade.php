@extends('layouts.app')

@section('content')
    <div class="container ">
        <div class="mt-5 d-flex justify-content-center">
            <h2 class="fw-bold">Add New Student</h2>
        </div>

        <div class="d-flex justify-content-end my-3">
            <a href="{{ route('student.index') }}" class="btn btn-primary">Back to List</a>
        </div>

        <form action="{{ route('student.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">

                <div class="col-md-6 col-sm-12 mb-3">
                    <label for="image" class="form-label fw-semibold">Image</label>
                    <input type="file" name="image" id="image" class="form-control">
                    @error('image')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-6 col-sm-12 mb-3">
                    <label for="name" class="form-label fw-semibold">Name</label>
                    <input type="text" name="name" id="name" class="form-control"
                        placeholder="Enter student name">
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-6 col-sm-12 mb-3">
                    <label for="roll" class="form-label fw-semibold">Roll</label>
                    <input type="text" name="roll" id="roll" class="form-control"
                        placeholder="Enter roll number">
                    @error('roll')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-6 col-sm-12 mb-3">
                    <label for="address" class="form-label fw-semibold">Address</label>
                    <input type="text" name="address" id="address" class="form-control" placeholder="Enter address">
                    @error('address')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="col-md-6 col-sm-12 ">
                    <label for="phone" class="form-label fw-semibold">Phone</label>
                    <input type="text" name="phone" id="phone" class="form-control"
                        placeholder="Enter phone number">
                    @error('phone')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="d-flex justify-content-end mb-3">
                    <button type="submit" class="btn btn-success">Save </button>
                </div>

            </div>
        </form>


    </div>
@endsection
