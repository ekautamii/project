@extends('layouts.app-master')

@section('content')
<main id="main" class="main">

    <div class="pagetitle">
      <h1>Contact</h1>
      <nav>
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="/home">Home</a></li>
          <li class="breadcrumb-item active">Contact</li>
        </ol>
      </nav>
    </div><!-- End Page Title -->


    <div class="container py-5">
        <div class="row gy-4">
          <div class="container" data-aos="fade" data-aos-delay="100">
            <div class="row gy-4">
                <!-- Info Item -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="info-item d-flex flex-column align-items-center text-center p-4" 
                        style="border-radius: 8px; background-color: #fff; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); transition: transform 0.3s; cursor: pointer; height: 100%;" 
                        data-aos="fade-up" data-aos-delay="200"
                        onclick="window.open('https://www.google.com/maps/place/BKPPD+Kab+Grobogan/@-7.081635,110.916357,16z/data=!4m6!3m5!1s0x2e70b1570db4d34d:0xefc1aa7132a7f85a!8m2!3d-7.0816353!4d110.9163571!16s%2Fg%2F11f667h5pn?hl=id&entry=ttu', '_blank')">
                        <i class="bi bi-geo-alt" style="font-size: 2rem; color: #28a745;"></i>
                        <h3 class="mt-3">Alamat</h3>
                        <p>Jl. Jend Sudirman, Jajar, Purwodadi, Kabupaten Grobogan, Jawa Tengah 58111</p>
                    </div>
                </div>

                <!-- Email -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="info-item d-flex flex-column align-items-center text-center p-4"
                        style="border-radius: 8px; background-color: #fff; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); transition: transform 0.3s; cursor: pointer; height: 100%;"
                        data-aos="fade-up" data-aos-delay="300"
                        onclick="window.open('https://mail.google.com/mail/?view=cm&fs=1&to=alidokumenskp@gmail.com', '_blank');">
                        <i class="bi bi-envelope" style="font-size: 2rem; color: #007bff;"></i>
                        <h3 class="mt-3">Email</h3>
                        <p>Klik untuk mengirim email ke alidokumenskp@gmail.com</p>
                    </div>
                </div>


                <!-- Telepon -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="info-item d-flex flex-column align-items-center text-center p-4"
                        style="border-radius: 8px; background-color: #fff; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); transition: transform 0.3s; cursor: pointer; height: 100%;"
                        data-aos="fade-up" data-aos-delay="400"
                        onclick="window.location.href = 'https://wa.me/6285712287772';">
                        <i class="bi bi-whatsapp" style="font-size: 2rem; color: #ff6f61;"></i>
                        <h3 class="mt-3">WhatsApp</h3>
                        <p>Klik untuk menghubungi 085712287772</p>
                    </div>
                </div>

                <!-- Instagram -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="info-item d-flex flex-column align-items-center text-center p-4"
                        style="border-radius: 8px; background-color: #fff; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); transition: transform 0.3s; cursor: pointer; height: 100%;"
                        data-aos="fade-up" data-aos-delay="500"
                        onclick="window.open('https://www.instagram.com/bkppd_kabgrobogan?igsh=MTBpbm5jdDE5aW54aQ==', '_blank')">
                        <i class="bi bi-instagram" style="font-size: 2rem; color: #C13584;"></i>
                        <h3 class="mt-3">Instagram</h3>
                        <p>Kunjungi Instagram kami</p>
                    </div>
                </div>

                <!-- YouTube -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="info-item d-flex flex-column align-items-center text-center p-4"
                        style="border-radius: 8px; background-color: #fff; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); transition: transform 0.3s; cursor: pointer; height: 100%;"
                        data-aos="fade-up" data-aos-delay="600"
                        onclick="window.open('https://www.youtube.com/channel/UChhOl4b9yzX1D-fS9xjj7XA', '_blank')">
                        <i class="bi bi-youtube" style="font-size: 2rem; color: #FF0000;"></i>
                        <h3 class="mt-3">YouTube</h3>
                        <p>Subscribe ke channel YouTube kami</p>
                    </div>
                </div>

                <!-- Facebook -->
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="info-item d-flex flex-column align-items-center text-center p-4"
                        style="border-radius: 8px; background-color: #fff; box-shadow: 0px 4px 8px rgba(0,0,0,0.1); transition: transform 0.3s; cursor: pointer; height: 100%;"
                        data-aos="fade-up" data-aos-delay="700"
                        onclick="window.open('https://www.facebook.com/bkd.grobogan/', '_blank')">
                        <i class="bi bi-facebook" style="font-size: 2rem; color: #1877F2;"></i>
                        <h3 class="mt-3">Facebook</h3>
                        <p>Kunjungi Facebook kami</p>
                    </div>
                </div>
            </div>
          </div>
        </div>
    </div>
  </main>

@endsection
