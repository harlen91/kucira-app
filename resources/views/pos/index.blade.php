@extends('layouts.admin')

@section('title', 'Mesin Kasir (POS)')

@push('css')
<style>
    .service-card {
        cursor: pointer;
        transition: transform 0.2s;
    }
    .service-card:hover {
        transform: scale(1.02);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    .cart-container {
        position: sticky;
        top: 20px;
        max-height: 85vh;
        overflow-y: auto;
    }
    .customer-search-wrapper {
        position: relative;
    }
    .customer-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 1050;
        background: #fff;
        border: 1px solid #d1d3e2;
        border-radius: 0.35rem;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        max-height: 280px;
        overflow-y: auto;
        display: none;
        margin-top: 2px;
    }
    .customer-dropdown-header {
        padding: 0.4rem 0.75rem;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #858796;
        background-color: #f8f9fc;
        border-bottom: 1px solid #eaecf4;
    }
    .customer-option {
        padding: 0.55rem 0.75rem;
        cursor: pointer;
        border-bottom: 1px solid #f1f3f9;
        transition: background-color 0.12s;
    }
    .customer-option:hover,
    .customer-option.active {
        background-color: #eef2ff;
    }
    .customer-option-action {
        padding: 0.55rem 0.75rem;
        cursor: pointer;
        background-color: #f8f9fc;
        font-size: 0.82rem;
    }
    .customer-option-action:hover,
    .customer-option-action.active {
        background-color: #e0e7ff;
    }
    .btn-xs-pos {
        padding: 0.15rem 0.45rem;
        font-size: 0.72rem;
        line-height: 1.3;
    }
</style>
@endpush

