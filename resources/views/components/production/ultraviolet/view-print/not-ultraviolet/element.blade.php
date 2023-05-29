@if ($total_weights >= 10.04)
    <div class="card card-preview loop-print-not-ultraviolet" data-id="{{ $id_loop }}" data-label="">
        <div class="card-inner">
            <div class="text-primary font-weight-bold row mb-3 bg-white">
                <div class="col-lg-9">
                    <h3>
                        <em class="icon ni ni-scan mr-2"></em>
                        <span class="data-label-finish d-inline-block">{{ $set_code_finish }}.</span><span
                            class="code-label d-inline-block">KDBR</span><span
                            class="last-code-label d-inline-block">{{ $new_label }}</span>
                    </h3>
                </div>
                <div class="col-lg-3 text-right">
                    <h3>
                        <em class="icon ni ni-scan mr-2"></em><b
                            class="total-weights-not-ultraviolet">{{ $total_weights }}</b> Kg
                    </h3>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col">
                    Produk Bahan Baku UV : <b>{{ $product }}</b>
                </div>
                <div class="col text-right">
                    <small class="text-danger att-alert-not-uv">
                        <em class="ni ni-alert mr-1"></em>Berat Karung Kurang dari Ketentuan Karung!
                    </small>
                </div>
            </div>
            <div class="row">
                <div class="col-lg">
                    <div class="form-group">
                        <label class="form-label">Kode Produk</label>
                        <div class="input-group">
                            <input class="code-product-not-ultraviolet form-control"
                                id="code-product-not-ultraviolet- {{ $id_loop }}"
                                name="code-product-not-ultraviolet" style="text-transform: uppercase" type="text">
                        </div>
                    </div>
                </div>
                <div class="col-lg">
                    <div class="form-group">
                        <label class="form-label">Ketentuan Karung (Kg)</label>
                        <div class="form-control-wrap">
                            <select class="form-select form-control sack-select-not-ultraviolet" data-search="on"
                                id="sack-select-not-ultraviolet- {{ $id_loop }}">
                                <option disabled selected value="- Pilih Berat Karung - ">- Pilih Berat Karung -
                                </option>
                                <optgroup label="Tanpa Karung"></optgroup>
                                <option value="0.00">0 Kg</option>
                                <optgroup label="Bunga Pala / Mace"></optgroup>
                                <option value="10.00">10 Kg</option>
                                <option value="10.04">10,04 Kg</option>
                                <optgroup label="Nutmeg Fruit"></optgroup>
                                <option value="10.05">10,05 Kg</option>
                                <optgroup label="Shell"></optgroup>
                                <option value="15.00">15 Kg</option>
                                <optgroup label="Pala"></optgroup>
                                <option value="25.10">25,1 Kg</option>
                                <option value="50.20">50,2 Kg</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="col-lg">
                    <div class="form-group">
                        <label class="form-label">Hasil Pembagian</label>
                        <div class="input-group">
                            <input class="total-sack-not-ultraviolet form-control"
                                id="total-sack-not-ultraviolet- {{ $id_loop }}" name="total_sack" placeholder="0"
                                readonly type="number">
                            <div class="input-group-append">
                                <span class="input-group-text">Karung
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <br>
            <div class="form-group">
                <label class="form-label">Sisa Hasil Pembagian <span><em class="icon ni ni-info" data-toggle="tooltip"
                            title="Sisa Hasil akan"></em></span></label>
                <div class="card card-preview text-light bg-transparent">
                    <div class="card-inner text-light text-center">
                        <h3 class="text-light">
                            <span class="h4 text-secondary labelDisabled"><b
                                    class="residual-quotient-not-ultraviolet">0</b> Kg</span>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    <div class="card card-preview loop-print-not-ultraviolet" data-id="{{ $id_loop }}" data-label="">
        <div class="card-inner">
            <div class="text-primary font-weight-bold row mb-3 bg-white">
                <div class="col-lg-9">
                    <h3>
                        <em class="icon ni ni-scan mr-2"></em>
                        <span class="data-label-finish d-inline-block">{{ $set_code_finish }}.</span><span
                            class="code-label d-inline-block">KDBR</span><span
                            class="last-code-label d-inline-block">{{ $new_label }}</span>
                    </h3>
                </div>
                <div class="col-lg-3 text-right">
                    <h3>
                        <em class="icon ni ni-scan mr-2"></em><b
                            class="total-weights-not-ultraviolet">{{ $total_weights }}</b> Kg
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
                            <input class="code-product-not-ultraviolet form-control"
                                id="code-product-not-ultraviolet-{{ $id_loop }}"
                                name="code-product-not-ultraviolet" style="text-transform: uppercase" type="text">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endif
