@extends('layout')
@section('title','Edit Employees')
@section('content')
<div class="toolbar">
    <div>
        <strong>Edit Employee</strong><div class="muted">Update the record</div>
    </div>
    <a class="btn" href="index.php">Back</a>
</div>

<form class="grid" action="index.php?action=update" method="post">
    <input name="id" type="hidden" value="{{ $employee['id']}}"/>
    <div class="row">
        <label>Name</label>
        <input name="name" value="{{ $employee['name']}}"/>
    </div>
    <div class="row">
        <label>Job Title</label>
        <input name="title" value="{{ $employee['title']}}"/>
    </div>
    <div class="row">
        <label>Skills (comma separated)</label>
        <input name="skills" value="{{ $employee['skills']}}"/>
    </div>
    <div>
        <button class="btn btn-primary" type="submit">Update</button>
    </div>
</form>
@endsection
