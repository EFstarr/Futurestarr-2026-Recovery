@extends('layouts.talent')

@section('title', 'Verify Email | Future Starr')

@section('content')
    {{-- HERO / BANNER --}}
    <section class="wow fadeIn cover-background background-position-top top-space talent-mall relative"
        style="background-image:url('{{ asset('assets/images/talent-mall.png') }}');"
        aria-label="Email Verification Banner"
    >
        <div class="opacity-medium bg-extra-dark-gray absolute inset-0"></div>

        <div class="container relative z-10">
            <div class="row">
                <div class="col-md-12 col-sm-12 col-xs-12 display-table page-title-large">
                    <div class="display-table-cell vertical-align-middle text-center padding-30px-tb">
                        <h1 class="alt-font text-white font-weight-600 mb-2">Email Verification</h1>
                        <span class="display-block text-white opacity6 alt-font">
                            Please verify your email using the link we sent.
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CONTENT --}}
    <section class="py-12">
        <div class="container">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-10 max-w-3xl mx-auto">

                @if (session('resent'))
                    <div
                        class="mb-6 rounded-lg border border-green-200 bg-green-50 text-green-800 px-4 py-3 text-center"
                        role="alert"
                        aria-live="polite"
                    >
                        A fresh verification link has been sent to your email address.
                    </div>
                @endif

                <h2 class="alt-font font-weight-700 text-extra-dark-gray text-center text-lg md:text-xl leading-relaxed mt-2">
                    Before proceeding, please check your email for a verification link.
                </h2>

                <p class="text-center text-gray-600 mt-3">
                    If you did not receive the email, you can request another link below.
                </p>

                <form
                    action="{{ route('verification.resend') }}"
                    method="POST"
                    class="text-center mt-6"
                >
                    @csrf

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center font-semibold text-sm px-4 py-2 rounded-full border border-transparent
                               text-[#223887] hover:text-[#1b2f73] hover:underline focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#223887]/40"
                    >
                        Click here to request another
                    </button>
                </form>

            </div>
        </div>
    </section>
@endsection