@section('content')
<div class="row">
    <!-- Service List (Left) -->
    <div class="col-lg-7 d-md-block">
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Daftar Layanan</h1>
        </div>
        <div class="row">
            @forelse($services as $service)
            <div class="col-md-6 col-xl-4 mb-4">
                <div class="card shadow border-left-info py-2 service-card"
                     data-id="{{ $service->id }}"
                     data-name="{{ $service->name }}"
                     data-price="{{ $service->price }}"
                     data-unit="{{ $service->unit }}">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                    {{ $service->unit }}</div>
                                <div class="h6 mb-0 font-weight-bold text-gray-800">{{ $service->name }}</div>
                                <div class="text-gray-600 mt-1">Rp {{ number_format($service->price, 0, ',', '.') }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-plus-circle fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-warning">Belum ada layanan tersedia. Tambahkan di Master Data.</div>
            </div>
            @endforelse
        </div>
    </div>

    <!-- Cart (Right) -->
    <div class="col-lg-5">
        <div class="card shadow mb-4 cart-container">
            <div class="card-header py-3 bg-primary text-white">
                <h6 class="m-0 font-weight-bold">Keranjang Belanja</h6>
            </div>
            <div class="card-body">
                <div class="form-group mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <label class="mb-0 font-weight-bold text-gray-800">Pelanggan</label>
                        <div>
                            <button type="button" class="btn btn-outline-primary btn-xs-pos font-weight-bold" id="btn-open-quick-add" title="Daftarkan pelanggan baru">
                                <i class="fas fa-user-plus mr-1"></i> Baru
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-xs-pos font-weight-bold ml-1" id="btn-select-walk-in" title="Transaksi tanpa data pelanggan">
                                <i class="fas fa-walking mr-1"></i> Umum
                            </button>
                        </div>
                    </div>

                    <!-- Mode 1: Pencarian Pelanggan (AJAX) -->
                    <div id="customer-search-section" class="customer-search-wrapper">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white"><i class="fas fa-search text-gray-500"></i></span>
                            </div>
                            <input type="text"
                                id="customer-search-input"
                                class="form-control"
                                placeholder="Ketik Nama atau No. HP / WA..."
                                autocomplete="off">
                            <div class="input-group-append" id="customer-search-clear-wrap" style="display: none;">
                                <button class="btn btn-outline-secondary" type="button" id="btn-clear-search" title="Hapus pencarian">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <div id="customer-search-results" class="customer-dropdown"></div>
                    </div>

                    <!-- Mode 2: Quick Add Pelanggan Baru (Inline) -->
                    <div id="quick-add-customer-box" class="border rounded p-3 bg-light mt-2" style="display: none;">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small font-weight-bold text-primary">
                                <i class="fas fa-user-plus mr-1"></i> Pelanggan Baru
                            </span>
                            <button type="button" class="close small" id="btn-cancel-quick-add" aria-label="Tutup">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>

                        <div id="quick-add-error" class="alert alert-danger py-2 px-2 small mb-2" style="display: none;"></div>
                        <div id="quick-duplicate-alert" class="alert alert-warning py-2 px-2 small mb-2" style="display: none;"></div>

                        <div class="form-group mb-2">
                            <input type="text" id="quick-customer-name" class="form-control form-control-sm" placeholder="Nama lengkap pelanggan *" maxlength="255">
                        </div>
                        <div class="form-group mb-2">
                            <input type="text" id="quick-customer-phone" class="form-control form-control-sm" placeholder="No. HP / WhatsApp (mis. 0812...) *" maxlength="30">
                        </div>
                        <div class="form-group mb-2">
                            <input type="text" id="quick-customer-address" class="form-control form-control-sm" placeholder="Alamat (opsional)" maxlength="500">
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-sm btn-outline-secondary mr-2" id="btn-cancel-quick-add-footer">Batal</button>
                            <button type="button" class="btn btn-sm btn-primary font-weight-bold" id="btn-save-quick-customer">
                                <i class="fas fa-check mr-1"></i> Simpan &amp; Pilih
                            </button>
                        </div>
                    </div>

                    <!-- Mode 3: Kartu Pelanggan Terpilih -->
                    <div id="selected-customer-card" class="border rounded p-2 mt-1 bg-white shadow-sm" style="display: none;">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="d-flex align-items-center flex-wrap">
                                    <strong class="text-dark mr-2" id="selected-customer-name">-</strong>
                                    <span class="badge badge-info" id="selected-customer-badge">Member</span>
                                </div>
                                <div class="small text-muted" id="selected-customer-phone">-</div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-secondary btn-xs-pos font-weight-bold" id="btn-change-customer">
                                Ganti
                            </button>
                        </div>
                        <div id="customer-points-info" class="mt-2 small font-weight-bold text-primary" style="display: none;">
                            <i class="fas fa-star text-warning mr-1"></i> Saldo Poin: <span id="current-points">0</span>
                            <div id="promo-claim-area" class="mt-2" style="display: none;">
                                <div class="alert alert-warning p-2 small border-left-warning shadow-sm mb-0">
                                    <i class="fas fa-gift mr-1"></i> Promo Tersedia!
                                    <button type="button" class="btn btn-sm btn-warning ml-2 font-weight-bold btn-xs-pos" onclick="claimPromo()">TUKAR PROMO</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <hr>
                <div id="cart-items">
                    <p class="text-center text-muted py-3">Keranjang kosong</p>
                </div>
                <div id="promo-applied-badge" class="mb-3" style="display: none;">
                    <span class="badge badge-warning p-2 w-100"><i class="fas fa-check-circle"></i> Promo Digunakan: Gratis {{ $promo_service->name ?? '' }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <h5>Total Tagihan</h5>
                    <h5 id="total-price-text">Rp 0</h5>
                </div>
                <div class="form-group mt-3">
                    <label>Jumlah Bayar (Tunai)</label>
                    <div class="input-group">
                        <div class="input-group-prepend">
                            <span class="input-group-text">Rp</span>
                        </div>
                        <input type="number" id="paid_amount" class="form-control" placeholder="0" oninput="calculateChange()">
                    </div>
                </div>
                <div class="d-flex justify-content-between mt-2">
                    <span>Kembalian</span>
                    <span id="change-text" class="text-info font-weight-bold">Rp 0</span>
                </div>
                <button class="btn btn-success btn-block mt-4 shadow-sm py-3 font-weight-bold" onclick="processCheckout()" id="btn-checkout">
                    <i class="fas fa-check-circle mr-1"></i> PROSES TRANSAKSI (BAYAR)
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Sukses Checkout POS & Cetak Cepat -->
<div class="modal fade" id="checkoutSuccessModal" tabindex="-1" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title font-weight-bold">
                    <i class="fas fa-check-circle mr-2"></i> Transaksi Berhasil!
                </h5>
            </div>
            <div class="modal-body text-center p-4">
                <div class="text-success mb-3">
                    <i class="fas fa-receipt fa-4x"></i>
                </div>
                <h5 class="font-weight-bold text-gray-800" id="success-invoice-no">INV-XXXXX</h5>
                <p class="text-muted small mb-4">Transaksi telah tersimpan dan stok bahan baku otomatis terpotong.</p>

                <div class="d-grid gap-2">
                    <a id="btn-print-receipt" href="#" target="_blank" class="btn btn-primary btn-block btn-lg font-weight-bold mb-2 shadow-sm">
                        <i class="fas fa-print mr-2"></i> CETAK STRUK KASIR
                    </a>
                    <div class="row mb-2">
                        <div class="col-6 pr-1">
                            <a id="btn-print-label" href="#" target="_blank" class="btn btn-warning btn-block font-weight-bold text-dark shadow-sm">
                                <i class="fas fa-tags mr-1"></i> Cetak Label Tag
                            </a>
                        </div>
                        <div class="col-6 pl-1" id="wrap-send-wa">
                            <a id="btn-send-wa" href="#" target="_blank" class="btn btn-success btn-block font-weight-bold shadow-sm">
                                <i class="fab fa-whatsapp mr-1"></i> Kirim WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light d-flex justify-content-between">
                <a id="btn-detail-trx" href="#" class="btn btn-outline-secondary font-weight-bold">
                    <i class="fas fa-external-link-alt mr-1"></i> Buka Detail
                </a>
                <button type="button" class="btn btn-secondary font-weight-bold" onclick="resetPos()">
                    <i class="fas fa-plus mr-1"></i> Transaksi Baru
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    let cart = [];
    let recentCustomers = @json($recentCustomers);
    let promoRequiredPoints = {{ $promo_required_points }};
    let promoService = @json($promo_service);
    let isPromoApplied = false;

    let selectedCustomer = null;
    let isWalkIn = false;
    let searchResults = [];
    let highlightedIndex = -1;
    let searchTimer = null;
    let searchXhr = null;
    let lastDuplicateCustomer = null;

    const searchCustomersUrl = "{{ route('pos.customers.search') }}";
    const quickStoreCustomerUrl = "{{ route('pos.customers.quick-store') }}";
    const csrfToken = "{{ csrf_token() }}";

    function escapeHtml(text) {
        return String(text ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function clearAppliedPromoState() {
        const hadPromo = cart.some(item => item.is_promo);
        cart = cart.filter(item => !item.is_promo);
        isPromoApplied = false;
        $('#promo-applied-badge').hide();
        $('#promo-claim-area').hide();
        if (hadPromo) {
            renderCart();
        }
    }

    function renderCustomerDropdown(list, headerLabel, queryText = '') {
        searchResults = list || [];
        highlightedIndex = -1;

        let html = '';
        if (headerLabel) {
            html += `<div class="customer-dropdown-header">${escapeHtml(headerLabel)}</div>`;
        }

        if (searchResults.length > 0) {
            searchResults.forEach((cust, idx) => {
                const points = Number(cust.points || 0);
                const promoBadge = points >= promoRequiredPoints
                    ? '<span class="badge badge-warning ml-1">Promo</span>'
                    : '';
                html += `
                    <div class="customer-option" data-index="${idx}">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong class="text-dark small">${escapeHtml(cust.name)}</strong>
                            <div>
                                <span class="badge badge-light border text-primary">${points} poin</span>
                                ${promoBadge}
                            </div>
                        </div>
                        <div class="small text-muted">${escapeHtml(cust.phone || '-')}</div>
                    </div>
                `;
            });
        } else {
            html += `<div class="p-3 text-center small text-muted">Pelanggan tidak ditemukan.</div>`;
        }

        if (queryText) {
            html += `
                <div class="customer-option-action text-primary font-weight-bold border-top" data-action="quick-add" data-query="${escapeHtml(queryText)}">
                    <i class="fas fa-user-plus mr-1"></i> Daftarkan "${escapeHtml(queryText)}" sebagai Pelanggan Baru
                </div>
            `;
        } else {
            html += `
                <div class="customer-option-action text-primary font-weight-bold border-top" data-action="quick-add">
                    <i class="fas fa-user-plus mr-1"></i> Tambah Pelanggan Baru
                </div>
            `;
        }

        html += `
            <div class="customer-option-action text-secondary border-top" data-action="walk-in">
                <i class="fas fa-walking mr-1"></i> Pelanggan Umum (Tanpa Data)
            </div>
        `;

        $('#customer-search-results').html(html).show();
    }

    function updateHighlight() {
        const $items = $('#customer-search-results .customer-option');
        $items.removeClass('active');
        if (highlightedIndex >= 0 && highlightedIndex < $items.length) {
            const $target = $items.eq(highlightedIndex);
            $target.addClass('active');
            $target[0].scrollIntoView({ block: 'nearest' });
        }
    }

    function openQuickAddForm(prefill = '') {
        $('#customer-search-results').hide();
        $('#customer-search-section').hide();
        $('#selected-customer-card').hide();
        $('#quick-add-error').hide().text('');
        $('#quick-duplicate-alert').hide().empty();
        lastDuplicateCustomer = null;

        $('#quick-customer-name').val('');
        $('#quick-customer-phone').val('');
        $('#quick-customer-address').val('');

        const trimmed = String(prefill || '').trim();
        if (trimmed !== '') {
            if (/^[\d\s+\-().]{4,}$/.test(trimmed)) {
                $('#quick-customer-phone').val(trimmed);
                $('#quick-add-customer-box').show();
                $('#quick-customer-name').focus();
                return;
            }
            $('#quick-customer-name').val(trimmed);
            $('#quick-add-customer-box').show();
            $('#quick-customer-phone').focus();
            return;
        }

        $('#quick-add-customer-box').show();
        $('#quick-customer-name').focus();
    }

    function closeQuickAddForm() {
        $('#quick-add-customer-box').hide();
        $('#quick-add-error').hide().text('');
        $('#quick-duplicate-alert').hide().empty();
        lastDuplicateCustomer = null;

        if (selectedCustomer || isWalkIn) {
            $('#selected-customer-card').show();
        } else {
            $('#customer-search-section').show();
            $('#customer-search-input').focus();
        }
    }

    function selectRegisteredCustomer(customer) {
        clearAppliedPromoState();
        selectedCustomer = customer;
        isWalkIn = false;

        $('#customer-search-results').hide();
        $('#customer-search-section').hide();
        $('#quick-add-customer-box').hide();
        $('#customer-search-input').val('');
        $('#customer-search-clear-wrap').hide();

        $('#selected-customer-name').text(customer.name);
        $('#selected-customer-badge').removeClass('badge-secondary').addClass('badge-info').text('Member');
        $('#selected-customer-phone').text(customer.phone || '-');
        $('#selected-customer-card').removeClass('border-secondary').addClass('border-info').show();

        const points = Number(customer.points || 0);
        $('#current-points').text(points);
        $('#customer-points-info').show();
        if (points >= promoRequiredPoints && promoService) {
            $('#promo-claim-area').show();
        } else {
            $('#promo-claim-area').hide();
        }

        loadCustomerPoints(customer.id);
    }

    function selectWalkInCustomer() {
        clearAppliedPromoState();
        selectedCustomer = null;
        isWalkIn = true;

        $('#customer-search-results').hide();
        $('#customer-search-section').hide();
        $('#quick-add-customer-box').hide();
        $('#customer-search-input').val('');
        $('#customer-search-clear-wrap').hide();

        $('#selected-customer-name').text('Pelanggan Umum');
        $('#selected-customer-badge').removeClass('badge-info').addClass('badge-secondary').text('Tanpa Data');
        $('#selected-customer-phone').text('Tidak mencatat poin & nota WhatsApp');
        $('#selected-customer-card').removeClass('border-info').addClass('border-secondary').show();
        $('#customer-points-info').hide();
        $('#promo-claim-area').hide();
    }

    function clearCustomerSelection() {
        clearAppliedPromoState();
        selectedCustomer = null;
        isWalkIn = false;

        $('#selected-customer-card').hide();
        $('#quick-add-customer-box').hide();
        $('#customer-points-info').hide();
        $('#promo-claim-area').hide();
        $('#customer-search-section').show();
        $('#customer-search-input').val('').focus();
        $('#customer-search-clear-wrap').hide();
        $('#customer-search-results').hide();
    }

    function saveQuickCustomer() {
        const name = $('#quick-customer-name').val().trim();
        const phone = $('#quick-customer-phone').val().trim();
        const address = $('#quick-customer-address').val().trim();

        $('#quick-add-error').hide().text('');
        $('#quick-duplicate-alert').hide().empty();
        lastDuplicateCustomer = null;

        if (!name || !phone) {
            $('#quick-add-error').text('Nama lengkap dan Nomor HP / WhatsApp wajib diisi.').show();
            return;
        }

        const $btn = $('#btn-save-quick-customer');
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

        $.ajax({
            url: quickStoreCustomerUrl,
            method: 'POST',
            data: {
                _token: csrfToken,
                name: name,
                phone: phone,
                address: address
            },
            success: function(res) {
                $btn.prop('disabled', false).html('<i class="fas fa-check mr-1"></i> Simpan &amp; Pilih');
                if (res.success && res.customer) {
                    recentCustomers.unshift(res.customer);
                    if (recentCustomers.length > 5) {
                        recentCustomers = recentCustomers.slice(0, 5);
                    }
                    selectRegisteredCustomer(res.customer);
                }
            },
            error: function(xhr) {
                $btn.prop('disabled', false).html('<i class="fas fa-check mr-1"></i> Simpan &amp; Pilih');
                const body = xhr.responseJSON || {};

                if (xhr.status === 409 && body.duplicate && body.existing_customer) {
                    const existing = body.existing_customer;
                    lastDuplicateCustomer = existing;
                    $('#quick-duplicate-alert').html(`
                        <div class="mb-2">
                            <i class="fas fa-exclamation-triangle mr-1"></i>
                            Nomor HP sudah terdaftar atas nama <strong>${escapeHtml(existing.name)}</strong> (${Number(existing.points || 0)} poin).
                        </div>
                        <button type="button" class="btn btn-sm btn-warning font-weight-bold btn-xs-pos" id="btn-use-duplicate-customer">
                            <i class="fas fa-check mr-1"></i> Pilih Pelanggan Ini
                        </button>
                    `).show();
                    return;
                }

                let msg = body.message || 'Gagal menyimpan pelanggan baru.';
                if (body.errors) {
                    const firstKey = Object.keys(body.errors)[0];
                    if (firstKey && body.errors[firstKey].length > 0) {
                        msg = body.errors[firstKey][0];
                    }
                }
                $('#quick-add-error').text(msg).show();
            }
        });
    }

    // Event bindings
    $(document).on('click', '.service-card', function() {
        const $card = $(this);
        addToCart(
            Number($card.data('id')),
            String($card.data('name')),
            Number($card.data('price')),
            String($card.data('unit'))
        );
    });

    $('#btn-open-quick-add').on('click', function() {
        openQuickAddForm($('#customer-search-input').val());
    });

    $('#btn-select-walk-in').on('click', function() {
        selectWalkInCustomer();
    });

    $('#btn-cancel-quick-add, #btn-cancel-quick-add-footer').on('click', function() {
        closeQuickAddForm();
    });

    $('#btn-save-quick-customer').on('click', saveQuickCustomer);

    $('#quick-customer-name, #quick-customer-phone, #quick-customer-address').on('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            saveQuickCustomer();
        } else if (e.key === 'Escape') {
            closeQuickAddForm();
        }
    });

    $(document).on('click', '#btn-use-duplicate-customer', function() {
        if (lastDuplicateCustomer) {
            selectRegisteredCustomer(lastDuplicateCustomer);
        }
    });

    $('#btn-change-customer').on('click', clearCustomerSelection);

    $('#btn-clear-search').on('click', function() {
        $('#customer-search-input').val('').focus();
        $('#customer-search-clear-wrap').hide();
        renderCustomerDropdown(recentCustomers, 'Pelanggan Terbaru', '');
    });

    $('#customer-search-input').on('focus', function() {
        const q = $(this).val().trim();
        if (q === '') {
            renderCustomerDropdown(recentCustomers, 'Pelanggan Terbaru', '');
        }
    });

    $('#customer-search-input').on('input', function() {
        const q = $(this).val().trim();
        $('#customer-search-clear-wrap').toggle(q.length > 0);

        clearTimeout(searchTimer);
        if (searchXhr) {
            searchXhr.abort();
        }

        if (q === '') {
            renderCustomerDropdown(recentCustomers, 'Pelanggan Terbaru', '');
            return;
        }

        searchTimer = setTimeout(function() {
            searchXhr = $.get(searchCustomersUrl, { q: q }, function(res) {
                if (res.success) {
                    renderCustomerDropdown(res.customers || [], 'Hasil Pencarian', q);
                }
            });
        }, 200);
    });

    $('#customer-search-input').on('keydown', function(e) {
        const $dropdown = $('#customer-search-results');
        if (!$dropdown.is(':visible')) {
            return;
        }

        if (e.key === 'ArrowDown') {
            e.preventDefault();
            if (searchResults.length > 0) {
                highlightedIndex = (highlightedIndex + 1) % searchResults.length;
                updateHighlight();
            }
        } else if (e.key === 'ArrowUp') {
            e.preventDefault();
            if (searchResults.length > 0) {
                highlightedIndex = (highlightedIndex - 1 + searchResults.length) % searchResults.length;
                updateHighlight();
            }
        } else if (e.key === 'Enter') {
            e.preventDefault();
            if (highlightedIndex >= 0 && searchResults[highlightedIndex]) {
                selectRegisteredCustomer(searchResults[highlightedIndex]);
            } else if (searchResults.length === 1) {
                selectRegisteredCustomer(searchResults[0]);
            }
        } else if (e.key === 'Escape') {
            $dropdown.hide();
        }
    });

    $(document).on('mousedown', '#customer-search-results .customer-option', function(e) {
        e.preventDefault();
        const idx = Number($(this).data('index'));
        if (searchResults[idx]) {
            selectRegisteredCustomer(searchResults[idx]);
        }
    });

    $(document).on('mousedown', '#customer-search-results .customer-option-action', function(e) {
        e.preventDefault();
        const action = $(this).data('action');
        if (action === 'quick-add') {
            openQuickAddForm($(this).data('query') || '');
        } else if (action === 'walk-in') {
            selectWalkInCustomer();
        }
    });

    $(document).on('click', function(e) {
        if (!$(e.target).closest('#customer-search-section').length) {
            $('#customer-search-results').hide();
        }
    });

    function loadCustomerPoints(customerId) {
        if (!customerId) {
            $('#customer-points-info').hide();
            return;
        }

        $.get(`/pos/customer-data/${customerId}`, function(res) {
            if (res.success && selectedCustomer && Number(selectedCustomer.id) === Number(customerId)) {
                if (res.is_walk_in) {
                    $('#customer-points-info').hide();
                    $('#promo-claim-area').hide();
                    return;
                }

                selectedCustomer.points = Number(res.points || 0);
                $('#current-points').text(selectedCustomer.points);
                $('#customer-points-info').show();

                if (selectedCustomer.points >= promoRequiredPoints && promoService && !isPromoApplied) {
                    $('#promo-claim-area').show();
                } else {
                    $('#promo-claim-area').hide();
                }
            }
        });
    }

    function claimPromo() {
        if (!promoService) return alert('Layanan hadiah belum dikonfigurasi Admin!');
        
        // Hapus promo jika sudah ada
        cart = cart.filter(item => item.is_promo !== true);
        
        // Tambahkan layanan gratis ke cart
        cart.push({
            service_id: promoService.id,
            name: `(PROMO) ${promoService.name}`,
            price: 0,
            unit: promoService.unit,
            qty: 1,
            is_promo: true
        });
        
        isPromoApplied = true;
        $('#promo-applied-badge').show();
        $('#promo-claim-area').hide();
        renderCart();
    }

    function addToCart(id, name, price, unit) {
        let exists = cart.find(item => item.service_id === id && !item.is_promo);
        if (exists) {
            exists.qty++;
        } else {
            cart.push({
                service_id: id,
                name: name,
                price: price,
                unit: unit,
                qty: 1,
                is_promo: false
            });
        }
        renderCart();
    }

    function removeItem(id, isPromo = false) {
        if (isPromo) {
            cart = cart.filter(item => !item.is_promo);
            isPromoApplied = false;
            $('#promo-applied-badge').hide();
            if (selectedCustomer) {
                loadCustomerPoints(selectedCustomer.id);
            }
        } else {
            cart = cart.filter(item => !(item.service_id === id && !item.is_promo));
        }
        renderCart();
    }

    function updateQty(id, qty, isPromo = false) {
        if (isPromo) return;
        let item = cart.find(item => item.service_id === id && !item.is_promo);
        if (item) {
            item.qty = parseFloat(qty);
        }
        renderCart();
    }

    function renderCart() {
        let cartHtml = '';
        let total = 0;

        if (cart.length === 0) {
            cartHtml = '<p class="text-center text-muted py-3">Keranjang kosong</p>';
        } else {
            cart.forEach(item => {
                let subtotal = item.price * item.qty;
                total += subtotal;
                let safeName = escapeHtml(item.name);
                let safeUnit = escapeHtml(item.unit);
                cartHtml += `
                    <div class="mb-3 p-2 border rounded ${item.is_promo ? 'bg-light border-warning' : ''}">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>${safeName}</strong>
                            <button class="btn btn-sm text-danger" onclick="removeItem(${item.service_id}, ${item.is_promo})">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                        <div class="d-flex justify-content-between mt-1 align-items-center">
                            <div class="input-group input-group-sm" style="width: 120px;">
                                <input type="number" step="0.1" min="0.1" class="form-control" value="${item.qty}" ${item.is_promo ? 'readonly' : ''} onchange="updateQty(${item.service_id}, this.value, ${item.is_promo})">
                                <div class="input-group-append"><span class="input-group-text">${safeUnit}</span></div>
                            </div>
                            <span class="text-dark font-weight-bold">Rp ${subtotal.toLocaleString('id-ID')}</span>
                        </div>
                    </div>
                `;
            });
        }

        $('#cart-items').html(cartHtml);
        $('#total-price-text').text('Rp ' + total.toLocaleString('id-ID'));
        calculateChange();
    }

    function calculateChange() {
        let total = cart.reduce((acc, item) => acc + (item.price * item.qty), 0);
        let paid = parseFloat($('#paid_amount').val()) || 0;
        let change = paid - total;
        $('#change-text').text('Rp ' + (change > 0 ? change.toLocaleString('id-ID') : 0));
    }

    function processCheckout() {
        let paid_amount = $('#paid_amount').val();

        if (!selectedCustomer && !isWalkIn) return alert('Pilih pelanggan, tambah pelanggan baru, atau pilih Pelanggan Umum terlebih dahulu!');
        if (cart.length === 0) return alert('Keranjang masih kosong!');
        if (!paid_amount && paid_amount !== '0') return alert('Masukkan jumlah bayar (masukkan 0 jika belum bayar sama sekali)!');

        let btn = $('#btn-checkout');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');

        $.ajax({
            url: "{{ route('pos.checkout') }}",
            method: "POST",
            data: {
                _token: csrfToken,
                customer_id: selectedCustomer ? selectedCustomer.id : null,
                is_walk_in: isWalkIn,
                paid_amount: paid_amount,
                items: cart,
                use_promo: isPromoApplied
            },
            success: function(res) {
                btn.prop('disabled', false).html('<i class="fas fa-check-circle mr-1"></i> PROSES TRANSAKSI (BAYAR)');
                if (res.success) {
                    $('#success-invoice-no').text(res.invoice_no);
                    $('#btn-print-receipt').attr('href', res.print_url);
                    $('#btn-print-label').attr('href', res.label_url);
                    if (res.whatsapp_url) {
                        $('#wrap-send-wa').show();
                        $('#btn-send-wa').attr('href', res.whatsapp_url);
                    } else {
                        $('#wrap-send-wa').hide();
                        $('#btn-send-wa').attr('href', '#');
                    }
                    $('#btn-detail-trx').attr('href', res.redirect_url);
                    $('#checkoutSuccessModal').modal('show');
                }
            },
            error: function(err) {
                btn.prop('disabled', false).html('<i class="fas fa-check-circle mr-1"></i> PROSES TRANSAKSI (BAYAR)');
                alert(err.responseJSON ? err.responseJSON.message : 'Gagal memproses transaksi!');
            }
        });
    }

    function resetPos() {
        $('#checkoutSuccessModal').modal('hide');
        cart = [];
        $('#paid_amount').val('');
        clearCustomerSelection();
        renderCart();
    }
</script>
@endpush
