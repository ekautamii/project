@extends('layouts.app-master')

@section('content')
<main id="main" class="main">

  <div class="pagetitle">
    <h1>{{ $title ?? '' }}</h1>
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="/home">Home</a></li>
        <li class="breadcrumb-item">Pelaporan Cuti</li>
        <li class="breadcrumb-item active">{{ $title ?? '-' }}</li>
      </ol>
    </nav>
  </div><!-- End Page Title -->

  <section class="section">
    <div class="row">
      <div class="table-container"> <!-- Wrapper untuk scroll -->
        <table class="table table-striped table-bordered mt-4" id="cutiTable">
          <thead>
            <tr>
              <th>No</th>
              <th>NIP</th>
              <th>Nama</th>
              <th>Unit Kerja</th>
              <th>OPD</th>
              <th>Tanggal Awal</th>
              <th>Tanggal Akhir</th>
              <th>Jenis Cuti</th>
              <th>Pangkat Golongan</th>
              <th>File yang diupload</th>
            </tr>
          </thead>
          <tbody>
          <!-- Data akan dimasukkan di sini -->
            @foreach ($cuti as $c)
            <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $c->nip }}</td>
            <td>{{ $c->nama }}</td>
            <td>{{ $c->unit_kerja }}</td>
            <td>{{ $c->opd }}</td>
            <td>{{ $c->tanggal_awal }}</td>
            <td>{{ $c->tanggal_akhir }}</td>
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
          </tbody>
        </table>
      </div>
    </div>
  </section>
  
</main><!-- End #main -->

@endsection