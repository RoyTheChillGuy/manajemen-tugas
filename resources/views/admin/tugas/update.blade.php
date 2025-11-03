@extends('layouts.app')

@section('content')

    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-plus mr-2"></i>
        {{ $title }}
    </h1>

    {{-- <form class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100 navbar-search">
        <div class="input-group">
            <input type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search"
                aria-describedby="basic-addon2">
            <div class="input-group-append">
                <button class="btn btn-primary" type="button">
                    <i class="fas fa-search fa-sm"></i>
                </button>
            </div>
        </div>
    </form> --}}

    <div class="card">
        <div class="card-header bg-warning">
            <a href="{{route('tugas')}}" class="btn btn-sm btn-success">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{route('tugasUpdate', $tugas->id)}}" method="GET">
        @csrf
        <div class="row mb-2">
            <div class="col-12 mb-2">
                <label class="form-label">
                    <span class="text-danger">
                        *
                        Nama
                    </span>
                </label>
                <input type="text" value="{{$tugas->user->nama}}" class="form-control" disabled>
            </div>
            <div class="col-xl-12">
                <label class="form-label">
                    <span class="text-danger">
                        *
                        Tugas:
                    </span>
                </label>
                <textarea name="tugas" rows="5" class="form-control @error('tugas') is-invalid
                @enderror">{{$tugas->tugas}}</textarea>
                @error('tugas')
                <small>
                    {{$message}}
                </small>
                @enderror
            </div>
            <div class="col-xl-6">
                <label class="form-label">
                    <span class="text-danger">
                        *
                        Tanggal Mulai:
                    </span>
                </label>
                <input type="date" name="tanggal_mulai" class="form-control @error('tanggal_mulai') is-invalid
                @enderror" value="{{$tugas->tanggal_mulai}}">
                @error('tanggal_mulai')
                <small>
                    {{$message}}
                </small>
                @enderror
            </div>
            <div class="col-xl-6">
                <label class="form-label">
                    <span class="text-danger">
                        *
                        Tanggal Selesai:
                    </span>
                </label>
                <input type="date" name="tanggal_selesai" class="form-control @error('tanggal_selesai') is-invalid
                @enderror" value="{{$tugas->tanggal_selesai}}">
                @error('tanggal_selesai')
                <small>
                    {{$message}}
                </small>
                @enderror
            </div>
        </div>
        <div>
            <button type="submit" class="btn btn-sm btn-warning">
                <i class="fas fa-edit mr-2">
                </i>
                Edit
            </button>
        </div>
        </form>
    </div>


@endsection