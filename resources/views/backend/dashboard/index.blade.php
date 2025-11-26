@extends('backend.layouts.app')

@section('title', 'Dashboard')

@section('content')


<!-- Page Title -->

 <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <div class="page-title">
                                        <h4 class="mb-0 font-size-18">Starter Page</h4>
                                        <ol class="breadcrumb">
                                            <li class="breadcrumb-item"><a href="{{ route('backend.dashboard') }}">Agroxa</a></li>
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Pages</a></li>
                                            <li class="breadcrumb-item active">Starter Page</li>
                                        </ol>
                                    </div>

                                    
                                </div>
                            </div>
                        </div>

      



 <div class="page-content-wrapper">
<div class="row">
                                <div class="col-xl-3 col-md-6">
                                    <div class="card bg-primary mini-stat position-relative">
                                        <div class="card-body">
                                            <div class="mini-stat-desc">
                                                <h5 class="text-uppercase verti-label font-size-16 text-white-50">Orders
                                                </h5>
                                                <div class="text-white">
                                                    <h5 class="text-uppercase font-size-16 text-white-50">Orders</h5>
                                                    <h3 class="mb-3 text-white">1,587</h3>
                                                    <div class="">
                                                        <span class="badge bg-light text-info"> +11% </span> <span
                                                            class="ms-2">From previous period</span>
                                                    </div>
                                                </div>
                                                <div class="mini-stat-icon">
                                                    <i class="mdi mdi-cube-outline display-2"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Col -->

                                <div class="col-xl-3 col-md-6">
                                    <div class="card bg-primary mini-stat position-relative">
                                        <div class="card-body">
                                            <div class="mini-stat-desc">
                                                <h5 class="text-uppercase verti-label font-size-16 text-white-50">Revenue
                                                </h5>
                                                <div class="text-white">
                                                    <h5 class="text-uppercase font-size-16 text-white-50">Revenue</h5>
                                                    <h3 class="mb-3 text-white">$46,785</h3>
                                                    <div class="">
                                                        <span class="badge bg-light text-danger"> -29% </span> <span
                                                            class="ms-2">From previous period</span>
                                                    </div>
                                                </div>
                                                <div class="mini-stat-icon">
                                                    <i class="mdi mdi-buffer display-2"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Col -->

                                <div class="col-xl-3 col-md-6">
                                    <div class="card bg-primary mini-stat position-relative">
                                        <div class="card-body">
                                            <div class="mini-stat-desc">
                                                <h5 class="text-uppercase verti-label font-size-16 text-white-50">Av. Price
                                                </h5>
                                                <div class="text-white">
                                                    <h5 class="text-uppercase font-size-16 text-white-50">Average Price
                                                    </h5>
                                                    <h3 class="mb-3 text-white">15.9</h3>
                                                    <div class="">
                                                        <span class="badge bg-light text-primary"> 0% </span> <span
                                                            class="ms-2">From previous period</span>
                                                    </div>
                                                </div>
                                                <div class="mini-stat-icon">
                                                    <i class="mdi mdi-tag-text-outline display-2"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Col -->

                                <div class="col-xl-3 col-md-6">
                                    <div class="card bg-primary mini-stat position-relative">
                                        <div class="card-body">
                                            <div class="mini-stat-desc">
                                                <h5 class="text-uppercase verti-label font-size-16 text-white-50">Pr. Sold
                                                </h5>
                                                <div class="text-white">
                                                    <h5 class="text-uppercase font-size-16 text-white-50">Product Sold
                                                    </h5>
                                                    <h3 class="mb-3 text-white">1890</h3>
                                                    <div class="">
                                                        <span class="badge bg-light text-info"> +89% </span> <span
                                                            class="ms-2">From previous period</span>
                                                    </div>
                                                </div>
                                                <div class="mini-stat-icon">
                                                    <i class="mdi mdi-briefcase-check display-2"></i>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Col -->
                            </div>
                            <!-- End Row -->
