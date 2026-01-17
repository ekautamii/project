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
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-md-6">
          
        </div>
      </div>
    </section>

  </main><!-- End #main -->
@endsection
