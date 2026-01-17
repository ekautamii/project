@extends('layouts.app-master')

@section('content')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>{{ $title ?? '' }}</h1>
        <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/home">Home</a></li>
            <li class="breadcrumb-item active">{{ $title ?? '-' }}</li>
        </ol>
        </nav>
    </div>

      <!-- Toast Notification -->
    <div class="toast-container position-fixed top-0 start-50 translate-middle-x p-3">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show custom-alert mb-3" role="alert" style="background-color: #d4edda; color: #155724; border-color: #c3e6cb;">
            <i class="bi bi-check-circle-fill" style="color: #155724;"></i>
            <strong>Sukses:</strong> {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        @foreach($errors->all() as $error)
        <div class="alert alert-danger alert-dismissible fade show custom-alert mb-3" role="alert">
            <i class="bi bi-exclamation-triangle-fill"></i> 
            <strong>Kesalahan:</strong> {{ $error }}
        </div>
        @endforeach
        @endif
    </div>

    <div class="card" data-aos="fade-up">
        <div class="card-body">
            <form method="POST" action="/pengajuan-cuti" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label mt-3">NIP</label>
                <input type="text" class="form-control" name="nip" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input type="text" class="form-control" name="nama" required>
            </div>

            <div class="mb-3">
                <label class="form-label mt-3">Unit Kerja</label>
                <select class="form-select" name="unit_kerja" required>
                    <option selected disabled>Pilih Unit Kerja</option>
                    <option value="Sekertariat Daerah">Sekertariat Daerah</option>
                    <option value="Sekertariat DPRD">Sekertariat DPRD</option>
                    <option value="Inspektorat">Inspektorat</option>
                    <option value="Badan Kepegawaian, Pendidikan dan Pelatihan Daerah">Badan Kepegawaian, Pendidikan dan Pelatihan Daerah</option>
                    <option value="Badan Kesatuan Bangsa dan Politik">Badan Kesatuan Bangsa dan Politik</option>
                    <option value="Badan Penanggulangan Bencana Daerah">Badan Penanggulangan Bencana Daerah</option>
                    <option value="Badan Pendapatan, Pengelolaan Keuangan dan Asset Daerah">Badan Pendapatan, Pengelolaan Keuangan dan Asset Daerah</option>
                    <option value="Badan Perencanaan dan Perpustakaan Daerah">Badan Perencanaan dan Perpustakaan Daerah</option>
                    <option value="Dinas Kearsipan dan Perpustakaan Daerah">Dinas Kearsipan dan Perpustakaan Daerah</option>
                    <option value="Dinas Kependudukan dan Pencatatan Sipil">Dinas Kependudukan dan Pencatatan Sipil</option>
                    <option value="Dinas Kesehatan">Dinas Kesehatan</option>
                    <option value="Dinas Ketahanan Pangan Daerah">Dinas Ketahanan Pangan Daerah</option>
                    <option value="Dinas Komunikasi dan Informatika">Dinas Komunikasi dan Informatika</option>
                    <option value="Dinas Koperasi, Usaha Kecil dan Menengah">Dinas Koperasi, Usaha Kecil dan Menengah</option>
                    <option value="Dinas Lingkungan Hidup">Dinas Lingkungan Hidup</option>
                    <option value="Dinas Pekerjaan Umum dan Penataan Ruang">Dinas Pekerjaan Umum dan Penataan Ruang</option>
                    <option value="Dinas Pemberdayaan Masyarakat dan Desa">Dinas Pemberdayaan Masyarakat dan Desa</option>
                    <option value="Dinas Pemberdayaan Perempuan, Perlindungan Anak dan KB">Dinas Pemberdayaan Perempuan, Perlindungan Anak dan KB</option>
                    <option value="Dinas Pemuda, Olah Raga, Kebudayaan dan Pariwisata">Dinas Pemuda, Olah Raga, Kebudayaan dan Pariwisata</option>
                    <option value="Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu">Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu</option>
                    <option value="Dinas Pendidikan">Dinas Pendidikan</option>
                    <option value="Dinas Perhubungan">Dinas Perhubungan</option>
                    <option value="Dinas Perindustrian dan Perdagangan">Dinas Perindustrian dan Perdagangan</option>
                    <option value="Dinas Pertanian">Dinas Pertanian</option>
                    <option value="Dinas Perumahan Rakyat dan Kawasan Pemukiman">Dinas Perumahan Rakyat dan Kawasan Pemukiman</option>
                    <option value="Dinas Peternakan dan Perikanan">Dinas Peternakan dan Perikanan</option>
                    <option value="Dinas Sosial">Dinas Sosial</option>
                    <option value="Dinas Tenaga Kerja dan Transmigasi">Dinas Tenaga Kerja dan Transmigasi</option>
                    <option value="RSUD Dr. R. Soedjati Soemodiardjo">RSUD Dr. R. Soedjati Soemodiardjo</option>
                    <option value="Satuan Polisi Pamong Praja">Satuan Polisi Pamong Praja</option>
                    <option value="Kecamatan Brati">Kecamatan Brati</option>
                    <option value="Kecamatan Gabus">Kecamatan Gabus</option>
                    <option value="Kecamatan Geyer">Kecamatan Geyer</option>
                    <option value="Kecamatan Godong">Kecamatan Godong</option>
                    <option value="Kecamatan Grobogan">Kecamatan Grobogan</option>
                    <option value="Kecamatan Gubug">Kecamatan Gubug</option>
                    <option value="Kecamatan Karangrayung">Kecamatan Karangrayung</option>
                    <option value="Kecamatan Kedungjati">Kecamatan Kedungjati</option>
                    <option value="Kecamatan Klambu">Kecamatan Klambu</option>
                    <option value="Kecamatan Kradenan">Kecamatan Kradenan</option>
                    <option value="Kecamatan Ngaringan">Kecamatan Ngaringan</option>
                    <option value="Kecamatan Penawangan">Kecamatan Penawangan</option>
                    <option value="Kecamatan Pulokulon">Kecamatan Pulokulon</option>
                    <option value="Kecamatan Purwodadi">Kecamatan Purwodadi</option>
                    <option value="Kecamatan Tanggungharjo">Kecamatan Tanggungharjo</option>
                    <option value="Kecamatan Tawangharjo">Kecamatan Tawangharjo</option>
                    <option value="Kecamatan Tegowanu">Kecamatan Tegowanu</option>
                    <option value="Kecamatan Toroh">Kecamatan Toroh</option>
                    <option value="Kecamatan Wirosari">Kecamatan Wirosari</option>
                </select>
            </div>
    
            <div class="mb-3">
                <label class="form-label">OPD</label>
                <input type="text" class="form-control" name="opd" required>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <label for="tglAwal" class="form-label mt-3">Tanggal Awal Cuti</label>
                    <input type="date" id="tglAwal" class="form-control" name="tanggal_awal" required>
                </div>
                <div class="col-md-6">
                    <label for="tglAkhir" class="form-label mt-3">Tanggal Akhir Cuti</label>
                    <input type="date" id="tglAkhir" class="form-control" name="tanggal_akhir" required>
                </div>
            </div>
            
            <div class="md-3">
                <label class="form-label mt-3">Lama Cuti</label>
                <input type="text" class="form-control" name="lama_cuti" required>
            </div> 

            <div class="mb-3">
                <label class="form-label mt-3">Jenis Cuti</label>
                <select class="form-select" name="jenis_cuti" required>
                    <option selected disabled>Pilih Jenis Cuti</option>
                    <option value="Cuti Sakit">Cuti Sakit</option>
                    <option value="Cuti Tahunan">Cuti Tahunan</option>
                    <option value="Cuti Alasan Penting">Cuti Alasan Penting</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label mt-2">Pangkat Golongan</label>
                <select class="form-select" name="pangkat" required>
                    <option selected disabled>Pilih pangkat golongan</option>
                    <option value="I/a">I/a</option>
                    <option value="I/b">I/b</option>
                    <option value="I/c">I/c</option>
                    <option value="I/d">I/d</option>
                    <option value="II/a">II/a</option>
                    <option value="II/b">II/b</option>
                    <option value="II/c">II/c</option>
                    <option value="II/d">II/d</option>
                    <option value="III/a">III/a</option>
                    <option value="III/b">III/b</option>
                    <option value="III/c">III/c</optasion>
                    <option value="III/d">III/d</option>
                    <option value="IV/a">IV/a</option>
                    <option value="IV/b">IV/b</option>
                    <option value="IV/c">IV/c</option>
                    <option value="IV/d">IV/d</option>
                </select>
            </div>

            <div class="col-12">
                <p class="fs-6 mb-3"><a href="https://s.id/FormatPendelegasianCuti">*Format SK Cuti</a></p>
            </div>

            <div class="mb-3">
                <label class="form-label">Upload SK Cuti</label> <small class="text-danger">*Pastikan file yang diupload dalam bentuk PDF dan max 2 MB.</small>
                <input class="form-control" type="file" name="file" required>
            </div>
            
            <p class="text-danger small mb-1">*Harap pastikan semua data yang diinput sudah sesuai.</p>
            <div style="text-align: center">
            <button type="submit" class="btn btn-primary">Submit Form</button>
            </div>
            </form>
        </div>
    </div>
</main>      
@endsection
