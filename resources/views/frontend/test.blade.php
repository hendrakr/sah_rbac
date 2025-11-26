@extends('frontend.layouts.app')

@section('title', 'Test Frontend')

@section('content')

<section class="gray-bg pt-5 pb-5">
    <div class="container">
        <h3 class="mb-4">Test Template Frontend</h3>

        <form action="#" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" placeholder="Masukkan nama">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="text" class="form-control" placeholder="Masukkan email">
            </div>

            <button class="btn btn-primary">Kirim</button>
        </form>
    </div>
</section>

@endsection
