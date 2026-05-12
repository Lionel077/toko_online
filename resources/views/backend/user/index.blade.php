@extends('backend.layouts.app')

@section('content')

<h3>Data User</h3>

<button onclick="tambahUser()">Tambah</button>

<br><br>

<table id="tableUser" border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody id="tbodyUser">
        <tr>
            <td>1</td>
            <td>Husni Faqih</td>
            <td>husni@gmail.com</td>
            <td>0</td>
            <td>0</td>
            <td>
                <button onclick="ubahUser(this)">Ubah</button><br>
                <button onclick="hapusUser(this)">Hapus</button>
            </td>
        </tr>
        <tr>
            <td>2</td>
            <td>Rousyati</td>
            <td>rousyati@gmail.com</td>
            <td>0</td>
            <td>0</td>
            <td>
                <button onclick="ubahUser(this)">Ubah</button><br>
                <button onclick="hapusUser(this)">Hapus</button>
            </td>
        </tr>
        <tr>
            <td>3</td>
            <td>Administrator</td>
            <td>admin@gmail.com</td>
            <td>1</td>
            <td>1</td>
            <td>
                <button onclick="ubahUser(this)">Ubah</button><br>
                <button onclick="hapusUser(this)">Hapus</button>
            </td>
        </tr>
    </tbody>
</table>

<br><br>

<h4>Basic Datatable</h4>

<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Name</th>
            <th>Position</th>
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

<!-- DATATABLE -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function () {
    $('#tableUser').DataTable();
});

// TAMBAH
function tambahUser() {
    alert("Fitur tambah belum dibuat (simulasi)");
}

// UBAH
function ubahUser(btn) {
    let row = btn.closest('tr');
    let nama = row.cells[1].innerText;

    let newNama = prompt("Ubah nama:", nama);
    if(newNama){
        row.cells[1].innerText = newNama;
    }
}

// HAPUS
function hapusUser(btn) {
    if(confirm("Yakin hapus?")){
        let row = btn.closest('tr');
        row.remove();
    }
}
</script>