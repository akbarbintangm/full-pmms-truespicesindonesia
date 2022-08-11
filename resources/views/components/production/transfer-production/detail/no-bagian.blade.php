<b id="number-{{ $no_bagian }}">{{ $no_bagian }}</b>
<input type="number" id="loop-delete" class="loop-delete" name="loop-delete"
    value="{{ $no_bagian }}" hidden>
<input type="number" id="id-{{ $no_bagian }}"
    class="no-bagian-{{ $no_bagian }}"
    name="transfer[{{ $no_bagian }}][no_bagian]" value="{{ $no_bagian }}"
    hidden>
<input type="number" id="no-bagian-{{ $no_bagian }}"
    class="no-bagian-{{ $no_bagian }}"
    name="transfer[{{ $no_bagian }}][no_bagian]" value="{{ $no_bagian }}"
    hidden>
<input type="number" id="id-label-{{ $id_label }}"
    class="id-label-{{ $id_label }}"
    name="transfer[{{ $id_label }}][id_label]" value="{{ $id_label }}"
    hidden>
