@extends('layouts.store')

@section('content')
@php
  $title   = __('messages.ContactUs');
  $email   = $s->contact_email ?? '';
  $phone   = $s->contact_phone ?? '';
  $address = $s->contact_address ?? '';
  use App\Models\StoreSetting;
  $s = $s ?? StoreSetting::first();
@endphp

<section class="py-4 border-bottom store-contact-hero">
  <div class="container text-white">
    <div class="d-flex align-items-center justify-content-between flex-wrap">
      <div>
        <h1 class="h3 mb-1">{{ $title }}</h1>
        <div class="opacity-75">{{ __('messages.WeLoveToHearFromYou') }}</div>
      </div>
      <nav aria-label="breadcrumb" class="mt-2 mt-md-0">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item">
            <a class="link-light text-decoration-none" href="{{ route('store.index') }}">{{ __('messages.Home') }}</a>
          </li>
          <li class="breadcrumb-item active text-white" aria-current="page">{{ $title }}</li>
        </ol>
      </nav>
    </div>
  </div>
</section>

<section class="py-5">
  <div class="container">
    <div class="row g-4">
      {{-- Contact info --}}
      <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
          <div class="card-body">
            <h5 class="card-title mb-3">{{ __('messages.ContactInformation') }}</h5>

            <div class="d-flex align-items-start mb-3">
              <span class="me-3 btn btn-light btn-sm rounded-circle"><i class="bi bi-envelope"></i></span>
              <div>
                <div class="small text-muted">{{ __('messages.Email') }}</div>
                @if($email)
                  <a href="mailto:{{ $email }}">{{ $email }}</a>
                @else
                  <span class="text-muted">{{ __('messages.NotProvided') }}</span>
                @endif
              </div>
            </div>

            <div class="d-flex align-items-start mb-3">
              <span class="me-3 btn btn-light btn-sm rounded-circle"><i class="bi bi-telephone"></i></span>
              <div>
                <div class="small text-muted">{{ __('messages.Phone') }}</div>
                @if($phone)
                  <a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a>
                @else
                  <span class="text-muted">{{ __('messages.NotProvided') }}</span>
                @endif
              </div>
            </div>

            <div class="d-flex align-items-start">
              <span class="me-3 btn btn-light btn-sm rounded-circle"><i class="bi bi-geo-alt"></i></span>
              <div>
                <div class="small text-muted">{{ __('messages.Address') }}</div>
                @if($address)
                  <div>{{ $address }}</div>
                @else
                  <span class="text-muted">{{ __('messages.NotProvided') }}</span>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- AJAX form (no refresh) --}}
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <h5 class="card-title mb-3">{{ __('messages.SendUsAMessage') }}</h5>

            <form id="contactForm" method="POST" action="{{ route('store.contact.send') }}" class="row g-3" novalidate>
              @csrf

              <div class="col-md-6">
                <label class="form-label">{{ __('messages.YourName') }} *</label>
                <input type="text" name="name" class="form-control" required>
              </div>

              <div class="col-md-6">
                <label class="form-label">{{ __('messages.EmailAddress') }} *</label>
                <input type="email" name="email" class="form-control" required>
              </div>

              <div class="col-md-6">
                <label class="form-label">{{ __('messages.PhoneOptional') }}</label>
                <input type="text" name="phone" class="form-control">
              </div>

              <div class="col-md-6">
                <label class="form-label">{{ __('messages.Subject') }}</label>
                <input type="text" name="subject" class="form-control" placeholder="{{ __('messages.HowCanWeHelp') }}">
              </div>

              <div class="col-12">
                <label class="form-label">{{ __('messages.Message') }} *</label>
                <textarea name="message" rows="5" class="form-control" required></textarea>
              </div>

              {{-- Honeypot --}}
              <div class="store-honeypot-field">
                <input type="text" name="company" tabindex="-1" autocomplete="off">
              </div>

              <div class="col-12 d-flex align-items-center justify-content-between">
                <small class="text-muted">{{ __('messages.ReplyWithinOneBusinessDay') }}</small>
                <button id="contactSubmit" type="submit" class="btn btn-primary">
                  <i class="bi bi-send"></i> {{ __('messages.SendMessage') }}
                </button>
              </div>

              {{-- Inline alert (ARIA live) --}}
              <div class="col-12">
                <div id="contactAlert" class="alert d-none mt-2" role="alert" aria-live="polite"></div>
              </div>
            </form>
          </div>
        </div>

        {{-- Map --}}
        @if($address)
          <div class="card border-0 shadow-sm mt-3">
            <div class="card-body p-0">
              <div class="ratio ratio-16x9">
                <iframe
                  src="https://www.google.com/maps?q={{ urlencode($address) }}&output=embed"
                  loading="lazy"
                  referrerpolicy="no-referrer-when-downgrade"
                  allowfullscreen>
                </iframe>
              </div>
            </div>
          </div>
        @endif
      </div>
    </div>
  </div>
</section>

<script>
window.ContactData = {
  sending:           '{{ __("messages.Sending") }}',
  contactSuccess:    '{{ __("messages.ContactSuccess") }}',
  fixFollowing:      '{{ __("messages.FixFollowingAndTryAgain") }}',
  somethingWentWrong:'{{ __("messages.SomethingWentWrong") }}',
  networkError:      '{{ __("messages.NetworkErrorTryAgain") }}',
};
</script>
<script src="{{ global_asset('store_files/js/contact.js') }}"></script>
@endsection
