@if (Auth::user()->role == 'KW' || Auth::user()->role == 'AWH' || Auth::user()->role == 'KP')
	<div class="row">
		<div class="col-lg">
			<div class="form-group">
				<div class="form-control-wrap">
					@if ($status_sack == '' || $status_sack == 10)
						<select class="select-status select-status-sack form-control form-control-lg disabled" data-search="on" data-ui="xl" disabled>
							<option disabled selected>- Pilih Status -</option>
							<option value="1">Lolos</option>
							<option value="0">Tidak Lolos</option>
						</select>
					@else
						<select class="select-status select-status-sack form-control form-control-lg disabled" data-search="on" data-ui="xl" disabled>
							<option disabled selected>
								@if ($status_sack == 0 || $status_sack == 99)
									Tidak Lolos
								@elseif($status_sack == 1)
									Lolos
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
		<div class="col-lg">
			<div class="form-group">
				<div class="form-control-wrap">
					@if ($status_sack == '' || $status_sack == 10)
						<select class="select-status select-status-sack form-control form-control-lg" data-search="on" data-ui="xl">
							<option disabled selected>- Pilih Status -</option>
							<option value="1">Lolos</option>
							<option value="0">Tidak Lolos</option>
						</select>
					@else
						<select class="select-status select-status-sack form-control form-control-lg" data-search="on" data-ui="xl" disabled>
							<option disabled selected>
								@if ($status_sack == 0 || $status_sack == 99)
									Tidak Lolos
								@elseif($status_sack == 1)
									Lolos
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
