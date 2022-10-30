<li>
    <div class="drodown">
        <a href="#" class="dropdown-toggle btn btn-white btn-dim btn-outline-light" data-toggle="dropdown"><em class="icon ni ni-menu-alt-r"></em></a>
        <div class="dropdown-menu dropdown-menu-right">
            <ul class="link-list-opt no-bdr">
                @if ($status_ultraviolet == 97 && $berat_netto_ultraviolet != 0)
                    <li>
                        <a class="justify disabled text-secondary">
                            <span><em class="icon ni ni-pen-alt-fill mr-2 text-secondary"></em>Simpan</span>
                        </a>
                    </li>
                    <li>
                        <a class="justify disabled text-secondary">
                            <span><em class="icon ni ni-plus mr-2 text-secondary"></em>Selesaikan</span>
                        </a>
                    </li>
                    <div class="dropdown-divider"></div>
                    @if ($check_product == 0)
                        <li>
                            <a class="transfer-reset-selected-row justify" style="cursor: pointer;" data-id="{{ $id }}">
                                <span><em class="icon ni ni-trash-fill mr-2"></em>Hapus</span>
                            </a>
                        </li>
                        <div class="dropdown-divider"></div>
                        <li>
                            <a class="transfer-delete-selected-row justify" style="cursor: pointer;" data-id="{{ $id }}">
                                <span><em class="icon ni ni-stop-fill mr-2"></em>Hapus 2 Produk Penggabungan</span>
                            </a>
                        </li>
                    @else
                        <li>
                            <a class="justify disabled text-secondary">
                                <span><em class="icon ni ni-trash-fill mr-2 text-secondary"></em>Hapus</span>
                            </a>
                        </li>
                        <div class="dropdown-divider"></div>
                        <li>
                            <a class="transfer-delete-selected-row justify" style="cursor: pointer;" data-id="{{ $id }}">
                                <span><em class="icon ni ni-stop-fill mr-2"></em>Hapus 2 Produk Penggabungan</span>
                            </a>
                        </li>
                    @endif
                @elseif ($status_ultraviolet == 98 && $berat_netto_ultraviolet == 0)
                    <li>
                        <a class="transfer-printed justify" style="cursor:pointer;" data-id="{{ $id }}">
                            <span><em class="icon ni ni-pen-alt-fill mr-2"></em>Simpan</span>
                        </a>
                    </li>
                    <li>
                        <a class="justify disabled text-secondary">
                            <span><em class="icon ni ni-plus mr-2 text-secondary"></em>Selesaikan</span>
                        </a>
                    </li>
                    <div class="dropdown-divider"></div>
                    <li>
                        <a class="transfer-reset-selected-row justify" style="cursor: pointer;" data-id="{{ $id }}">
                            <span><em class="icon ni ni-trash-fill mr-2"></em>Hapus</span>
                        </a>
                    </li>
                    <div class="dropdown-divider"></div>
                    <li>
                        <a class="justify disabled text-secondary" style="cursor: pointer;">
                            <span><em class="icon ni ni-stop-fill mr-2 text-secondary"></em>Hapus 2 Produk Penggabungan</span>
                        </a>
                    </li>
                @elseif ($status_ultraviolet == 98 && $berat_netto_ultraviolet != 0)
                    <li>
                        <a class="justify disabled text-secondary">
                            <span><em class="icon ni ni-pen-alt-fill mr-2 text-secondary"></em>Simpan</span>
                        </a>
                    </li>
                    <li>
                        <a class="transfer-printed-done justify" style="cursor: pointer;" data-id="{{ $id }}">
                            <span><em class="icon ni ni-plus mr-2"></em>Selesaikan</span>
                        </a>
                    </li>
                    <div class="dropdown-divider"></div>
                    <li>
                        <a class="transfer-reset-selected-row justify" style="cursor: pointer;" data-id="{{ $id }}">
                            <span><em class="icon ni ni-trash-fill mr-2"></em>Hapus</span>
                        </a>
                    </li>
                    <div class="dropdown-divider"></div>
                    <li>
                        <a class="justify disabled text-secondary" style="cursor: pointer;">
                            <span><em class="icon ni ni-stop-fill mr-2 text-secondary"></em>Hapus 2 Produk Penggabungan</span>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
    </div>
</li>
