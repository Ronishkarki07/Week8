@extends('layouts.master')
{{-- This tells Blade to use master.blade.php --}}

@section('content')
{{-- This fills @yield('content') --}}

<a href="?page=create">Add Student</a>

<table border="1">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Actions</th>
</tr>

@foreach($students as $s)
<tr>
    <td>{{ $s['name'] }}</td>
    <td>{{ $s['email'] }}</td>
    <td>{{ $s['course'] }}</td>
    <td>
        <a href="?page=edit&id={{ $s['id'] }}">Edit</a>
        |
        <a href="?page=delete&id={{ $s['id'] }}">Delete</a>
    </td>
</tr>
@endforeach

</table>

@endsection
