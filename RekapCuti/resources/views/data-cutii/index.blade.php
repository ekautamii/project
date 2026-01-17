@extends('layouts.app-master')

@section('content')
<main id="main" class="main">

  <div class="pagetitle">
    <h1>{{ $title ?? '' }}</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/home">Home</a></li>
        <li class="breadcrumb-item">{{ $title ?? '' }}</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section">
    <div class="row">
      <div class="table-container"> <!-- Wrapper untuk scroll -->
        <table class="table table-striped table-bordered mt-4" id="cutiTable">
          <a href="{{ route('admin.export-cuti') }}" class="btn btn-success mb-3">Unduh Excel</a>
          <thead>
            <tr>
              <th>No</th>
              <th>NIP</th>
              <th>Nama</th>
              <th>Unit Kerja</th>
              <th>OPD</th>
              <th>Tanggal Awal</th>
              <th>Tanggal Akhir</th>
              <th>Lama Cuti</th>
              <th>Bulan</th>
              <th>Jenis Cuti</th>
              <th>Pangkat Golongan</th>
              <th>File yang diupload</th>
            </tr>
          </thead>
          <!-- Data akan dimasukkan di sini -->
          @foreach ($cuti as $c)
          <tr>
            <td>{{ $loop->iteration + ($cuti->firstItem() - 1) }}</td>
            {{-- <td>{{ $loop->iteration }}</td> --}}
            <td>{{ $c->nip }}</td>
            <td>{{ $c->nama }}</td>
            <td>{{ $c->unit_kerja }}</td>
            <td>{{ $c->opd }}</td>
            <td>{{ $c->tanggal_awal }}</td>
            <td>{{ $c->tanggal_akhir }}</td>
            <td>{{ $c->lama_cuti }}</td>
            <td>{{ $c->bulan }}</td>
            <td>{{ $c->jenis_cuti }}</td>
            <td>{{ $c->pangkat }}</td>
            <td>
              <!-- Menampilkan PDF di halaman -->
              <iframe src="{{ asset('storage/' . $c->file) }}" width="150" height="100"></iframe>

              <!-- Tombol Unduh PDF -->
              <br>
              <a href="{{ asset('storage/' . $c->file) }}" class="btn btn-primary btn-sm" target="_blank">Lihat PDF</a>
              <a href="{{ asset('storage/' . $c->file) }}" class="btn btn-success btn-sm" download>Unduh PDF</a>
            </td>
          </tr>
          @endforeach
        </table>

        <!-- Tambahkan paginasi -->
        <div class="d-flex justify-content-between align-items-center mt-3">
          <div>
              Showing {{ $cuti->firstItem() }} to {{ $cuti->lastItem() }} of {{ $cuti->total() }} results
          </div>
          <div>
              {{ $cuti->links('vendor.pagination.bootstrap-4') }}
          </div>
      </div>
      

      </div>
    </div>
  </section>
  
    </main><!-- End #main -->

@endsection