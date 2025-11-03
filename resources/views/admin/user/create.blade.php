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
        <div class="card-header bg-primary">
            <a href="{{route('user')}}" class="btn btn-sm btn-success">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{route('userStore')}}" method="POST">
        @csrf
        <div class="row mb-2">
            <div class="col-xl-6">
                <label class="form-label">
                    <span class="text-danger">
                        *
                        Nama:
                    </span>
                </label>
                <input class="form-control @error('nama') is-invalid
                @enderror" type="text" name="nama" value="{{old('nama')}}"">
                @error('nama')
                <small>
                    {{$message}}
                </small>
                @enderror
            </div>
            <div class="col-xl-6 mb-2">
                <label class="form-label">
                    <span class="text-danger">
                        *
                        Email
                    </span>
                </label>
                <input class="form-control @error('email') is-invalid
                @enderror" type="email" name="email" value="{{old('email')}}"">
                @error('email')
                <small>
                    {{$message}}
                </small>
                @enderror
            </div>
            <div class="col-12 mb-2">
                <label class="form-label">
                    <span class="text-danger">
                        *
                        Jabatan
                    </span>
                </label>
                <select name="jabatan" class="form-control @error('jabatan') is-invalid
                @enderror">
                    <option selected disabled>---Pilih Jawaban---</option>
                    <option value="Admin">Admin</option>
                    <option value="Karyawan">Karyawan</option>
                </select>
                @error('jabatan')
                <small>
                    {{$message}}
                </small>
                @enderror
            </div>
            <div class="col-6 mb-2">
                <label class="form-label">
                    <span class="text-danger">
                        *
                        Password:
                    </span>
                </label>
                <input class="form-control @error('password') is-invalid
                @enderror" type="password" name="password">
                @error('password')
                <small>
                    {{$message}}
                </small>
                @enderror
            </div>
            <div class="col-6 mb-2">
                <label class="form-label">
                    <span class="text-danger">
                        *
                        Konfirmasi Password
                    </span>
                </label>
                <input class="form-control @error('password') is-invalid
                @enderror" type="password" name="password_confirmation">
            </div>
        </div>
        <div>
            <button type="submit" class="btn btn-sm btn-primary">
                <i class="fas fa-save mr-2">
                </i>
                Simpan
            </button>
        </div>
        </form>
    </div>


@endsection