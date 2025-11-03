@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-tasks mr-2"></i>
        {{ $title }}
    </h1>

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between">
            <div class="mb-1 mr-2">
                <a href="{{ route('tugasCreate') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus mr-2"></i> Tambah Data
                </a>
            </div>
            <div>
                <a href="{{route(name: 'tugasExcel')}}" class="btn btn-sm btn-success">
                    <i class="fas fa-file-excel mr-2"></i> Excel
                </a>
                <a href="{{route(name: 'tugasPdf')}}" class="btn btn-sm btn-danger">
                    <i class="fas fa-file-pdf mr-2"></i> PDF
                </a>
            </div>
        </div>
    </div>

    <div class="card mt-3">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-primary text-white text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Tugas</th>
                            <th>Tanggal Mulai</th>
                            <th>Tanggal Selesai</th>
                            <th><i class="fas fa-cog"></i></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tugas as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $item->user->nama }}</td>
                                <td>{{ $item->tugas }}</td>
                                <td>{{ $item->tanggal_mulai }}</td>
                                <td>{{ $item->tanggal_selesai }}</td>

                                <td class="text-center">
                                    <button type="button" class="btn btn-info btn-sm" data-id="{{ $item->id }}"
                                        data-nama="{{ $item->user->nama }}" data-toggle="modal" data-target="#showModal">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="{{ route('tugasEdit', $item->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-danger btn-sm delete-btn" data-id="{{ $item->id }}"
                                        data-nama="{{ $item->user->nama }}" data-toggle="modal"
                                        data-target="#deleteModal">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>


    {{-- modal show --}}
    <div class="modal fade" id="showModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-info">
                    <h1 class="modal-title fs-5" id="exampleModalLabel" style="color: black !important;">
                        Detail {{$title}}
                    </h1>
                    {{-- <button class="close text-white" data-dismiss="modal" arialabel="Close">&times;<button> --}}
                </div>
                <div class="modal-body text-left text-black" style="color: black !important;">
                    <div class="row">
                        <div class="col-6">
                            Nama
                        </div>
                        <div class="col-6">
                            : {{$item->user->nama}}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            Email
                        </div>
                        <div class="col-6">
                            : {{$item->user->email}}
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            Jabatan
                        </div>
                        <div class="col-6">
                            : {{$item->user->jabatan}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- 🔻 Modal Hapus Tugas --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="deleteModalLabel">Hapus Tugas</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        &times;
                    </button>
                </div>

                <div class="modal-body text-black">
                    <p>
                        Apakah kamu yakin ingin menghapus tugas milik
                        <strong id="namaUser"></strong>?
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times"></i> Batal
                    </button>

                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>



    {{-- 🔧 Script untuk isi modal dinamis --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const deleteButtons = document.querySelectorAll('.delete-btn');
            const deleteForm = document.getElementById('deleteForm');
            const namaUser = document.getElementById('namaUser');

            deleteButtons.forEach(btn => {
                btn.addEventListener('click', function () {
                    const tugasId = this.getAttribute('data-id');
                    const userNama = this.getAttribute('data-nama');

                    // arahkan ke route tugasDestroy
                    deleteForm.action = `/tugas/destroy/${tugasId}`;
                    namaUser.textContent = userNama;
                });
            });
        });
    </script>
@endsection