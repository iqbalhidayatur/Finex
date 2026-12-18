<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Management</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite('resources/css/global.css')
    @vite('resources/css/ai-assistant.css')
    @vite('resources/css/management.css')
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
                    <div class="alert alert-success alert-dismissible fade show mx-4 mt-3"
                        role="alert">
                        {{ session('success') }}

                        <button type="button" class="btn-close"
                                data-bs-dismiss="alert"></button>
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


                <div class="main p-4 d-flex gap-3 flex-column">
                    <h2>Management</h2>
                    <p>Manage your budgeting here</p>

                    <form action="{{ route('wallets.index') }}" method="GET"
                        class="d-flex w-100 gap-3 align-items-center">
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Cari wallet..."
                            value="{{ request('search') }}"
                        >

                        <button type="submit"
                                class="icon-container d-flex justify-content-center align-items-center">
                            <i class="icon bi bi-search"></i>
                        </button>
                    </form>

                    <div class="type-container d-flex flex-row gap-2 justify-content-start align-items-center flex-wrap">
                        <a href="{{ route('wallets.index', ['category' => 'All']) }}"
                            class="wallet-type text-decoration-none">
                            All
                        </a>

                        @foreach ($categories as $category)
                            <a href="{{ route('wallets.index', ['category' => $category]) }}"
                            class="wallet-type text-decoration-none">
                                {{ $category }}
                            </a>
                        @endforeach

                        <button type="button"
                                data-bs-toggle="modal"
                                data-bs-target="#walletModal">
                            <i class="bi bi-plus"></i>
                        </button>
                    </div>

                    <div class="wallet-container">
                        @forelse ($wallets as $wallet)
                            <div class="wallet-card card">
                                <div class="wallet-header">
                                    <div class="wallet-icon blue">
                                        <i class="bi bi-wallet2"></i>
                                    </div>

                                    <div class="dropdown">
                                        <button class="wallet-menu"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false"
                                                type="button">
                                            <i class="bi bi-three-dots"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <button class="dropdown-item"
                                                        type="button"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#walletModal"
                                                        data-id="{{ $wallet['id'] }}"
                                                        data-name="{{ $wallet['name'] }}"
                                                        data-description="{{ $wallet['description'] }}"
                                                        data-limit="{{ $wallet['limit'] ?? '' }}"
                                                        data-category="{{ $wallet['category'] }}"
                                                        data-update-url="{{ route('wallets.update', $wallet['id']) }}">
                                                    <i class="bi bi-pencil me-2"></i>
                                                    Edit Wallet
                                                </button>
                                            </li>

                                            <li>
                                                <form action="{{ route('wallets.destroy', $wallet['id']) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Yakin ingin menghapus wallet ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button class="dropdown-item text-danger" type="submit">
                                                        <i class="bi bi-trash me-2"></i>
                                                        Hapus Wallet
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <h3 title="{{ $wallet['name'] }}">
                                    {{ $wallet['name'] }}
                                </h3>

                                <p class="description">
                                    {{ $wallet['description'] ?: 'Tidak ada deskripsi.' }}
                                </p>

                                <div class="wallet-balance">
                                    <span>Saldo Wallet</span>
                                    <h2>
                                        Rp{{ number_format($wallet['balance'], 0, ',', '.') }}
                                    </h2>
                                </div>

                                <div class="wallet-stat">
                                    <div>
                                        <span>Total Pemasukan</span>
                                        <strong class="text-success">
                                            Rp{{ number_format($wallet['total_income'], 0, ',', '.') }}
                                        </strong>
                                    </div>

                                    <div>
                                        <span>Total Pengeluaran</span>
                                        <strong class="text-danger">
                                            Rp{{ number_format($wallet['total_outcome'], 0, ',', '.') }}
                                        </strong>
                                    </div>
                                </div>

                                @if ($wallet['limit'] !== null)
                                    <div class="wallet-limit">
                                        <div class="d-flex justify-content-between">
                                            <span>Batas Pengeluaran</span>
                                            <strong>
                                                Rp{{ number_format($wallet['limit'], 0, ',', '.') }}
                                            </strong>
                                        </div>

                                        <div class="progress mt-2">
                                            <div
                                                class="progress-bar"
                                                role="progressbar"
                                                style="width: {{ $wallet['usage_percentage'] ?? 0 }}%"
                                                aria-valuenow="{{ $wallet['usage_percentage'] ?? 0 }}"
                                                aria-valuemin="0"
                                                aria-valuemax="100">
                                            </div>
                                        </div>

                                        <small>
                                            Sisa batas:
                                            Rp{{ number_format($wallet['remaining_limit'], 0, ',', '.') }}
                                        </small>
                                    </div>
                                @else
                                    <div class="wallet-limit">
                                        <span>Tanpa batas pengeluaran</span>
                                    </div>
                                @endif

                                <div class="wallet-footer">
                                    <span>Kategori</span>
                                    <strong>{{ $wallet['category'] }}</strong>
                                </div>
                            </div>
                        @empty
                            <div class="wallet-empty text-center py-5">
                                <i class="bi bi-wallet2 fs-1"></i>
                                <h4 class="mt-3">Belum ada wallet</h4>
                                <p>Buat wallet untuk mulai mengatur anggaran.</p>
                            </div>
                        @endforelse
                    </div>

                </div>
            </div>
        </section>


        <div class="modal fade" id="walletModal" tabindex="-1"
            aria-labelledby="walletModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form id="walletForm"
                    action="{{ route('wallets.store') }}"
                    data-store-url="{{ route('wallets.store') }}"
                    method="POST">
                        @csrf

                        <div id="walletMethod"></div>

                        <div class="modal-header">
                            <h5 class="modal-title" id="walletModalLabel">
                                Tambah Wallet
                            </h5>

                            <button type="button"
                                    class="btn-close"
                                    data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                        </div>

                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="walletName" class="form-label">
                                    Nama Wallet
                                </label>
                                <input type="text" name="name" id="walletName"
                                    class="form-control" required
                                    maxlength="255">
                            </div>

                            <div class="mb-3">
                                <label for="walletDescription" class="form-label">
                                    Deskripsi
                                </label>
                                <textarea name="description"
                                        id="walletDescription"
                                        class="form-control"
                                        rows="3" maxlength="1000"></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="walletLimit" class="form-label">
                                    Batas Pengeluaran (Rp)
                                </label>

                                <input
                                    type="number"
                                    name="limit"
                                    id="walletLimit"
                                    class="form-control"
                                    min="0"
                                    step="0.01"
                                    placeholder="Kosongkan jika tanpa batas">
                            </div>

                            <div class="mb-3">
                                <label for="walletCategory" class="form-label">
                                Kategori
                            </label>

                            <select
                                name="category"
                                id="walletCategory"
                                class="form-select"
                                required>

                                <option value="" selected disabled>
                                    Pilih Kategori
                                </option>
                                <option value="Monthly Expenses">Monthly Expenses</option>
                                <option value="Operational">Operational</option>
                                <option value="Savings">Savings</option>
                                <option value="Emergency Fund">Emergency</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary"
                                    data-bs-dismiss="modal">
                                Batal
                            </button>

                            <button type="submit" class="btn btn-primary"
                                    id="walletSubmit">
                                Simpan Wallet
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </main>

    @vite('resources/js/ai-assistant.js')
    @vite('resources/js/management.js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>