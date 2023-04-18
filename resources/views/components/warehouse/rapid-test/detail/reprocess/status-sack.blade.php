@if (Auth::user()->role == 'KW' || Auth::user()->role == 'AWH' || Auth::user()->role == 'KP')
	<div class="row">
		<div class="col-lg-12">
			<div class="form-group">
				<div class="form-control-wrap">
					@if ($status_sack == '' || $status_sack == 10 || $status_sack == 0)
						<select class="select-status select-status-sack form-control form-control-lg disabled" data-search="on" data-ui="xl" disabled>
							<option disabled selected>- Pilih Status -</option>
                            <option value="97">Menjadi Jamur</option>
							<option value="99">Lolos (Sisa Hasil)</option>
							<option value="1">Lolos</option>
							<option value="0">Tidak Lolos</option>
						</select>
					@else
						<select class="select-status select-status-sack form-control form-control-lg disabled" data-search="on" data-ui="xl" disabled>
							<option disabled selected>
								@if ($status_sack == 0)
									Tidak Lolos
								@elseif($status_sack == 1)
									Lolos
								@elseif($status_sack == 99 || $status_sack == 98)
									Lolos (Sisa Hasil)
                                @elseif($status_sack == 97 || $status_sack == 96)
                                    Menjadi Jamur
								@endif
							</option>
						</select>
					@endif
				</div>
			</div>
		</div>
	</div>
@else
	<div class="row">
		<div class="col-lg-12">
			<div class="form-group">
				<div class="form-control-wrap">
					@if ($status_sack == '' || $status_sack == 10 || $status_sack == 0)
						<select class="select-status select-status-sack form-control form-control-lg" data-search="on" data-ui="xl">
							<option disabled selected>- Pilih Status -</option>
                            <option value="97">Menjadi Jamur</option>
							<option value="99">Lolos (Sisa Hasil)</option>
							<option value="1">Lolos</option>
							<option value="0">Tidak Lolos</option>
						</select>
					@else
						<select class="select-status select-status-sack form-control form-control-lg" data-search="on" data-ui="xl" disabled>
							<option disabled selected>
								@if ($status_sack == 0)
									Tidak Lolos
								@elseif($status_sack == 1)
									Lolos
								@elseif($status_sack == 99 || $status_sack == 98)
									Lolos (Sisa Hasil)
                                @elseif($status_sack == 97 || $status_sack == 96)
                                    Menjadi Jamur
								@endif
							</option>
						</select>
					@endif
				</div>
			</div>
		</div>
	</div>
@endif

<script>
	$('.select-status-sack').select2({
		placeholder: 'Pilih Status'
	});
</script>
