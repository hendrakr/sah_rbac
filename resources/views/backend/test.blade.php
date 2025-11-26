@extends('backend.layouts.app')

@section('title', 'Test Backend')

@section('content')

<div class="card">
    <div class="card-body">
        <h4 class="mb-3">Test Template Backend</h4>

        <form action="#" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" placeholder="Masukkan nama">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" placeholder="Masukkan email">
            </div>

            <button class="btn btn-primary">Submit</button>
        </form>
    </div>
</div>

@endsection
