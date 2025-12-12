@extends('layouts.app')

@section('main-content')

<div class="container mt-5">
  <h1 class="mb-4">Salary Report</h1>

  <!-- Total Salary -->
  <div class="mb-3">
    <strong>Total Salary:</strong> ${{ number_format($totalSalary, 2) }}
  </div>

  <!-- Average Salary -->
  <div class="mb-3">
    <strong>Average Salary:</strong> ${{ number_format($averageSalary, 2) }}
  </div>

  <!-- Employees with Salary > 30,000 -->
  <div class="mb-3">
    <strong>Employees earning above $30,000:</strong>
    <ul>
      @foreach($highEarners as $employee)
        <li>{{ $employee->name }} - ${{ number_format($employee->salary, 2) }}</li>
      @endforeach
    </ul>
  </div>

  <!-- All Employee Names -->
  <div class="mb-3">
    <strong>Employee Names:</strong>
    <ul>
      @foreach($employeeNames as $name)
        <li>{{ $name }}</li>
      @endforeach
    </ul>
  </div>
</div>

@endsection
