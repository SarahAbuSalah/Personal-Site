@extends('front.master')

@section('title' , 'Resumebage | ' . env('APP_NAME'))

@section('css')
    <style>
        @media print {
           .navbar , .btn.btn-primary , footer{
            display: none !important ;
           }
           .container.px-5.my-5{
            max-width: 100%;
            padding: 0 !important;
           }
        }
    </style>
@section('content')
            <!-- Page Content-->
            <div class="container px-5 my-5">
                <div class="text-center mb-5">
                    <h1 class="display-5 fw-bolder mb-0"><span class="text-gradient d-inline">Resume</span></h1>
                </div>
                <div class="row gx-5 justify-content-center">
                    <div class="col-lg-11 col-xl-9 col-xxl-8">
                        <!-- Experience Section-->
                        <section>
                            <div class="d-flex align-items-center justify-content-between mb-4">
                                <h2 class="text-primary fw-bolder mb-0">Experience</h2>
                                <!-- Download resume button-->
                                <!-- Note: Set the link href target to a PDF file within your project-->
                                <a class="btn btn-primary px-4 py-3" onclick="window.print()">
                                    <div class="d-inline-block bi bi-download me-2"></div>
                                    Download Resume
                                </a>
                                {{-- <a class="btn btn-primary px-4 py-3" href="{{ route('download.resume') }}"  download="resume.pdf">
                                    <div class="d-inline-block bi bi-download me-2"></div>
                                    Download Resume
                                </a> --}}
                            </div>
                            @foreach ($experiences as $exp )
                                <!-- Experience Card 1-->
                                <div class="card shadow border-0 rounded-4 mb-5">
                                    <div class="card-body p-5">
                                        <div class="row align-items-center gx-5">
                                            <div class="col text-center text-lg-start mb-4 mb-lg-0">
                                                <div class="bg-light p-4 rounded-4">
                                                    <div class="text-primary fw-bolder mb-2">{{ $exp->start_date }} - {{ $exp->end_date }}</div>
                                                    <div class="small fw-bolder">{{ $exp->title }}</div>
                                                    <div class="small text-muted">{{ $exp->company }}</div>
                                                    <div class="small text-muted">{{ $exp->location }}</div>
                                                </div>
                                            </div>
                                            <div class="col-lg-8"><div>{{ $exp->description }}</div></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </section>
                        <!-- Education Section-->
                        <section>
                            <h2 class="text-secondary fw-bolder mb-4">Education</h2>
                            <!-- Education Card 1-->
                            @foreach ($educations as $edu )
                                <div class="card shadow border-0 rounded-4 mb-5">
                                    <div class="card-body p-5">
                                        <div class="row align-items-center gx-5">
                                            <div class="col text-center text-lg-start mb-4 mb-lg-0">
                                                <div class="bg-light p-4 rounded-4">
                                                    <div class="text-secondary fw-bolder mb-2">{{ $edu->start_date }} - {{ $edu->end_date }}</div>
                                                    <div class="mb-2">
                                                        <div class="small fw-bolder">{{ $edu->collage }}</div>
                                                        <div class="small text-muted">F{{ $edu->location }}</div>
                                                    </div>
                                                    <div class="fst-italic">
                                                        <div class="small text-muted">{{ $edu->degree }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-8"><div>{{ $edu->description }}</div></div>
                                     </div>
                                    </div>
                                </div>
                            @endforeach
                        </section>
                        <!-- Skills Section-->
                        <section>
                            <!-- Skillset Card-->
                            <div class="card shadow border-0 rounded-4 mb-5">
                                <div class="card-body p-5">
                                    <!-- Professional skills list-->
                                    <div class="d-flex align-items-center mb-4">
                                            <div class="feature bg-primary bg-gradient-primary-to-secondary text-white rounded-3 me-3"><i class="bi bi-tools"></i></div>
                                            <h3 class="fw-bolder mb-0"><span class="text-gradient d-inline">Professional Skills</span></h3>
                                        </div>
                                    <div class="row row-cols-1 row-cols-md-3 mb-4">
                                    @foreach ($skills as $skill)
                                            <div class="col mb-4 mb-md-0"><div class="d-flex align-items-center bg-light rounded-4 p-3 h-100">{{ $skill->title }}</div></div>
                                    @endforeach
                                    </div>
                                    <!-- Languages list-->
                                    <div class="mb-0">
                                        <div class="d-flex align-items-center mb-4">
                                            <div class="feature bg-primary bg-gradient-primary-to-secondary text-white rounded-3 me-3"><i class="bi bi-code-slash"></i></div>
                                            <h3 class="fw-bolder mb-0"><span class="text-gradient d-inline">Languages</span></h3>
                                        </div>
                                        <div class="row row-cols-1 row-cols-md-3 mb-4">
                                        @foreach ($languages as $lang)
                                            <div class="col mb-4 mb-md-0"><div class="d-flex align-items-center bg-light rounded-4 p-3 h-100">{{ $lang->title }}</div></div>
                                        @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
@endsection
