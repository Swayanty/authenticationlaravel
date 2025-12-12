@extends('layouts.app')

@section('main-content')
<div class="container mt-5">
  <h1>Edit employee</h1>

  <form action="{{ route('employee.update', $employee->slug) }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
      <label>Name</label>
      <input type="text" name="name" class="form-control" value="{{ old('name', $employee->name) }}">
    </div>

    <div class="form-group">
      <label>Age</label>
      <input type="number" name="age" class="form-control" value="{{ old('age', $employee->age) }}">
    </div>
      <div class="form-group">
      <label>Salary</label>
      <input type="number" name="salary" class="form-control" value="{{ old('salary', $employee->salary) }}">
    </div>

    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" class="form-control" value="{{ old('email', $employee->email) }}">
    </div>

    <div class="form-group">
      <label>Phone</label>
      <input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone) }}">
    </div>

    <div class="form-group">
      <label>Address</label>
      <input type="text" name="address" class="form-control" value="{{ old('address', $employee->address) }}">
    </div>

    <div class="form-group">
      <label>Image</label>
      <input type="file" name="image" class="form-control">
      @if($employee->image)
        <img src="{{ asset('uploads/'.$employee->image) }}" width="80" height="80" class="mt-2">
      @endif
    </div>

    <button type="submit" class="btn btn-primary">Update</button>
  </form>
</div>

@endsection
