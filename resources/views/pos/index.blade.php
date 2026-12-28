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
        max-height: 80vh;
        overflow-y: auto;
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
                <div class="form-group">
                    <label>Pilih Pelanggan</label>
                    <select id="customer_id" class="form-control" onchange="loadCustomerPoints(this.value)">
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone }})</option>
                        @endforeach
                    </select>
                    <div id="customer-points-info" class="mt-2 small font-weight-bold text-primary" style="display: none;">
                        Saldo Poin: <span id="current-points">0</span>
                        <div id="promo-claim-area" class="mt-2" style="display: none;">
                            <div class="alert alert-warning p-2 small border-left-warning shadow-sm">
                                <i class="fas fa-gift mr-1"></i> Promo Tersedia! 
                                <button class="btn btn-sm btn-warning ml-2 font-weight-bold" onclick="claimPromo()">TUKAR PROMO</button>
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
                        <div class="col-6 pl-1">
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
    let customers = @json($customers);
    let promoRequiredPoints = {{ $promo_required_points }};
    let promoService = @json($promo_service);
    let isPromoApplied = false;

    function escapeHtml(text) {
        return String(text ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    $(document).on('click', '.service-card', function() {
        const $card = $(this);
        addToCart(
            Number($card.data('id')),
            String($card.data('name')),
            Number($card.data('price')),
            String($card.data('unit'))
        );
    });

    function loadCustomerPoints(customerId) {
        if (!customerId) {
            $('#customer-points-info').hide();
            return;
        }

        $.get(`/pos/customer-data/${customerId}`, function(res) {
            if (res.success) {
                $('#current-points').text(res.points);
                $('#customer-points-info').show();
                
                if (res.points >= promoRequiredPoints) {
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
            loadCustomerPoints($('#customer_id').val());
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
        let customer_id = $('#customer_id').val();
        let paid_amount = $('#paid_amount').val();
        let total = cart.reduce((acc, item) => acc + (item.price * item.qty), 0);

        if (!customer_id) return alert('Pilih pelanggan terlebih dahulu!');
        if (cart.length === 0) return alert('Keranjang masih kosong!');
        if (!paid_amount && paid_amount !== '0') return alert('Masukkan jumlah bayar (masukkan 0 jika belum bayar sama sekali)!');

        let btn = $('#btn-checkout');
        btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memproses...');

        $.ajax({
            url: "{{ route('pos.checkout') }}",
            method: "POST",
            data: {
                _token: "{{ csrf_token() }}",
                customer_id: customer_id,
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
                    $('#btn-send-wa').attr('href', res.whatsapp_url);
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
        isPromoApplied = false;
        $('#promo-applied-badge').hide();
        $('#promo-claim-area').hide();
        $('#customer_id').val('');
        $('#paid_amount').val('');
        $('#customer-points-info').hide();
        renderCart();
    }
</script>
@endpush
