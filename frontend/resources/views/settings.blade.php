<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Settings</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite('resources/css/global.css')
    @vite('resources/css/ai-assistant.css')
    @vite('resources/css/settings.css')
</head>

<body>
    <main>
        <section class="d-flex flex-row">
            <aside class="justify-content-start align-items-center flex-column ps-4 pe-4">
                @include('_sidebar')
            </aside>

            <div class="main-content">
                @include('_header')

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show mx-4 mt-3" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger mx-4 mt-3">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="main d-flex flex-column gap-3">

                    <div class="page-head">
                        <h2>Settings</h2>
                        <p>Atur akun, preferensi tampilan, dan notifikasi kamu</p>
                    </div>

                    <!-- Profile -->
                    <div class="set-card">
                        <div class="set-card-head">
                            <div class="set-icon"><i class="bi bi-person"></i></div>
                            <div>
                                <h3>Profile</h3>
                                <p>Informasi dasar akun kamu</p>
                            </div>
                        </div>

                        <form action="{{ route('settings.profile') }}" method="POST" class="set-form">
                            @csrf
                            @method('PUT')

                            <div class="set-grid">
                                <div class="set-field">
                                    <label for="name">Name</label>
                                    <input type="text" id="name" name="name"
                                        value="{{ old('name', session('api_user.name', '')) }}" required>
                                </div>

                                <div class="set-field">
                                    <label for="email">Email</label>
                                    <input type="email" id="email" name="email"
                                        value="{{ old('email', session('api_user.email', '')) }}" required>
                                </div>
                            </div>

                            <div class="set-actions">
                                <button type="submit" class="btn-save">Save Profile</button>
                            </div>
                        </form>
                    </div>

                    <!-- Password -->
                    <div class="set-card">
                        <div class="set-card-head">
                            <div class="set-icon"><i class="bi bi-shield-lock"></i></div>
                            <div>
                                <h3>Security</h3>
                                <p>Ganti password secara berkala agar akun tetap aman</p>
                            </div>
                        </div>

                        <form action="{{ route('settings.password') }}" method="POST" class="set-form" id="passwordForm">
                            @csrf
                            @method('PUT')

                            <div class="set-grid set-grid-3">
                                <div class="set-field">
                                    <label for="current_password">Current Password</label>
                                    <input type="password" id="current_password" name="current_password" required>
                                </div>

                                <div class="set-field">
                                    <label for="password">New Password</label>
                                    <input type="password" id="password" name="password" minlength="8" required>
                                </div>

                                <div class="set-field">
                                    <label for="password_confirmation">Confirm Password</label>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                        minlength="8" required>
                                </div>
                            </div>

                            <small class="set-error" id="passwordError"></small>

                            <div class="set-actions">
                                <button type="submit" class="btn-save">Update Password</button>
                            </div>
                        </form>
                    </div>

                    <!-- Preferences (disimpan di browser) -->
                    <div class="set-card">
                        <div class="set-card-head">
                            <div class="set-icon"><i class="bi bi-sliders"></i></div>
                            <div>
                                <h3>Preferences</h3>
                                <p>Tersimpan di browser ini</p>
                            </div>
                        </div>

                        <div class="set-grid">
                            <div class="set-field">
                                <label for="prefCurrency">Currency</label>
                                <select id="prefCurrency" data-pref="currency">
                                    <option value="IDR">Rupiah (Rp)</option>
                                    <option value="USD">US Dollar ($)</option>
                                    <option value="EUR">Euro (€)</option>
                                </select>
                            </div>

                            <div class="set-field">
                                <label for="prefRange">Default Analytics Range</label>
                                <select id="prefRange" data-pref="range">
                                    <option value="7">7 Hari Terakhir</option>
                                    <option value="30">30 Hari Terakhir</option>
                                    <option value="month">Bulan Ini</option>
                                    <option value="all">Semua Data</option>
                                </select>
                            </div>

                            <div class="set-field">
                                <label for="prefDate">Date Format</label>
                                <select id="prefDate" data-pref="dateFormat">
                                    <option value="dd/mm/yyyy">DD/MM/YYYY</option>
                                    <option value="mm/dd/yyyy">MM/DD/YYYY</option>
                                    <option value="yyyy-mm-dd">YYYY-MM-DD</option>
                                </select>
                            </div>

                            <div class="set-field">
                                <label for="prefLanguage">Language</label>
                                <select id="prefLanguage" data-pref="language">
                                    <option value="en" selected>English (Default)</option>
                                    <option value="id">Bahasa Indonesia</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Notifications -->
                    <div class="set-card">
                        <div class="set-card-head">
                            <div class="set-icon"><i class="bi bi-bell"></i></div>
                            <div>
                                <h3>Notifications</h3>
                                <p>Pilih pengingat yang ingin kamu terima</p>
                            </div>
                        </div>

                        <div class="set-toggles">
                            <label class="set-toggle">
                                <div>
                                    <h4>Budget alerts</h4>
                                    <p>Beri tahu saat pengeluaran mendekati batas budget</p>
                                </div>
                                <input type="checkbox" data-pref="notifBudget">
                                <span class="switch"></span>
                            </label>

                            <label class="set-toggle">
                                <div>
                                    <h4>Weekly summary</h4>
                                    <p>Ringkasan pemasukan dan pengeluaran tiap minggu</p>
                                </div>
                                <input type="checkbox" data-pref="notifWeekly">
                                <span class="switch"></span>
                            </label>

                            <label class="set-toggle">
                                <div>
                                    <h4>AI insights</h4>
                                    <p>Saran hemat dari Finex AI berdasarkan transaksi kamu</p>
                                </div>
                                <input type="checkbox" data-pref="notifAi">
                                <span class="switch"></span>
                            </label>
                        </div>
                    </div>

                    <!-- Danger -->
                    <div class="set-card set-danger">
                        <div class="set-card-head">
                            <div class="set-icon"><i class="bi bi-exclamation-triangle"></i></div>
                            <div>
                                <h3>Reset</h3>
                                <p>Kembalikan semua preferensi di browser ke pengaturan awal</p>
                            </div>
                        </div>

                        <div class="set-actions">
                            <button type="button" class="btn-reset" id="resetPrefs">Reset Preferences</button>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <div class="set-toast" id="setToast" role="status" aria-live="polite">Preferences saved</div>

    @vite('resources/js/settings.js')
    @vite('resources/js/ai-assistant.js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>