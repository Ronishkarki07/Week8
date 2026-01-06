@extends('layouts.master')

@section('content')

<h3>Add Student</h3>

<form method="post" action="?page=store">

    <label>Name</label><br>
    <input type="text" name="name"><br><br>

    <label>Email</label><br>
    <input type="email" name="email"><br><br>

    <label>Course</label><br>
    <input type="text" name="course"><br><br>

    <button type="submit">Add Student</button>
</form>

@endsection
