@extends('layouts.public-home')
@section('title', __('public_contact.meta_title'))
@section('description', __('public_contact.meta_description'))
@section('content')
<main class="ph-hero pc-page">
    <div class="ph-shell pc-layout">
        <section class="ph-hero-copy pc-intro">
            <p class="ph-kicker"><span></span>{{ __('public_contact.kicker') }}</p>
            <h1>{{ __('public_contact.title') }}</h1>
            <p>{{ __('public_contact.intro') }}</p>
            <a href="mailto:info@ristora.app">info@ristora.app</a>
        </section>
        <section class="pc-card">
            @if(session('contact_sent'))
                <div class="pc-success" role="status"><strong>{{ __('public_contact.success_title') }}</strong><p>{{ __('public_contact.success_text') }}</p></div>
            @else
                @if($errors->any())<div class="pc-error" role="alert">{{ $errors->first() }}</div>@endif
                <form method="post" action="{{ route('contact.store', $locale) }}" class="pc-form">
                    @csrf
                    <div class="pc-honeypot" aria-hidden="true"><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
                    <label><span>{{ __('public_contact.name') }} *</span><input name="name" value="{{ old('name') }}" maxlength="150" autocomplete="name" required></label>
                    <label><span>{{ __('public_contact.email') }} *</span><input type="email" name="email" value="{{ old('email') }}" maxlength="254" autocomplete="email" required></label>
                    <label><span>{{ __('public_contact.phone') }}</span><input type="tel" name="phone" value="{{ old('phone') }}" maxlength="40" autocomplete="tel"></label>
                    <label><span>{{ __('public_contact.company') }}</span><input name="company" value="{{ old('company') }}" maxlength="180" autocomplete="organization"></label>
                    <label class="pc-wide"><span>{{ __('public_contact.subject') }} *</span><input name="subject" value="{{ old('subject') }}" maxlength="180" required></label>
                    <label class="pc-wide"><span>{{ __('public_contact.message') }} *</span><textarea name="message" rows="7" minlength="10" maxlength="10000" required>{{ old('message') }}</textarea></label>
                    <label class="pc-consent pc-wide"><input type="checkbox" name="privacy" value="1" @checked(old('privacy')) required><span>{{ __('public_contact.privacy') }} <a href="{{ route('privacy-policy', ['language' => $locale]) }}" target="_blank" rel="noopener">{{ __('public_contact.privacy_link') }}</a></span></label>
                    <x-turnstile action="contact" />
                    <button class="pc-submit pc-wide" type="submit">{{ __('public_contact.send') }}</button>
                </form>
            @endif
        </section>
    </div>
</main>
<footer class="ph-footer">
    <div class="ph-shell">
        <a href="{{ route('public-home.'.$locale) }}">← {{ __('public_contact.back_home') }}</a>
        <p>{{ __('public_home.footer') }}</p>
    </div>
</footer>
@endsection
