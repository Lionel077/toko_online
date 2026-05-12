@extends('backend.layouts.app')

    @section('content')

    <h3>Halaman Beranda</h3>
    <p>Selamat datang di dashboard admin</p>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Posisi</th>
                <th>Office</th>
                <th>Age</th>
                <th>Start date</th>
                <th>Salary</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Tiger Nixon</td>
                <td>System Architect</td>
                <td>Edinburgh</td>
                <td>61</td>
                <td>2011/04/25</td>
                <td>$320,800</td>
            </tr>
        </tbody>
    </table>

    @endsection