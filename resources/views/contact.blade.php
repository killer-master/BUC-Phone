@extends('layouts.app')

@section('content')
    <section class="buc-contact-page">
        <div class="buc-contact-page__content">
            <span class="buc-contact-page__eyebrow"><span aria-hidden="true"></span> Here to help</span>
            <h1>Good advice.<br><span>No guesswork.</span></h1>
            <p>Choosing a new device should feel easy. Explore our current collection or find quick answers in our help centre.</p>
            <div class="buc-contact-page__actions">
                <a class="buc-contact-page__primary" href="{{ route('store.page') }}">
                    Browse phones <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
                <a class="buc-contact-page__secondary" href="{{ route('faq.preview') }}">
                    Visit the help centre <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                </a>
            </div>
            <p class="buc-contact-page__note">
                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                Our online store is a preview; checkout and direct support details are not configured yet.
            </p>
        </div>
        <div class="buc-contact-page__art" aria-hidden="true">
            <span class="buc-contact-page__orbit buc-contact-page__orbit--outer"></span>
            <span class="buc-contact-page__orbit buc-contact-page__orbit--inner"></span>
            <span class="buc-contact-page__device"><i class="fa-solid fa-mobile-screen-button"></i></span>
            <span class="buc-contact-page__spark buc-contact-page__spark--one"></span>
            <span class="buc-contact-page__spark buc-contact-page__spark--two"></span>
        </div>
    </section>
@endsection