{{-- resources/views/layouts/store.blade.php (refactored to use messages.* keys) --}}
@php
  use Illuminate\Support\Str;

  // Safe defaults
  $primary   = $s->primary_color   ?? '#6c5ce7';
  $secondary = $s->secondary_color ?? '#00c2ff';
  $title     = $s->seo_meta_title  ?? ($s->store_name ?? __('messages.Store'));
  $desc      = $s->seo_meta_description ?? '';

  // Social links may be array or JSON string — normalize to [{platform,url}]
  $social = $s->social_links ?? [];
  if (is_string($social)) {
      $d = json_decode($social, true);
      if (json_last_error() === JSON_ERROR_NONE) $social = $d;
  }
  if (!is_array($social)) { $social = []; }
  // assoc → convert {platform:url} to [{platform,url}]
  $isAssoc = array_keys($social) !== range(0, count($social) - 1);
  if ($isAssoc) {
      $social = collect($social)->map(fn($u,$p)=>['platform'=>$p,'url'=>$u])->values()->all();
  }

  // Resolve asset path whether it's absolute or relative
  $assetPath = function ($p) {
      if (!$p) return '';
      return Str::startsWith($p, ['/','http://','https://']) ? $p : global_asset($p);
  };

  // Store-account (customer) from 'store' guard
  $client = Auth::guard('store')->user();

  // Account links (safe fallbacks if the named routes don't exist)
  $accountUrl   = url('/online_store/account');
  $ordersUrl    = url('/online_store/account/orders');
  $logoutUrl    = url('/online_store/logout');
  $loginUrl     = url('/online_store/login');
  $registerUrl  = url('/online_store/register');

  // Avatar helpers
  $displayName = $client ? ($client->username ?: ($client->email ?? __('messages.Account'))) : '';
  $initial     = $client ? Str::upper(Str::substr($displayName, 0, 1)) : '';
  $avatar      = $client ? ($client->avatar_path ?? $client->avatar_url ?? null) : null;
  $avatarSrc   = $avatar
                  ? (Str::startsWith($avatar, ['http://','https://','/']) ? $avatar : global_asset($avatar))
                  : null;

  // Local assets (no leading slash to avoid //)
  $cssBootstrap       = global_asset('store_files/css/bootstrap.min.css');
  $cssBootstrapIcons  = global_asset('store_files/css/bootstrap-icons.css');
  $jsBootstrap        = global_asset('store_files/js/bootstrap.bundle.min.js');

  // RTL detection
  $rtlLocales = ['ar','he','fa','ur'];
  $storeFontFamily = $s->font_family ?? 'Arial, sans-serif';
@endphp
<!doctype html>
<html lang="{{ str_replace('_','-', app()->getLocale() ?? 'en') }}" dir="{{ in_array(app()->getLocale(), $rtlLocales) ? 'rtl' : 'ltr' }}" style="--brand: {{ e($primary) }}; --brand-2: {{ e($secondary) }}; --store-font-family: {{ e($storeFontFamily) }};">
<head>
  <meta charset="utf-8" />
  <title>{{ $title }}</title>
  <meta name="description" content="{{ $desc }}" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="currency" content="{{ $s->currency_code ?? '$' }}">
  @php $hidePrices = !$client && ($s->hide_prices_for_guests ?? false); @endphp
  <script>
    window.__LOGGED_IN__ = @json(Auth::guard('store')->check());
    window.__ALLOW_OVERSELLING__ = @json($s->allow_overselling ?? true);
    window.__HIDE_PRICES__ = @json($hidePrices);
    window.__MSG_ONLY_X_STOCK__ = @json(__('messages.Only_x_available_in_stock'));
    window.__MSG_MAX_ADDED__ = @json(__('messages.Max_stock_added_to_cart'));
    window.__MSG_ALREADY_MAX__ = @json(__('messages.Already_max_in_cart'));
    window.__MSG_ADDED__ = @json(__('messages.Added'));
    window.__MSG_ADDED_TO_CART__ = @json(__('messages.AddedToCart'));
    window.__STORE_NOIMG__ = "{{ global_asset(upload_path('products') . '/no-image.png') }}";
    window.__CHECKOUT_URL__ = '{{ route("checkout") }}';
  </script>

  @if(!empty($s->favicon_path))
    <link rel="icon" href="{{ $assetPath($s->favicon_path) }}" />
  @endif

  <link href="{{ $cssBootstrap }}" rel="stylesheet">
  <link href="{{ $cssBootstrapIcons }}" rel="stylesheet">
  <link href="{{ global_asset('store_files/css/store_pages.css') }}" rel="stylesheet">

  @if(trim($s->custom_css ?? '') !== '')
  <style>
    {!! $s->custom_css !!}
  </style>
  @endif
</head>
<body>

  <!-- Page Loader -->
  <div id="page-loader" class="d-flex justify-content-center align-items-center position-fixed top-0 start-0 w-100 h-100 bg-white">
      <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">@lang('messages.Loading')</span>
      </div>
  </div>

  {{-- Topbar --}}
  <div class="topbar py-2">
    <div class="container d-flex align-items-center justify-content-between small">
      <div>{{ $s->topbar_text_left ?? __('messages.TopbarLeft') }}</div>
      <div class="d-none d-md-block"><span class="brand-badge">{{ __('messages.New') }}</span> {{ $s->topbar_text_right ?? __('messages.TopbarRight') }}</div>
    </div>
  </div>

  {{-- Navbar --}}
  <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('store.index') }}">
        @if(!empty($s->logo_path))
          <img src="{{ $assetPath($s->logo_path) }}" alt="{{ $s->store_name ?? __('messages.Store') }}" height="32" class="me-2">
        @endif
        <span class="text-primary">{{ $s->store_name ?? __('messages.Store') }}</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navMain">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="{{ route('store.index') }}">{{ __('messages.Home') }}</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="{{ route('store.shop') }}">{{ __('messages.Shop') }}</a>
          </li>

          @php
            $langNames = [
                'en' => 'English',
                'fr' => 'Français',
                'ar' => 'العربية',
                'es' => 'Español',
                'tr' => 'Türkçe',
                'de' => 'Deutsch',
                'pt' => 'Português',
                'hi' => 'हिन्दी',
                'bn' => 'বাংলা',
            ];
            $availableLocales = collect(array_map('basename', glob(resource_path('lang/*'))))
                ->filter(fn($l) => file_exists(resource_path("lang/{$l}/messages.php")))
                ->sort()
                ->values();
          @endphp
          <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="langDropdown" role="button"
            data-bs-toggle="dropdown" aria-expanded="false">
            <i class="bi bi-globe2"></i> {{ strtoupper(app()->getLocale()) }}
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="langDropdown">
            @foreach($availableLocales as $loc)
              <li>
                <a class="dropdown-item {{ app()->getLocale() === $loc ? 'active' : '' }}"
                   href="{{ route('lang.switch', $loc) }}">
                  {{ $langNames[$loc] ?? strtoupper($loc) }}
                </a>
              </li>
            @endforeach
          </ul>
        </li>

        </ul>

        {{-- Account (right side) --}}
        <div class="d-flex align-items-center gap-2 ms-lg-3 mt-3 mt-lg-0">

          @if($client)
            {{-- Account dropdown --}}
            <div class="dropdown">
              <a class="btn btn-light d-flex align-items-center gap-2 dropdown-toggle" href="#" id="accountMenu"
                 data-bs-toggle="dropdown" aria-expanded="false">
                @if($avatarSrc)
                  <img src="{{ $avatarSrc }}"
                       data-fallback="{{ global_asset('images/avatar-placeholder.png') }}"
                       alt="avatar" width="32" height="32" class="rounded-circle" id="store-avatar-img">
                @else
                  <span class="avatar-initials">{{ $initial }}</span>
                @endif
                <span class="d-none d-md-inline text-truncate store-account-name-truncate">
                  {{ Str::limit($displayName, 18) }}
                </span>
              </a>
              <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="accountMenu">
                <li>
                  <a class="dropdown-item" href="{{ $accountUrl }}">
                    <i class="bi bi-person me-2"></i> {{ __('messages.Profile') }}
                  </a>
                </li>
                <li>
                  <a class="dropdown-item" href="{{ $ordersUrl }}">
                    <i class="bi bi-receipt me-2"></i> {{ __('messages.MyOrders') }}
                  </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                  <form method="POST" action="{{ $logoutUrl }}">
                    @csrf
                    <button type="submit" class="dropdown-item">
                      <i class="bi bi-box-arrow-right me-2"></i> {{ __('messages.Logout') }}
                    </button>
                  </form>
                </li>
              </ul>
            </div>
          @else
            {{-- Guest: Sign in / Register --}}
            <a class="btn btn-sm btn-outline-primary" href="{{ $loginUrl }}">{{ __('messages.SignIn') }}</a>
            <a class="btn btn-sm btn-primary" href="{{ $registerUrl }}">{{ __('messages.CreateAccount') }}</a>
          @endif

          {{-- Cart button (LocalStorage offcanvas) --}}
          <button type="button"
                  class="btn btn-outline-secondary position-relative"
                  data-bs-toggle="offcanvas"
                  data-bs-target="#miniCart"
                  aria-controls="miniCart"
                  title="{{ __('messages.Cart') }}">
            <i class="bi bi-cart"></i>
            <span id="cart-badge"
                  class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger store-nav-cart-badge">0</span>
          </button>
        </div>
      </div>
    </div>
  </nav>

  {{-- Page content --}}
  @yield('content')

  {{-- Footer --}}
  <footer class="pt-5 bg-dark text-light mt-5">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-4">
          <h5>{{ $s->store_name ?? __('messages.Store') }}</h5>
          <p class="small">{{ $s->footer_text ?? __('messages.FooterAbout') }}</p>
        </div>

        <div class="col-6 col-md-2">
          <h6>{{ __('messages.Shop') }}</h6>
          <ul class="list-unstyled small">
            <li><a class="link-light text-decoration-none" href="{{ route('store.shop') }}">{{ __('messages.AllProducts') }}</a></li>
          </ul>
        </div>

        <div class="col-6 col-md-2">
          <h6>{{ __('messages.Support') }}</h6>
          <ul class="list-unstyled small">
            <li><a class="link-light text-decoration-none" href="{{ route('store.contact') }}">{{ __('messages.ContactUs') }}</a></li>
          </ul>
        </div>

       <div class="col-md-4">
          <h6>{{ __('messages.FollowUs') }}</h6>
          <div class="d-flex gap-2">
            @php
              $iconMap = [
                'facebook' => 'facebook',
                'instagram' => 'instagram',
                'x' => 'twitter-x',
                'twitter' => 'twitter-x',
                'youtube' => 'youtube',
                'tiktok' => 'tiktok',
                'github' => 'github',
                'linkedin' => 'linkedin',
                'telegram' => 'telegram',
                'slack' => 'slack',
                'discord' => 'discord',
                'reddit' => 'reddit',
                'whatsapp' => 'whatsapp',
                'pinterest' => 'pinterest',
                'snapchat' => 'snapchat',
                'dribbble' => 'dribbble',
                'behance' => 'behance',
                'medium' => 'medium',
                'vk' => 'vk',
                'weibo' => 'weibo',
                'wechat' => 'wechat',
              ];
              $defaultIcon = 'link-45deg'; // fallback if platform icon doesn't exist
            @endphp

            @foreach(($social ?? []) as $item)
              @php
                $platform = is_array($item) ? ($item['platform'] ?? '') : (is_string($item) ? $item : '');
                $url = is_array($item) ? ($item['url'] ?? '#') : '#';

                $key = strtolower(trim($platform));
                $icon = $iconMap[$key] ?? $defaultIcon;
              @endphp

              @if($platform && $url)
                <a href="{{ $url }}" class="btn btn-outline-light btn-sm"
                  target="_blank" rel="noopener"
                  aria-label="{{ ucfirst($platform) }}">
                  <i class="bi bi-{{ $icon }}"></i>
                </a>
              @endif
            @endforeach
          </div>
        </div>


      <div class="border-top border-secondary mt-4 py-3 small text-center">
        © {{ date('Y') }} {{ $s->store_name ?? __('messages.Store') }}. {{ __('messages.AllRightsReserved') }}
      </div>
    </div>
  </footer>

  {{-- Mini Cart Offcanvas (pure LocalStorage, no routes) --}}
  <div class="offcanvas offcanvas-end" tabindex="-1" id="miniCart" aria-labelledby="miniCartLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="miniCartLabel">{{ __('messages.YourCart') }}</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="{{ __('messages.Close') }}"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column">
      <div id="mc-empty" class="text-center text-muted my-4 d-none">
        <div class="display-6">🛒</div>
        <div class="mt-2">{{ __('messages.YourCartEmpty') }}</div>
      </div>

      <div id="mc-list" class="list-group list-group-flush flex-grow-1 overflow-auto"></div>

      <div class="border-top pt-3 mt-3">
        <div class="d-flex justify-content-between small text-muted">
          <span>{{ __('messages.Subtotal') }}</span>
          <strong id="mc-subtotal">$0.00</strong>
        </div>
        <div class="d-flex justify-content-between h6 mt-2">
          <span>{{ __('messages.GrandTotal') }}</span>
          <strong id="mc-grand">$0.00</strong>
        </div>

        <div class="d-flex gap-2 mt-3">
          <button class="btn btn-outline-danger w-50" id="mc-clear">{{ __('messages.Clear') }}</button>
          <button class="btn btn-primary w-50" id="mc-checkout">{{ __('messages.Checkout') }}</button>
        </div>
      </div>
    </div>
  </div>

  {{-- Auth Modal (login or register before checkout) --}}
  <div class="modal fade" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content rounded-4">
        <div class="modal-header">
          <h5 class="modal-title" id="authModalLabel">{{ __('messages.SignInToContinue') }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('messages.Close') }}"></button>
        </div>

        <div class="modal-body">
          <ul class="nav nav-pills justify-content-center mb-3" id="authTabs" role="tablist">
            <li class="nav-item" role="presentation">
              <button class="nav-link active" id="login-tab" data-bs-toggle="tab" data-bs-target="#tab-login" type="button" role="tab">
                <i class="bi bi-box-arrow-in-right me-1"></i>{{ __('messages.Login') }}
              </button>
            </li>
            <li class="nav-item" role="presentation">
              <button class="nav-link" id="register-tab" data-bs-toggle="tab" data-bs-target="#tab-register" type="button" role="tab">
                <i class="bi bi-person-plus me-1"></i>{{ __('messages.Register') }}
              </button>
            </li>
          </ul>

          <div class="tab-content">
            {{-- Login --}}
            <div class="tab-pane fade show active" id="tab-login" role="tabpanel" aria-labelledby="login-tab">
              <form method="POST" action="{{ route('store.login') }}">
                @csrf
                <input type="hidden" name="redirect" value="{{ route('checkout') }}">
                <div class="mb-3">
                  <label class="form-label">{{ __('messages.Email') }}</label>
                  <input type="email" name="email" class="form-control" required autocomplete="email">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ __('messages.Password') }}</label>
                  <input type="password" name="password" class="form-control" required autocomplete="current-password">
                </div>
                <div class="d-flex align-items-center justify-content-between">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                    <label class="form-check-label" for="remember_me">{{ __('messages.RememberMe') }}</label>
                  </div>
                </div>
                <div class="mt-3 d-grid">
                  <button type="submit" class="btn btn-primary">{{ __('messages.SignIn') }}</button>
                </div>
              </form>
            </div>

            {{-- Register --}}
            <div class="tab-pane fade" id="tab-register" role="tabpanel" aria-labelledby="register-tab">
              <form method="POST" action="{{ route('store.register') }}">
                @csrf
                <input type="hidden" name="redirect" value="{{ route('checkout') }}">
                <div class="mb-3">
                  <label class="form-label">{{ __('messages.Name') }}</label>
                  <input type="text" name="name" class="form-control" required autocomplete="name">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ __('messages.Email') }}</label>
                  <input type="email" name="email" class="form-control" required autocomplete="email">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ __('messages.Phone') }}</label>
                  <input type="tel" name="phone" class="form-control" required autocomplete="tel">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ __('messages.Address') }}</label>
                  <input type="text" name="address" class="form-control" required autocomplete="street-address">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ __('messages.Password') }}</label>
                  <input type="password" name="password" class="form-control" required autocomplete="new-password">
                </div>
                <div class="mb-3">
                  <label class="form-label">{{ __('messages.ConfirmPassword') }}</label>
                  <input type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                </div>
                <div class="mt-3 d-grid">
                  <button type="submit" class="btn btn-success">{{ __('messages.CreateAccount') }}</button>
                </div>
              </form>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  {{-- Toast for stock limit alerts --}}
  <div id="store-stock-toast" class="hidden alert alert-warning shadow-lg mb-0" role="alert"></div>

  <script src="{{ $jsBootstrap }}"></script>
  <script src="{{ global_asset('store_files/js/store-layout.js') }}"></script>

  {!! $s->custom_js ?? '' !!}
</body>
</html>


