<div id="chat-content" class="hidden fade-in flex-col">
    <div class="page-heading">
        <div class="page-title">
            <div class="row align-items-center">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Chat Konsultasi</h3>
                    <p class="text-subtitle text-muted">Interaksi langsung antara Admin Mitra Rizki, Customer, dan Bot Konsultasi.</p>
                </div>
                <div class="col-12 col-md-6 order-md-2 order-first">
                    <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)" onclick="document.getElementById('nav-dashboard').click()">Dashboard</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Chat Konsultasi</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="row g-4" style="min-height: calc(100vh - 250px);">
            <!-- Daftar Percakapan -->
            <div class="col-12 col-lg-4">
                <div class="card mb-0 h-100 d-flex flex-column overflow-hidden">
                    <div class="card-header border-bottom pb-3">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" placeholder="Cari customer..." class="form-control bg-light border-0">
                        </div>
                    </div>
                    <div class="card-body p-0 flex-grow-1 overflow-y-auto custom-scroll" style="max-height: calc(100vh - 340px);" id="chat-list">
                        <div class="p-4 text-center text-muted fst-italic small">Memuat percakapan...</div>
                    </div>
                </div>
            </div>

            <!-- Jendela Chat (Mazer Chatbox Card) -->
            <div class="col-12 col-lg-8">
                <div class="card mb-0 h-100 d-flex flex-column overflow-hidden">
                    <div id="chat-window-header" class="card-header border-bottom py-3 d-flex justify-content-between align-items-center hidden">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar avatar-md">
                                <span class="avatar-content bg-primary text-white rounded-circle fw-bold">U</span>
                            </div>
                            <div>
                                <h5 id="active-chat-name" class="mb-0 fw-bold" style="color: #25396f;">Customer Name</h5>
                                <small class="text-success fw-bold">Online</small>
                            </div>
                        </div>
                        <button type="button" id="btn-reset-chat" class="btn btn-sm btn-light-danger d-inline-flex align-items-center gap-1" title="Reset/Hapus Chat">
                            <i class="bi bi-trash"></i>
                            <span>Reset</span>
                        </button>
                    </div>

                    <div id="chat-messages" class="card-body flex-grow-1 overflow-y-auto custom-scroll p-4 space-y-4" style="background-color: #f8faff; max-height: calc(100vh - 390px); min-height: 360px;">
                        <div class="h-100 d-flex flex-column align-items-center justify-content-center text-muted py-5">
                            <i class="bi bi-chat-dots fs-1 opacity-25 mb-2"></i>
                            <p class="fw-bold fst-italic mb-0">Pilih percakapan untuk memulai</p>
                        </div>
                    </div>

                    <div id="chat-input-container" class="card-footer bg-white border-top p-3 hidden">
                        <div class="input-group">
                            <input type="text" id="chat-input" placeholder="Ketik balasan..." class="form-control">
                            <button type="button" id="btn-send-chat" class="btn btn-primary px-4 fw-bold d-inline-flex align-items-center gap-2">
                                <i class="bi bi-cursor-fill"></i>
                                <span>Kirim</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
