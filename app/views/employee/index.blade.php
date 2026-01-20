@extends('layout')

@section('title','Employee Database')

@section('content')
<div class="toolbar">
    <div>
        <strong>Employee Database</strong><div class="muted">CRUD with MVC + Blade</div>
    </div>
    <a class="btn btn-success" href="index.php?action=create">+ Add Employee</a>
</div>

@if (!empty($error))
    <div style="margin:12px 0;padding:10px;border:1px solid #f5c2c7;background:#f8d7da;color:#842029;">
        <strong>Database not ready:</strong>
        <div style="margin-top:6px;">
            It looks like the <code>employees</code> table is missing. Import/run <code>setup.sql</code> in your database
            (and confirm <code>db.php</code> is pointing to the correct DB).
        </div>
        <div style="margin-top:6px;font-size:12px;opacity:.9;">
            Details: {{ $error }}
        </div>
    </div>
@endif

<ul>
@foreach ($employees as $e)
    <li class="employee">
        <div class="employee-head">
            <div>
                <strong>{{ $e['name'] }}</strong>
                <span class="muted">— {{ $e['title'] }}</span>
            </div>
            <div class="employee-actions">
                <a class="btn btn-primary" href="index.php?action=edit&id={{ $e['id'] }}">Edit</a>
                <a class="btn btn-danger" href="index.php?action=delete&id={{ $e['id'] }}" onclick="return confirm('Delete this employee?')">Delete</a>
            </div>
        </div>
        <div class="muted" style="margin-top:8px;">Skills:</div>
        <ul>
            @foreach (explode(',', $e['skills']) as $skill)
                <li>{{ trim($skill) }}</li>
            @endforeach
        </ul>
    </li>
@endforeach
</ul>
@endsection
