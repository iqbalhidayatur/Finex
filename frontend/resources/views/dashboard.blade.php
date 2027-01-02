<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="api-token" content="{{ session('api_token') }}">
    <title>Dashboard</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite('resources/css/global.css')
    @vite('resources/css/ai-assistant.css')
    @vite('resources/css/dashboard.css')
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
                    <div class="alert alert-success alert-dismissible fade show mx-4 mt-3">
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

                <div class="main gap-3 d-flex flex-column">
                    <div class="dashboard d-flex justify-content-between align-items-center flex-row">
                        <div class="dashboard-head">
                            <h2>Dashboard</h2>
                            <p>See your finance resume here</p>
                        </div>
                        <div class="dashboard-btn d-flex flex-row gap-2">
                            <div class="btn-dashboard btn-add" data-bs-toggle="modal" data-bs-target="#incomeModal" role="button" tabindex="0"><i class="bi bi-plus"></i></div>
                            <div class="btn-dashboard btn-out" data-bs-toggle="modal" data-bs-target="#outcomeModal" role="button" tabindex="0"><i class="bi bi-dash"></i></div>
                        </div>
                    </div>

                    @php
                        $monthIncome = collect($transactions)->where('type', 'income')->sum('amount');
                        $monthOutcome = collect($transactions)->where('type', 'outcome')->sum('amount');
                    @endphp

                    <div class="d-flex flex-row gap-2 w-100 h-100">
                        <!-- Card Balances -->
                        <div class="balance card w-100 d-flex flex-column justify-content-between">
                            <div class="balance-header d-flex w-100 justify-content-between align-items-start flex-wrap gap-2">
                                <div>
                                    <h2>Balances</h2>
                                    <p>Check your overall balances here</p>
                                </div>

                                <!-- Badge Pill Ringkasan -->
                                <div class="balance-pills d-flex flex-row gap-2">
                                    <div class="balance-pill pill-income" title="Total Income">
                                        <i class="bi bi-arrow-down-left"></i>
                                        <span>+ Rp {{ number_format($monthIncome, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="balance-pill pill-outcome" title="Total Outcome">
                                        <i class="bi bi-arrow-up-right"></i>
                                        <span>- Rp {{ number_format($monthOutcome, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="value d-flex w-100 flex-row justify-content-between align-items-center">
                                <h1 id="balanceAmount" data-balance="Rp {{ number_format($totalBalance, 0, ',', '.') }}">
                                    Rp {{ number_format($totalBalance, 0, ',', '.') }}
                                </h1>
                                <button type="button" id="toggleBalance" class="btn-toggle-balance" aria-label="Toggle balance visibility">
                                    <i class="bi bi-eye-fill" id="toggleBalanceIcon"></i>
                                </button>
                            </div>

                            <div class="balance-footer d-flex w-100 justify-content-between align-items-center">
                                <span><i class="bi bi-wallet2 me-1"></i> {{ $wallets->count() }} Active Wallets</span>
                                <a href="/report" class="balance-link">
                                    View Report <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>

                        <!-- Saving Goals (ringkasan: 1 goal utama, sisanya lewat modal) -->
                        <div class="savings card d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <div class="d-flex justify-content-center align-items-start flex-column">
                                    <h2>Saving Goals</h2>
                                    <p>Your saving goals here</p>
                                </div>

                                <div class="d-flex gap-1">
                                    @if ($savingGoals->count() > 0)
                                        <button type="button"
                                                class="btn btn-sm btn-outline-secondary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#savingGoalsListModal"
                                                title="Lihat semua goal">
                                            <i class="bi bi-list-ul"></i>
                                            <span>{{ $savingGoals->count() }}</span>
                                        </button>
                                    @endif

                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#savingGoalModal"
                                            title="Tambah goal">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </div>
                            </div>

                            @php
                                $mainGoal = $savingGoals->first();
                            @endphp

                            @if ($mainGoal)
                                <h3>{{ $mainGoal->name }}</h3>

                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar"
                                         role="progressbar"
                                         style="width: {{ $mainGoal->progress }}%"
                                         aria-valuenow="{{ $mainGoal->progress }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100">
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between mt-2">
                                    <small>{{ $mainGoal->progress }}% tercapai</small>
                                    <small>
                                        Rp{{ number_format($mainGoal->target_amount, 0, ',', '.') }}
                                    </small>
                                </div>

                                <div class="target d-flex w-100 justify-content-between align-items-center mt-3">
                                    @if ($mainGoal->remaining_amount > 0)
                                        <p class="mb-0">
                                            Sisa Rp{{ number_format($mainGoal->remaining_amount, 0, ',', '.') }}
                                        </p>

                                        <button type="button"
                                                class="btn btn-sm btn-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#addSavingsModal"
                                                data-id="{{ $mainGoal->id }}"
                                                data-name="{{ $mainGoal->name }}"
                                                data-remaining="{{ $mainGoal->remaining_amount }}">
                                            Tambah Tabungan
                                        </button>
                                    @else
                                        <p class="mb-0 text-success">
                                            <i class="bi bi-check-circle"></i> Target tercapai!
                                        </p>
                                    @endif
                                </div>
                            @else
                                <div class="my-auto text-center">
                                    <p>Belum ada target tabungan.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="d-flex flex-row gap-2 h-100">
                        <div class="chart-card d-flex h-100 flex-column">
                            <div class="chart-header">
                                <div>
                                    <h2>Transaction Overview</h2>
                                    <p>Income vs Outcome</p>
                                </div>

                                <select id="chartRange">
                                    <option value="7">7 Hari Terakhir</option>
                                    <option value="30" selected>30 Hari Terakhir</option>
                                    <option value="month">Bulan Ini</option>
                                    <option value="all">Semua Data</option>
                                </select>
                            </div>

                            <div class="chart-container">
                                <canvas id="transactionChart"></canvas>
                            </div>
                        </div>

                        <div class="card recent-act d-flex w-100 h-100">
                            <div class="d-flex justify-content-between align-items-center w-100">

                                <div class="recent-activity d-flex h-100 flex-column">
                                    <div class="d-flex flex-row justify-content-between align-items-center">
                                        <h2>Recent Activity</h2>
                                        <a href="/report">
                                            <i class="bi bi-arrow-right-circle"></i>
                                        </a>
                                    </div>

                                    @forelse ($activities as $activity)
                                        <div class="activity-item">
                                            <div class="activity-info">
                                                <h4>{{ $activity['description'] }}</h4>

                                                <p>
                                                    {{ \Carbon\Carbon::parse($activity['date'])->format('d M Y') }}
                                                    · {{ ucfirst($activity['category']) }}
                                                </p>
                                            </div>

                                            <span class="activity-amount {{ $activity['type'] }}">
                                                {{ $activity['type'] === 'income' ? '+' : '-' }}
                                                Rp {{ number_format($activity['amount'], 0, ',', '.') }}
                                            </span>
                                        </div>
                                    @empty
                                        <p>Belum ada aktivitas.</p>
                                    @endforelse
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="wallet-section">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h2 class="wallet-section-title">My Wallets</h2>
                            <a href="/management" class="wallet-view-all">
                                View All <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>

                        <div class="wallet">
                            @forelse ($wallets as $wallet)
                                <div class="card wallet-card">
                                    <div class="wallet-card-header">
                                        <div class="wallet-icon">
                                            <i class="bi bi-wallet2"></i>
                                        </div>

                                        <span class="wallet-category">
                                            {{ $wallet['category'] }}
                                        </span>
                                    </div>

                                    <div class="wallet-card-info">
                                        <h3>{{ $wallet['name'] }}</h3>

                                        <p>
                                            {{ $wallet['description'] ?: 'My Wallet' }}
                                        </p>
                                    </div>

                                    <div class="wallet-balance">
                                        <small>Current Balance</small>
                                        <h2>
                                            Rp{{ number_format($wallet['balance'], 0, ',', '.') }}
                                        </h2>
                                    </div>
                                </div>
                            @empty
                                <p>Belum ada wallet.</p>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>
        </section>
    </main>

    <!-- Modal: Daftar Semua Saving Goal -->
    <div class="modal fade" id="savingGoalsListModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Semua Saving Goal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="d-flex flex-column gap-3">
                        @forelse ($savingGoals as $goal)
                            <div class="border rounded-3 p-3">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <h6 class="mb-1">{{ $goal->name }}</h6>
                                        <small class="text-muted">
                                            {{ $goal->description ?: 'Saving goal' }}
                                        </small>
                                    </div>

                                    <div class="dropdown">
                                        <button class="btn btn-sm"
                                                type="button"
                                                data-bs-toggle="dropdown"
                                                aria-expanded="false">
                                            <i class="bi bi-three-dots"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <button type="button"
                                                        class="dropdown-item"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#savingGoalModal"
                                                        data-id="{{ $goal->id }}"
                                                        data-name="{{ $goal->name }}"
                                                        data-description="{{ $goal->description }}"
                                                        data-target="{{ $goal->target_amount }}"
                                                        data-saved="{{ $goal->saved_amount }}"
                                                        data-date="{{ $goal->target_date?->format('Y-m-d') }}">
                                                    Edit Goal
                                                </button>
                                            </li>

                                            <li>
                                                <form method="POST"
                                                      action="{{ route('saving-goals.destroy', $goal) }}"
                                                      onsubmit="return confirm('Hapus saving goal ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit" class="dropdown-item text-danger">
                                                        Hapus Goal
                                                    </button>
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-end mt-3">
                                    <div>
                                        <small class="text-muted d-block">Tabungan terkumpul</small>
                                        <strong>Rp{{ number_format($goal->saved_amount, 0, ',', '.') }}</strong>
                                        <small class="text-muted">
                                            dari Rp{{ number_format($goal->target_amount, 0, ',', '.') }}
                                        </small>
                                    </div>

                                    @if ($goal->target_date)
                                        <small class="text-muted">
                                            <i class="bi bi-calendar-event"></i>
                                            {{ $goal->target_date->format('d M Y') }}
                                        </small>
                                    @endif
                                </div>

                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar"
                                         role="progressbar"
                                         style="width: {{ $goal->progress }}%"
                                         aria-valuenow="{{ $goal->progress }}"
                                         aria-valuemin="0"
                                         aria-valuemax="100">
                                    </div>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <small>{{ $goal->progress }}%</small>

                                    @if ($goal->remaining_amount > 0)
                                        <div class="d-flex align-items-center gap-2">
                                            <small>
                                                Sisa Rp{{ number_format($goal->remaining_amount, 0, ',', '.') }}
                                            </small>
                                            <button type="button"
                                                    class="btn btn-sm btn-outline-primary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#addSavingsModal"
                                                    data-id="{{ $goal->id }}"
                                                    data-name="{{ $goal->name }}"
                                                    data-remaining="{{ $goal->remaining_amount }}">
                                                <i class="bi bi-plus-circle"></i>
                                                Tambah
                                            </button>
                                        </div>
                                    @else
                                        <small class="text-success">
                                            <i class="bi bi-check-circle"></i> Target tercapai!
                                        </small>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-center mb-0">Belum ada target tabungan.</p>
                        @endforelse
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button"
                            class="btn btn-primary"
                            data-bs-toggle="modal"
                            data-bs-target="#savingGoalModal">
                        <i class="bi bi-plus-lg"></i> Goal Baru
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Create / Edit Saving Goal -->
    <div class="modal fade" id="savingGoalModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="savingGoalForm"
                      action="{{ route('saving-goals.store') }}"
                      method="POST"
                      data-store-url="{{ route('saving-goals.store') }}">
                    @csrf

                    <div id="savingGoalMethod"></div>

                    <div class="modal-header">
                        <h5 class="modal-title" id="savingGoalTitle">
                            Create Saving Goal
                        </h5>
                        <button type="button" class="btn-close"
                                data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label" for="goalName">Nama Goal</label>
                            <input class="form-control" id="goalName"
                                   name="name" required maxlength="255">
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="goalDescription">Deskripsi</label>
                            <textarea class="form-control" id="goalDescription"
                                      name="description" rows="2"
                                      maxlength="1000"></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="goalTarget">Target Tabungan (Rp)</label>
                            <input type="number" class="form-control"
                                   id="goalTarget" name="target_amount"
                                   min="1" step="0.01" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="goalSaved">Sudah Terkumpul (Rp)</label>
                            <input type="number" class="form-control"
                                   id="goalSaved" name="saved_amount"
                                   min="0" step="0.01" value="0" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="goalDate">Tanggal Target</label>
                            <input type="date" class="form-control"
                                   id="goalDate" name="target_date"
                                   min="{{ now()->toDateString() }}">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"
                                id="goalSubmit">Simpan Goal</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Add Savings -->
    <div class="modal fade" id="addSavingsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form id="addSavingsForm" method="POST" action="#">
                    @csrf

                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Tabungan</h5>
                        <button type="button" class="btn-close"
                                data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <p id="addSavingsGoalName"></p>

                        <p>
                            Sisa target:
                            <strong id="addSavingsRemaining"></strong>
                        </p>

                        <label class="form-label" for="savingAmount">
                            Nominal Tabungan (Rp)
                        </label>

                        <input type="number" class="form-control"
                               id="savingAmount" name="amount"
                               min="0.01" step="0.01" required>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                                data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            Tambah Tabungan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Income Popup -->
    <div class="modal fade" id="incomeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered income-modal-dialog">
            <div class="income-modal-wrapper">

                <form
                    id="incomeForm"
                    data-api-url="/api/transactions"
                >
                    <!-- Income Card -->
                    <div class="modal-content popup-container">

                        <!-- Form Income -->
                        <div class="modal-body income-form">
                            <h2>Add Income</h2>
                            <p>Insert your income in the form below</p>

                            <div class="income d-flex flex-column gap-2">
                                <label for="amount">Amount</label>
                                <input
                                    type="number"
                                    name="amount"
                                    id="amount"
                                    placeholder="Enter amount"
                                    min="1"
                                    required
                                >

                                <label for="description">Description</label>
                                <input
                                    type="text"
                                    name="description"
                                    id="description"
                                    placeholder="Enter description"
                                    required
                                >

                                <label for="incomeCategory">Category</label>
                                <select class="form-select" id="incomeCategory" name="category" required>
                                    <option value="" selected disabled>Select Category</option>
                                    <option value="salary">Salary</option>
                                    <option value="business">Business</option>
                                    <option value="bonus">Bonus</option>
                                    <option value="freelance">Freelance</option>
                                    <option value="investment">Investment</option>
                                    <option value="other">Other</option>
                                </select>

                                <label for="incomeWallet">Wallet</label>
                                    <select class="form-select" id="incomeWallet" name="wallet_id" required>
                                        <option value="" selected disabled>Select Wallet</option>

                                        @foreach ($wallets as $wallet)
                                            <option value="{{ $wallet['id'] }}">
                                                {{ $wallet['name'] }}
                                            </option>
                                        @endforeach
                                    </select>
                            </div>
                        </div>
      
                        <!-- Drop File -->
                        <div class="modal-body file-section">
                            <label for="incomeFile" class="drop-zone">
                                <i class="bi bi-cloud-arrow-up"></i>
                                <p>Drop your file here</p>
                                <span>or click to browse</span>
                                <input
                                    type="file"
                                    name="file"
                                    id="incomeFile"
                                    accept="image/jpeg,image/png,image/webp"
                                    hidden
                                >
                            </label>
                        </div>
                    </div>

                    <!-- Submit di luar card -->
                    <div class="popup-actions">
                        <button type="submit" class="btn-submit btn-submit-income">
                            <i class="bi bi-plus-lg"></i>
                            Add Income
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- Outcome Popup -->
    <div class="modal fade" id="outcomeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered income-modal-dialog">
            <div class="income-modal-wrapper">

                <form
                    id="outcomeForm"
                    data-api-url="/api/transactions"
                >
                    <!-- Outcome Card -->
                    <div class="modal-content popup-container">

                        <!-- Form Outcome -->
                        <div class="modal-body income-form">
                            <h2>Add Outcome</h2>
                            <p>Insert your outcome in the form below</p>

                            <div class="outcome d-flex flex-column gap-2">
                                <label for="outcomeAmount">Amount</label>
                                <input
                                    type="number"
                                    name="amount"
                                    id="outcomeAmount"
                                    placeholder="Enter amount"
                                    min="1"
                                    required
                                >

                                <label for="outcomeDescription">Description</label>
                                <input
                                    type="text"
                                    name="description"
                                    id="outcomeDescription"
                                    placeholder="Enter description"
                                    required
                                >

                                <label for="outcomeCategory">Category</label>
                                <select
                                    class="form-select"
                                    id="outcomeCategory"
                                    name="category"
                                    required
                                >
                                    <option value="" selected disabled>
                                        Select Category
                                    </option>
                                    <option value="food">Food</option>
                                    <option value="transport">Transportation</option>
                                    <option value="shopping">Shopping</option>
                                    <option value="bills">Bills</option>
                                    <option value="entertainment">Entertainment</option>
                                    <option value="other">Other</option>
                                </select>

                                <label for="outcomeWallet">Wallet</label>
                                <select class="form-select" id="outcomeWallet" name="wallet_id" required>
                                    <option value="" selected disabled>Select Wallet</option>

                                    @foreach ($wallets as $wallet)
                                        <option value="{{ $wallet['id'] }}">
                                            {{ $wallet['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Drop File -->
                        <div class="modal-body file-section">
                            <label for="outcomeFile" class="drop-zone outcome-drop-zone">
                                <i class="bi bi-cloud-arrow-up"></i>
                                <p>Drop your file here</p>
                                <span>or click to browse</span>
                                <input
                                    type="file"
                                    name="file"
                                    id="outcomeFile"
                                    accept="image/jpeg,image/png,image/webp"
                                    hidden
                                >
                            </label>
                        </div>

                    </div>

                    <!-- Submit di luar card -->
                    <div class="popup-actions">
                        <button type="submit" class="btn-submit btn-submit-outcome">
                            <i class="bi bi-dash-lg"></i>
                            Add Outcome
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <script id="transactionData" type="application/json">
        @json($transactions)
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @vite('resources/js/dashboard.js')
    @vite('resources/js/ai-assistant.js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>