<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Help</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    @vite('resources/css/global.css')
    @vite('resources/css/ai-assistant.css')
    @vite('resources/css/help.css')
</head>

<body>
    <main>
        <section class="d-flex flex-row">
            <aside class="justify-content-start align-items-center flex-column ps-4 pe-4">
                @include('_sidebar')
            </aside>

            <div class="main-content">
                @include('_header')

                <div class="main d-flex flex-column gap-3">

                    <div class="help-hero">
                        <h2>How can we help you?</h2>
                        <p>Cari jawaban atau pelajari cara memakai Finex</p>

                        <div class="help-search">
                            <i class="bi bi-search"></i>
                            <input type="text" id="helpSearch" placeholder="Cari pertanyaan..."
                                aria-label="Search help">
                        </div>
                    </div>

                    <!-- Quick guides -->
                    <div class="help-guides" id="helpGuides">
                        <a href="{{ route('dashboard') }}" class="guide-card">
                            <div class="set-icon"><i class="bi bi-grid"></i></div>
                            <h3>Dashboard</h3>
                            <p>Lihat saldo, pemasukan, pengeluaran, dan transaksi terbaru.</p>
                        </a>

                        <a href="{{ url('/report') }}" class="guide-card">
                            <div class="set-icon"><i class="bi bi-file-earmark-text"></i></div>
                            <h3>Report</h3>
                            <p>Catat dan tinjau riwayat transaksi kamu.</p>
                        </a>

                        <a href="{{ url('/management') }}" class="guide-card">
                            <div class="set-icon"><i class="bi bi-wallet2"></i></div>
                            <h3>Management</h3>
                            <p>Kelola kategori, budget, dan target keuangan.</p>
                        </a>

                        <a href="{{ url('/costcalculator') }}" class="guide-card">
                            <div class="set-icon"><i class="bi bi-calculator"></i></div>
                            <h3>Cost Calculator</h3>
                            <p>Hitung estimasi biaya sebelum kamu membeli.</p>
                        </a>

                        <a href="{{ url('/analytics') }}" class="guide-card">
                            <div class="set-icon"><i class="bi bi-graph-up"></i></div>
                            <h3>Analytics</h3>
                            <p>Pahami pola keuangan lewat grafik interaktif.</p>
                        </a>

                        <button type="button" class="guide-card" data-bs-toggle="offcanvas"
                            data-bs-target="#aiAssistant" aria-controls="aiAssistant">
                            <div class="set-icon"><i class="bi bi-stars"></i></div>
                            <h3>Finex AI</h3>
                            <p>Tanya apa saja soal keuanganmu ke asisten AI.</p>
                        </button>
                    </div>

                    <!-- FAQ -->
                    <div class="faq-card">
                        <div class="faq-head">
                            <h3>Frequently Asked Questions</h3>
                            <p>Pertanyaan yang sering ditanyakan</p>
                        </div>

                        <div class="accordion" id="faqAccordion">

                            <div class="accordion-item faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq1">
                                        Bagaimana cara menambahkan transaksi?
                                    </button>
                                </h2>
                                <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Buka halaman Report, lalu tambahkan transaksi baru dengan memilih tipe
                                        (income atau outcome), kategori, nominal, dan tanggal. Transaksi akan langsung
                                        muncul di Dashboard dan Analytics.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq2">
                                        Apa fungsi halaman Management?
                                    </button>
                                </h2>
                                <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Management dipakai untuk mengatur data keuanganmu, seperti kategori dan budget,
                                        agar pencatatan lebih rapi dan mudah dianalisis.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq3">
                                        Bagaimana cara membaca grafik di Analytics?
                                    </button>
                                </h2>
                                <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Overall Chart membandingkan pemasukan dan pengeluaran dalam rentang waktu
                                        pilihanmu. Transaction Distribution menampilkan porsi tiap kategori, dan Top
                                        Spending Categories menunjukkan kategori dengan pengeluaran terbesar.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq4">
                                        Untuk apa Cost Calculator?
                                    </button>
                                </h2>
                                <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Cost Calculator membantu menghitung estimasi total biaya suatu rencana
                                        pembelian atau proyek, sehingga kamu bisa memutuskan sebelum mengeluarkan uang.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq5">
                                        Apakah jawaban Finex AI selalu akurat?
                                    </button>
                                </h2>
                                <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Finex AI bisa membuat kesalahan. Selalu cek ulang angka penting di Dashboard
                                        atau Report sebelum mengambil keputusan keuangan.
                                    </div>
                                </div>
                            </div>

                            <div class="accordion-item faq-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button collapsed" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#faq6">
                                        Bagaimana cara mengganti password atau email?
                                    </button>
                                </h2>
                                <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                    <div class="accordion-body">
                                        Buka halaman <a href="{{ url('/settings') }}">Settings</a>, lalu ubah email di
                                        bagian Profile atau password di bagian Security.
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="faq-empty" id="faqEmpty" hidden>
                            <i class="bi bi-search"></i>
                            <p>Tidak ada hasil. Coba kata kunci lain atau tanya Finex AI.</p>
                        </div>
                    </div>

                    <!-- Contact -->
                    <div class="contact-card">
                        <div>
                            <h3>Masih butuh bantuan?</h3>
                            <p>Hubungi tim support dan kami akan membalas secepatnya.</p>
                        </div>

                        <a href="mailto:Serenity@gmail.com?subject=Finex%20Support" class="btn-contact">
                            <i class="bi bi-envelope me-2"></i>
                            Contact Support
                        </a>
                    </div>

                </div>
            </div>
        </section>
    </main>

    @vite('resources/js/help.js')
    @vite('resources/js/ai-assistant.js')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>