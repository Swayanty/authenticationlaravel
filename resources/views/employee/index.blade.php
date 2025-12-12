@extends('layouts.app')

@section('main-content')
<div class="container mt-4">
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <h1 class="mb-3">All Employees</h1>

  <!-- Show 'Add Employee' button only if the user is an admin -->
  @auth
    @if(auth()->user()->is_admin)
      <a href="{{ route('employee.create') }}" class="btn btn-warning mr-2">Add Employee</a>
      <a href="{{ route('salary.report') }}" class="btn btn-warning mr-2">Show salary Report</a>
    @endif
  @endauth

  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Age</th>
        <th>Salary</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Address</th>
        <th>Image</th>
        <th colspan="2">Actions</th>
      </tr>
    </thead>
    <tbody>
      @php $index = 1; @endphp
      @foreach($employees as $employee)
        <tr>
          <td>{{ $index++ }}</td>
          <td>{{ $employee->name }}</td>
          <td>{{ $employee->age }}</td>
          <td>{{ $employee->salary }}</td>
          <td>{{ $employee->email }}</td>
          <td>{{ $employee->phone }}</td>
          <td>
            <span class="short-text">{{ Str::limit($employee->address, 20) }}</span>
            <span class="full-text d-none">{{ $employee->address }}</span>
            @if(strlen($employee->address) > 20)
                <a href="javascript:void(0);" class="show-more">Show More</a>
            @endif
          </td>
          <td>
            @if($employee->image)
              <img src="{{ asset('uploads/'.$employee->image) }}" width="80" height="80">
            @else
              N/A
            @endif
          </td>

          <!-- Show Edit and Delete buttons only for admin users -->
          @auth
            @if(auth()->user()->is_admin)
              <td>
                <a href="{{ route('employee.edit', $employee->slug) }}" class="btn btn-warning btn-sm">Edit</a>
              </td>
              <td>
                <a href="{{ route('employee.delete', $employee->slug) }}" class="btn btn-danger btn-sm"
                   onclick="return confirm('Are you sure to delete?')">Delete</a>
              </td>
            @else
              <td colspan="2"></td> <!-- No Edit/Delete buttons for regular users -->
            @endif
          @endauth
        </tr>
      @endforeach
    </tbody>
  </table>

  <div class="d-flex justify-content-center">
    {{ $employees->links('pagination::bootstrap-5') }}
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.show-more').forEach(function(link) {
        link.addEventListener('click', function() {
            const td = this.parentElement;
            td.querySelector('.short-text').classList.toggle('d-none');
            td.querySelector('.full-text').classList.toggle('d-none');

            this.innerText = this.innerText === 'Show More' ? 'Show Less' : 'Show More';
        });
    });
});
</script>

@endsection
