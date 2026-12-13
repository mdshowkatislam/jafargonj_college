@extends('frontend.layouts.master-landing')

@section('title', $page_title)

@section('content')
    @include('frontend.partials.sections.banner-with-title', ['page_title' => $page_title])

    <section class="container">
        <div class="row py-4">
            @forelse ($profiles as $profile)
                <div class="col-12 col-md-6 col-lg-3 my-3">
                    <a href="{{ route('faculty_member.details', $profile->id) }}" class="text-decoration-none">
                        <div class="card h-100 shadow-sm">
                            <img class="card-img-top"
                                src="{{ asset('upload/profiles/' . $profile->photo) }}"
                                onerror="this.onerror=null;this.src='{{ asset('upload/user-dummy.jpeg') }}';"
                                alt="{{ $profile->nameEn }}" />
                            <div class="card-body text-center">
                                <h5 class="card-title fs-6">{{ $profile->nameEn }}</h5>
                                <p class="card-text">{{ $profile->designation }}</p>
                            </div>
                        </div>
                    </a>
                </div>
            @empty
                <p class="text-center">No {{ strtolower($page_title) }} found.</p>
            @endforelse
        </div>
    </section>
@endsection
