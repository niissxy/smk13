@extends('admin.admin')
@section('title', 'Ubah Data User')
@section('content')
<main class="main" id="main">
    <div class="app-content-header"> <!--begin::Container-->
        <div class="container-fluid"> <!--begin::Row-->
            <div class="row">
                <div class="col-sm-6">
                    <h3 class="mb-0">User Detail</h3>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">detail user</li>
                    </ol>
                </div>
            </div> <!--end::Row-->
        </div> <!--end::Container-->
    </div>
    <section class="section dashboard mx-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body mb-4">
                        <div class="row">
                            <div class="col-md-12 text-end">
                                <a href="{{ route('user.index') }}" class="btn btn-primary mb-3">Kembali</a>
                            </div>
                        </div>
                        <div class="row mx-5">
                            <div class="col-md-3 text-center">
                                <img src="{{ asset('lte/src/assets/img/' . $users->picture) }}" alt="User Picture" class="img-fluid mb-3" width="250">
                            </div>
                            <div class="col-md-9">
                                <h4>{{ $users->name }}</h4>
                                <p>{{ $users->email }}</p>
                                <p>{{ $users->created_at->format('d M Y') }}</p>
                                <p>"{{ $users->motto }}"</p>
                                <a href="https://wa.me/+62{{ $users->phone }}?text=Hai%20{{ urlencode($users->name) }}%20Ini%20Pesan%20Otomatis%20Dari%20Web%20Pengelolaan%20Barang%20Pandawa%20anjayyyyyy" class="btn btn-success bi bi-whatsapp"></a>
                                <a href="mailto:{{ $users->email }}?subject=Hai%20{{ urlencode($users->name) }}&body=Hai%20{{ urlencode($users->name) }}%20Ini%20Pesan%20Otomatis%20Dari%20Web%20Kamu%20Sendiri%20anjayyyyyy" class="btn btn-success bi bi-envelope"></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection