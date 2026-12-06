<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Sistem Monitoring Inkubator Telur Bebek Berbasis IoT</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Bootstrap Icons via CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Custom Auth Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="ds-auth-body"
      data-flash-status="{{ session('status') }}"
      data-flash-error="{{ $errors->first('auth') }}">

    <main class="ds-auth-wrapper">
        <div class="ds-auth-card">
            <div class="row g-0">
                <!-- Left Column: Brand & Incubator Visual (Desktop >= 992px) -->
                <div class="col-lg-6 d-none d-lg-flex ds-auth-brand-panel">
                    <div class="ds-auth-brand-inner">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="ds-auth-logo-mark" aria-hidden="true">
                                <svg width="44" height="44" viewBox="0 0 44 44" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect width="44" height="44" rx="12" fill="#D15102"/>
                                    <path d="M22 9.5C16.9 9.5 13 17.4 13 24.1C13 29.5 17 33.2 22 33.2C27 33.2 31 29.5 31 24.1C31 17.4 27.1 9.5 22 9.5Z" fill="#FFFFFF"/>
                                    <path d="M17.5 24.2C17.5 21.6 18.7 18.3 20.3 16.1" stroke="#D15102" stroke-width="2" stroke-linecap="round"/>
                                    <circle cx="29" cy="14" r="3" fill="#F07529" stroke="#FFFFFF" stroke-width="1.6"/>
                                </svg>
                            </div>
                            <div>
                                <div class="ds-auth-brand-name">Sistem Monitoring</div>
                                <div class="ds-auth-brand-tagline">Inkubator Telur Bebek Berbasis IoT</div>
                            </div>
                        </div>

                        <!-- Simple Vector Illustration: IoT Duck Egg Incubator -->
                        <div class="ds-auth-illustration my-4" aria-hidden="true">
                            <svg viewBox="0 0 320 190" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-100 h-auto">
                                <!-- Incubator Chamber Frame -->
                                <rect x="24" y="24" width="272" height="142" rx="18" fill="#B35419"/>
                                <rect x="36" y="36" width="248" height="118" rx="12" fill="#FFFFFF"/>
                                <!-- Sensor Header Bar -->
                                <rect x="48" y="48" width="224" height="28" rx="8" fill="#FAF3EE"/>
                                <circle cx="64" cy="62" r="5" fill="#D15102"/>
                                <rect x="76" y="58" width="64" height="8" rx="4" fill="#C4835A"/>
                                <rect x="208" y="55" width="52" height="14" rx="7" fill="#E8F6ED"/>
                                <circle cx="218" cy="62" r="3" fill="#1B7A3D"/>
                                <rect x="225" y="59.5" width="26" height="5" rx="2.5" fill="#1B7A3D"/>
                                <!-- Egg Tray & Duck Eggs -->
                                <rect x="48" y="128" width="224" height="10" rx="5" fill="#E9D6C8"/>
                                <ellipse cx="94" cy="111" rx="16" ry="20" fill="#F07529"/>
                                <ellipse cx="140" cy="111" rx="16" ry="20" fill="#D15102"/>
                                <ellipse cx="186" cy="111" rx="16" ry="20" fill="#C4835A"/>
                                <ellipse cx="232" cy="111" rx="16" ry="20" fill="#BF7C52"/>
                                <!-- Highlight arcs on eggs -->
                                <path d="M88 104C89.5 100 92 98 95 98" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                                <path d="M134 104C135.5 100 138 98 141 98" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                                <path d="M180 104C181.5 100 184 98 187 98" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                                <path d="M226 104C227.5 100 230 98 233 98" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/>
                            </svg>
                        </div>

                        <p class="ds-auth-brand-desc mb-4">
                            Pantau dan kelola kondisi inkubator telur bebek dengan lebih mudah melalui satu sistem monitoring terintegrasi.
                        </p>

                        <div class="d-flex flex-column gap-2">
                            <div class="ds-auth-feature-item">
                                <i class="bi bi-thermometer-half" aria-hidden="true"></i>
                                <span>Pemantauan Suhu, Kelembapan &amp; Kualitas Udara</span>
                            </div>
                            <div class="ds-auth-feature-item">
                                <i class="bi bi-shield-lock" aria-hidden="true"></i>
                                <span>Akses Dashboard Terlindungi PIN 4 Digit</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Login Form Card -->
                <div class="col-12 col-lg-6 ds-auth-form-panel">
                    <!-- Compact Brand Strip for Mobile & Tablet (< 992px) -->
                    <div class="ds-auth-mobile-brand d-flex d-lg-none align-items-center gap-2 mb-4">
                        <div class="ds-auth-mobile-logo" aria-hidden="true">
                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect width="36" height="36" rx="10" fill="#D15102"/>
                                <path d="M18 7.5C13.8 7.5 10.5 14.2 10.5 19.8C10.5 24.4 13.85 27.5 18 27.5C22.15 27.5 25.5 24.4 25.5 19.8C25.5 14.2 22.2 7.5 18 7.5Z" fill="#FFFFFF"/>
                                <path d="M14.2 19.8C14.2 17.6 15.2 14.9 16.5 13.1" stroke="#D15102" stroke-width="1.8" stroke-linecap="round"/>
                                <circle cx="23.5" cy="12" r="2.5" fill="#F07529" stroke="#FFFFFF" stroke-width="1.4"/>
                            </svg>
                        </div>
                        <div>
                            <div class="fw-bold text-dark lh-sm">Sistem Monitoring</div>
                            <div class="text-muted ds-auth-xs">Inkubator Telur Bebek Berbasis IoT</div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h1 class="ds-auth-title">Selamat Datang Kembali</h1>
                        <p class="ds-auth-subtitle">
                            Silakan masukkan nama lengkap dan PIN untuk melanjutkan ke dashboard monitoring.
                        </p>
                    </div>

                    @if (session('status'))
                        <div class="alert ds-auth-alert ds-auth-alert--success d-flex align-items-center gap-2 mb-3" role="alert">
                            <i class="bi bi-check-circle-fill flex-shrink-0" aria-hidden="true"></i>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if ($errors->has('auth'))
                        <div class="alert ds-auth-alert ds-auth-alert--error d-flex align-items-center gap-2 mb-3" role="alert">
                            <i class="bi bi-exclamation-circle-fill flex-shrink-0" aria-hidden="true"></i>
                            <span>{{ $errors->first('auth') }}</span>
                        </div>
                    @endif

                    <form id="loginForm" method="POST" action="{{ route('login.process') }}" novalidate>
                        @csrf

                        <!-- Input 1: Nama Lengkap -->
                        <div class="mb-3">
                            <label for="namaLengkapInput" class="form-label ds-auth-label">Nama Lengkap</label>
                            <div class="input-group ds-auth-input-group {{ $errors->has('nama_lengkap') ? 'is-invalid' : '' }}">
                                <span class="input-group-text ds-auth-input-icon" aria-hidden="true">
                                    <i class="bi bi-person"></i>
                                </span>
                                <input type="text"
                                       class="form-control ds-auth-input @error('nama_lengkap') is-invalid @enderror"
                                       id="namaLengkapInput"
                                       name="nama_lengkap"
                                       value="{{ old('nama_lengkap') }}"
                                       placeholder="Masukkan nama lengkap Anda"
                                       maxlength="100"
                                       autocomplete="name"
                                       required>
                            </div>
                            <div class="ds-field-error {{ $errors->has('nama_lengkap') ? '' : 'd-none' }}" id="namaLengkapError" role="alert">
                                {{ $errors->first('nama_lengkap') }}
                            </div>
                        </div>

                        <!-- Input 2: PIN Keamanan (4 Separate 1-Digit Boxes) -->
                        <div class="mb-4">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <label for="pinDigit1" class="form-label ds-auth-label mb-0">PIN Keamanan</label>
                                <button type="button"
                                        class="btn btn-link ds-pin-toggle-btn p-0 text-decoration-none"
                                        id="togglePinVisibilityBtn"
                                        aria-pressed="false">
                                    <i class="bi bi-eye me-1" id="togglePinIcon" aria-hidden="true"></i>
                                    <span id="togglePinText">Tampilkan</span>
                                </button>
                            </div>

                            <input type="hidden" name="pin" id="pinHiddenInput">

                            <div class="ds-pin-grid" role="group" aria-label="Masukkan 4 digit PIN keamanan">
                                <input type="password"
                                       class="form-control ds-pin-digit @error('pin') is-invalid @enderror"
                                       id="pinDigit1"
                                       inputmode="numeric"
                                       pattern="[0-9]"
                                       maxlength="1"
                                       autocomplete="off"
                                       aria-label="Digit 1 PIN">
                                <input type="password"
                                       class="form-control ds-pin-digit @error('pin') is-invalid @enderror"
                                       id="pinDigit2"
                                       inputmode="numeric"
                                       pattern="[0-9]"
                                       maxlength="1"
                                       autocomplete="off"
                                       aria-label="Digit 2 PIN">
                                <input type="password"
                                       class="form-control ds-pin-digit @error('pin') is-invalid @enderror"
                                       id="pinDigit3"
                                       inputmode="numeric"
                                       pattern="[0-9]"
                                       maxlength="1"
                                       autocomplete="off"
                                       aria-label="Digit 3 PIN">
                                <input type="password"
                                       class="form-control ds-pin-digit @error('pin') is-invalid @enderror"
                                       id="pinDigit4"
                                       inputmode="numeric"
                                       pattern="[0-9]"
                                       maxlength="1"
                                       autocomplete="off"
                                       aria-label="Digit 4 PIN">
                            </div>

                            <div class="ds-field-error {{ $errors->has('pin') ? '' : 'd-none' }}" id="pinError" role="alert">
                                {{ $errors->first('pin') }}
                            </div>
                        </div>

                        <button type="submit" class="btn ds-auth-submit-btn w-100" id="loginSubmitBtn">
                            <span class="ds-btn-default d-inline-flex align-items-center justify-content-center gap-2">
                                <i class="bi bi-box-arrow-in-right" aria-hidden="true"></i>
                                <span>Masuk ke Dashboard</span>
                            </span>
                            <span class="ds-btn-loading d-none align-items-center justify-content-center gap-2">
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                <span>Memverifikasi...</span>
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap 5.3 Bundle JS via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <!-- SweetAlert2 11 via CDN -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>

    <!-- Custom Auth JS -->
    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>
