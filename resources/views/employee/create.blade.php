@extends('layouts.app')

@section('main-content')
<div class="container mt-5">
  <h1>Add employee</h1>

  <form action="{{ route('employee.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="form-group">
      <label>Name</label>
      <input type="text" name="name" class="form-control {{ $errors->first('name') ? 'is-invalid' : '' }}" value="{{ old('name') }}">
      @error('name')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label>Age</label>
      <input type="number" name="age" class="form-control {{ $errors->first('age') ? 'is-invalid' : '' }}" value="{{ old('age') }}">
      @error('age')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label>Salary</label>
      <input type="number" name="salary" class="form-control {{ $errors->first('salary') ? 'is-invalid' : '' }}" value="{{ old('salary') }}">
      @error('salary')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label>Email</label>
      <input type="email" name="email" class="form-control {{ $errors->first('email') ? 'is-invalid' : '' }}" value="{{ old('email') }}">
      @error('email')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label>Phone</label>
      <input type="text" name="phone" class="form-control {{ $errors->first('phone') ? 'is-invalid' : '' }}" value="{{ old('phone') }}">
      @error('phone')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <div class="form-group">
      <label>Address</label>
      <input type="text" name="address" class="form-control {{ $errors->first('address') ? 'is-invalid' : '' }}" value="{{ old('address') }}">
      @error('address')<div class="text-danger">{{ $message }}</div>@enderror
    </div>



    <div class="form-group">
      <label>Image</label>
      <input type="file" name="image" class="form-control {{ $errors->first('image') ? 'is-invalid' : '' }}">
      @error('image')<div class="text-danger">{{ $message }}</div>@enderror
    </div>

    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>

@endsection
