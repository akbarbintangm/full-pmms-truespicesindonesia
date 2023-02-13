<div class="card card-preview loop-print-not-ultraviolet" data-id="{{ $id_loop }}" data-label="">
    <div class="card-inner">
        <div class="text-primary font-weight-bold row mb-3 bg-white">
            <div class="col-lg-9">
                <h3>
                    <em class="icon ni ni-scan mr-2"></em>
                    <span class="data-label-finish d-inline-block">{{ $set_code_finish }}.</span><span class="code-label d-inline-block">KDBR</span><span class="last-code-label d-inline-block">{{ $new_label }}</span>
                </h3>
            </div>
            <div class="col-lg-3 text-right">
                <h3>
                    <em class="icon ni ni-scan mr-2"></em><b class="total-weights-not-ultraviolet">{{ $total_weights }}</b> Kg
                </h3>
            </div>
        </div>
        <div class="row mb-2">
            <div class="col">
                Produk Bahan Baku UV : <b>{{ $product }}</b>
            </div>
        </div>
        <div class="row">
            <div class="col-lg">
                <div class="form-group">
                    <label class="form-label">Kode Produk</label>
                    <div class="input-group">
                        <input class="code-product-not-ultraviolet form-control" id="code-product-not-ultraviolet-{{ $id_loop }}" name="code-product-not-ultraviolet" style="text-transform: uppercase" type="text">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>