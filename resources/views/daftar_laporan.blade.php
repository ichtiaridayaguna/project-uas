@extends('layouts.admin')

@section('content')

<h1 class="h3 mb-4 text-gray-800">Laporan Santunan</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between">
        <h6 class="m-0 font-weight-bold text-primary">Data Laporan Santunan</h6>
        <button class="btn btn-sm btn-primary">
            <i class="fas fa-plus"></i> Tambah Data
        </button>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Dana Masuk</th>
                        <th>Dana Keluar</th>
                        <th>Penerima</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>12-01-2026</td>
                        <td>Rp 5.000.000</td>
                        <td>Rp 2.000.000</td>
                        <td>Ahmad Fauzi</td>
                        <td>
                            <span class="badge badge-success">Sukses</span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
