@extends('layouts.app-master')

@section('content')
  <main id="main" class="main">

    <div class="pagetitle">
      <h1>Dashboard</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/home">Home</a></li>
          <li class="breadcrumb-item active">Dashboard</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->

    <section class="section dashboard">
      <div class="row">

        <!-- Left side columns -->
        <div class="col-lg-8">
          <div class="row">

            <!-- Cuti Tahunan -->
            <h3 class="text-uppercase fw-bold text-center display-5" style="font-family: 'Arial', sans-serif;">SYARAT PENGAJUAN CUTI</h3>
            <hr>
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <h5 class="card-title">Cuti Tahunan</h5>
                  <hr>
                  <p>1. Surat Pengantar Dari OPD</p>
                  <p>2. Form Cuti</p>
                  <p>3. SK Pangkat/Jabatan Terakhir</p>
                </div>
              </div>
            </div>            
            <!-- End Cuti Tahunan -->

            <!-- Cuti Sakit -->
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <h5 class="card-title">Cuti Sakit</h5><hr>
                  <p>1. Surat Pengantar Dari OPD</p>
                  <p>2. Form Cuti</p>
                  <p>3. SK Pangkat/Jabatan Terakhir</p>
                  <p>4. Surat Keterangan Dokter</p>
                </div>
              </div>
            </div>            
            <!-- End Cuti sakit -->

            <!-- Cuti Alasan Penting -->
            <div class="col-12">
              <div class="card">
                <div class="card-body">
                  <h5 class="card-title">Cuti Alasan Penting</h5><hr>
                  <p>1. Surat Pengantar Dari OPD</p>
                  <p>2. Form Cuti</p>
                  <p>3. SK Pangkat/Jabatan Terakhir</p>
                  <p>4. Surat Keterangan Sakit (Merawat Keluarga Sakit), Undangan Pernikahan (Alasan Penting)</p>
                </div>
              </div>
            </div>            
            <!-- End Cuti Alasan Penting -->

          </div>
        </div><!-- End Left side columns -->

        <!-- Right side columns -->
        <div class="col-lg-4">
          <div class="card"> 
            <div class="card-body pb-0">
              <h5 class="card-title">Kalendar</h5>
            </div>
          <div class="calendar" id="calendar"></div>
          </div><!-- End Calendar Report -->

        </div><!-- End Right side columns -->

      </div>
    </section>

  </main><!-- End #main -->

@endsection
