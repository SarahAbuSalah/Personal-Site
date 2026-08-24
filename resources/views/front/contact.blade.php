@extends('front.master')

@section('title', 'Contact | ' . env('APP_NAME'))

@section('content')

    <!-- Page content -->
    <section class="custom-contact-section py-5">
        <div class="container px-4 px-lg-5 py-4">
            <div class="row gx-5 justify-content-center">
                <div class="col-lg-9 col-xl-8">
                    <!-- Contact form card -->
                    <div class="custom-form-card p-4 p-md-5">

                        <!-- Header -->
                        <div class="text-center mb-5">
                            <span class="custom-badge mb-3">
                                <i class="bi bi-chat-dots me-1"></i> Get in Touch
                            </span>
                            <h1 class="fw-bold display-6 text-dark mb-2">Let's work <span class="custom-gradient-text">together!</span></h1>
                            <p class="text-muted mb-0" style="font-size: 0.95rem; color: #64748b !important;">Have a project in mind or want to chat? Send a message below.</p>
                        </div>

                        <!-- Form -->
                        <form method="POST" action="{{ route('front.contact') }}">
                            @csrf

                            <!-- Name input -->
                            <div class="form-floating mb-3">
                                <input class="form-control @error('name') is-invalid @enderror" name="name" id="name" type="text" placeholder="Enter your name..." value="{{ old('name') }}" />
                                <label for="name">Full Name</label>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email address input -->
                            <div class="form-floating mb-3">
                                <input class="form-control @error('email') is-invalid @enderror" name="email" id="email" type="email" placeholder="Enter your email..." value="{{ old('email') }}" />
                                <label for="email">Email Address</label>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Phone number input -->
                            <div class="form-floating mb-3">
                                <input class="form-control @error('phone') is-invalid @enderror" name="phone" id="phone" type="text" placeholder="Enter your phone..." value="{{ old('phone') }}" />
                                <label for="phone">Phone Number</label>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Message input -->
                            <div class="form-floating mb-4">
                                <textarea class="form-control @error('message') is-invalid @enderror" name="message" id="message" placeholder="Enter your message here..." style="height: 11rem">{{ old('message') }}</textarea>
                                <label for="message">Message</label>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <div class="d-grid">
                                <button class="btn custom-btn-primary btn-lg d-flex align-items-center justify-content-center gap-2" id="submitButton" type="submit">
                                    <i class="bi bi-send-fill"></i> Send Message
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