<!-- Stat Cards -->
<div class="row">

    <div class="col-xl-3 col-md-6">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium mb-2">Dataset</p>
                        <h4 class="mb-0">215</h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center">
                        <div class="mini-stat-icon avatar-sm rounded-circle bg-primary">
                            <span class="avatar-title">
                                <i class="mdi mdi-database text-white font-size-20"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium mb-2">Peta</p>
                        <h4 class="mb-0">122</h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center">
                        <div class="mini-stat-icon avatar-sm rounded-circle bg-success">
                            <span class="avatar-title">
                                <i class="mdi mdi-map text-white font-size-20"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium mb-2">User</p>
                        <h4 class="mb-0">5,876</h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center">
                        <div class="mini-stat-icon avatar-sm rounded-circle bg-warning">
                            <span class="avatar-title">
                                <i class="mdi mdi-account-multiple text-white font-size-20"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="card mini-stats-wid">
            <div class="card-body">
                <div class="d-flex">
                    <div class="flex-grow-1">
                        <p class="text-muted fw-medium mb-2">Download</p>
                        <h4 class="mb-0">21,100</h4>
                    </div>
                    <div class="flex-shrink-0 align-self-center">
                        <div class="mini-stat-icon avatar-sm rounded-circle bg-danger">
                            <span class="avatar-title">
                                <i class="mdi mdi-download text-white font-size-20"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Charts Section -->
<div class="row">

    <div class="col-xl-8">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-3">Statistik Akses</h4>

                <div id="mixed-chart" style="height: 350px;">
                
<h1>Selamat Datang di Dashboard, {{ Auth::user()->name }}</h1>
        <p>Anda berhasil mengakses area ini karena memiliki izin **access_backend**.</p>
        
        @can('manage_users')
            <div class="alert" style="background: #e6ffe6; border-color: green;">Anda memiliki izin penuh (Admin).</div>
        @else
            <div class="alert" style="background: #fff8e6; border-color: orange;">Akses Anda terbatas.</div>
        @endcan





         <h3>Menu Admin</h3>
        <p>Role: {{ Auth::user()->roles->pluck('name')->implode(', ') }}</p>
        
        <a href="{{ route('backend.dashboard') }}">Dashboard</a>
        
        @role('admin') 
            <a href="{{ route('backend.users.index') }}">Manajemen User</a>
        @endrole
      
        <form method="POST" action="{{ route('backend.logout') }}" style="margin-top: 30px;">
            @csrf
            <button type="submit" style="background: red; color: white; padding: 8px; border: none; cursor: pointer;">Logout</button>
        </form>
    
                </div>

            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title mb-3">Aktivitas Pengguna</h4>

                <ul class="list-group">
                    <li class="list-group-item">Pengguna baru registrasi</li>
                    <li class="list-group-item">Download dataset tutupan lahan</li>
                    <li class="list-group-item">Pengguna mengunjungi peta administrasi</li>
                    <li class="list-group-item">Integrasi API dari Bappeda</li>
                </ul>

            </div>
        </div>
    </div>

</div>

<!-- Recent Activity -->
<div class="row mt-3">

    <div class="col-xl-12">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title mb-3">Aktivitas Terbaru</h4>

                <div class="table-responsive">
                    <table class="table table-striped">

                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Pengguna</th>
                                <th>Aktivitas</th>
                                <th>Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            <tr>
                                <td>10:32 AM</td>
                                <td>admin</td>
                                <td>Mengupdate dataset RBI</td>
                                <td><span class="badge bg-success">Sukses</span></td>
                            </tr>

                            <tr>
                                <td>09:14 AM</td>
                                <td>operator</td>
                                <td>Login</td>
                                <td><span class="badge bg-info">Info</span></td>
                            </tr>

                            <tr>
                                <td>Yesterday</td>
                                <td>bappeda-api</td>
                                <td>Integrasi API terbaru</td>
                                <td><span class="badge bg-warning">Warning</span></td>
                            </tr>

                            <tr>
                                <td>2 days ago</td>
                                <td>guest</td>
                                <td>Melihat Peta Administrasi</td>
                                <td><span class="badge bg-secondary">Viewed</span></td>
                            </tr>
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>

</div>
</div>
@endsection
