<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class SalaryReportController extends Controller
{
    public function index()
    {
        // Get all employees
        $employees = Employee::all();

        // Calculate total salary
        $totalSalary = $employees->sum('salary');

        // Calculate average salary
        $averageSalary = $employees->avg('salary');

        // Filter employees with salary above $30,000
        $highEarners = $employees->filter(fn($e) => $e->salary > 30000);

        // Get names of all employees
        $employeeNames = $employees->pluck('name');

        // Pass data to the view
        return view('salary_report.index', compact('totalSalary', 'averageSalary', 'highEarners', 'employeeNames'));
    }
}
