@extends('layouts.app')

@section('title','User')

@section('content')

<h3>Data User</h3>

<table id="tableUser" class="table table-bordered">
<thead>
<tr>
    <th>No</th>
    <th>Email</th>
    <th>Nama</th>
</tr>
</thead>

<tbody>
@foreach($users as $i => $u)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $u->email }}</td>
    <td>{{ $u->name }}</td>
</tr>
@endforeach
</tbody>

</table>

@endsection

@push('scripts')
<script>
$(document).ready(function(){
    $('#tableUser').DataTable();
});
</script>
@endpush