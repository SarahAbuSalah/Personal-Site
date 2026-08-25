@extends('front.master')

@section('title', 'Contact | ' . env('APP_NAME'))

@section('content')

    <!-- Page content -->
    <section class="!bg-slate-50 min-h-[85vh] flex items-center py-5">
        <div class="mx-auto w-full max-w-7xl px-4 py-4 lg:px-5">
            <div class="flex justify-center">
                <div class="w-full lg:max-w-4xl">
                    <!-- Contact form card -->
                    <div class="!bg-white !rounded-[28px] !border !border-slate-200 !shadow-sm p-6 md:p-8">

                        <!-- Header -->
                        <div class="text-center mb-6">
                            <span class="inline-block px-4 py-1.5 !bg-slate-100 !text-brand !border !border-slate-200 !rounded-full font-semibold text-[0.8rem] tracking-wide mb-3">
                                <i class="bi bi-chat-dots me-1"></i> Get in Touch
                            </span>
                            <h1 class="mb-2 text-4xl font-bold !text-slate-900">
                                Let's work
                                <span class="!bg-gradient-to-br !from-brand !to-brand-light !bg-clip-text !text-transparent">together!</span>
                            </h1>
                            <p class="!text-slate-500 mb-0 text-[0.95rem]">Have a project in mind or want to chat? Send a message below.</p>
                        </div>

                        <!-- Form -->
                        <form method="POST" action="{{ route('front.contact') }}">
                            @csrf

                            <!-- Name input -->
                            <div class="mb-4">
                                <div class="relative flex items-center">
                                    <input
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-5 py-4 text-[0.95rem] text-slate-800 transition-all duration-300 placeholder:text-slate-400 focus:border-brand focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand/20"
                                        name="name" id="name" type="text" placeholder="Full Name" value="{{ old('name') }}" />
                                </div>
                                @error('name')
                                    <div class="mt-1 px-2 text-sm text-red-600">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email address input -->
                            <div class="mb-4">
                                <div class="relative flex items-center">
                                    <input
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-5 py-4 text-[0.95rem] text-slate-800 transition-all duration-300 placeholder:text-slate-400 focus:border-brand focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand/20"
                                        name="email" id="email" type="email" placeholder="Email Address" value="{{ old('email') }}" />
                                </div>
                                @error('email')
                                    <div class="mt-1 px-2 text-sm text-red-600">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Phone number input -->
                            <div class="mb-4">
                                <div class="relative flex items-center">
                                    <input
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-5 py-4 text-[0.95rem] text-slate-800 transition-all duration-300 placeholder:text-slate-400 focus:border-brand focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand/20"
                                        name="phone" id="phone" type="text" placeholder="Phone Number" value="{{ old('phone') }}" />
                                </div>
                                @error('phone')
                                    <div class="mt-1 px-2 text-sm text-red-600">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Message input -->
                            <div class="mb-6">
                                <div class="relative">
                                    <textarea
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-5 py-4 text-[0.95rem] text-slate-800 transition-all duration-300 placeholder:text-slate-400 focus:border-brand focus:bg-white focus:outline-none focus:ring-2 focus:ring-brand/20"
                                        name="message" id="message" placeholder="Message" style="height: 11rem">{{ old('message') }}</textarea>
                                </div>
                                @error('message')
                                    <div class="mt-1 px-2 text-sm text-red-600">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <div class="grid">
                                <button
                                    class="flex items-center justify-center gap-2 rounded-full bg-slate-800 px-6 py-4 font-semibold text-white shadow-md transition-all duration-300 hover:-translate-y-0.5 hover:bg-brand hover:shadow-brand-md"
                                    id="submitButton" type="submit">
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
