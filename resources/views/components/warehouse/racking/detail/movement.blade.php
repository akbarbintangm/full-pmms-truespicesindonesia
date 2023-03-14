@if (Auth::user()->role == 'KQC' || Auth::user()->role == 'QC')
	<div class="form-control-wrap">
		<select class="form-control pallet-select disabled" data-search="on" disabled></select>
	</div>
@else
	<div class="form-control-wrap">
		<select class="form-control pallet-select" data-search="on"></select>
	</div>
@endif

<script>
	$('.pallet-select').select2({
		placeholder: 'Pilih Pallet Baru',
		ajax: {
			url: '{{ route('new-pallet-racking', ['id' => $id]) }}',
			method: 'GET',
			dataType: 'json',
			data: function(params) {
				return {
					q: $.trim(params.term)
				};
			},
			processResults: function(data) {
				return {
					results: data
				};
			},
			cache: true
		}
	});
</script>
