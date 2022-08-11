<a data-idx="{{ $no_bagian }}" id="print-button-{{ $no_bagian }}"
    class="text-light printed btn btn-primary text-left">
    <em class="icon ni ni-check"></em>
</a>
@if ($status == 'Sudah ditransfer')
    <a class="btn btn-danger text-white text-left disabled btn-disabled" disabled="disabled"><em class="icon ni ni-undo"></em></a>
@else
    <a class="delete-row btn btn-danger text-white text-left"><em class="icon ni ni-undo"></em></a>
@endif
