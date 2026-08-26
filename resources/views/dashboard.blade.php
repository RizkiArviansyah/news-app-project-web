@extends('backend')

@push('css')

@endpush

@section('content')
<div class="container-fluid py-4" >
    <div class="row">
        {{-- Main Content --}}
        <div class="container-xxl flex-grow-1 container-p-y">
            <div class="card shadow-sm mb-4">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="fw-bold mb-2">Selamat Datang Admin 🎉</h5>
                        <p class="text-muted mb-3">
                            Ini dia pusat kendali berita kamu. Cek Berita Baru, pantau progres, dan pastikan semuanya beres. Hayyuuukk!
                        </p>
                        <a href="{{ route('be.berita')}}" class="btn btn-primary btn-sm">Buat Berita baru</a>
                    </div>
                    <img src="{{ asset('backend\demo\img\man-with-laptop-light.png') }}" alt="Welcome" style="max-width:200px;">
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')

@endpush
