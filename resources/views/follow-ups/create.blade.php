@extends('layouts.app')
@section('content')<h1 class="h3">Tindak Lanjut {{ $recommendation->number }}</h1><p class="text-secondary">{{ $recommendation->finding->title }} — {{ $recommendation->recommendation }}</p><form method="post" enctype="multipart/form-data" action="{{ route('follow-ups.store',$recommendation) }}" class="card p-4">@csrf
<label class="form-label">Tanggapan Auditee</label><textarea class="form-control mb-3" name="response" required>{{ old('response') }}</textarea>
<label class="form-label">Langkah perbaikan yang telah dilakukan</label><textarea class="form-control mb-3" name="steps_taken">{{ old('steps_taken') }}</textarea>
<label class="form-label">Rencana aksi</label><textarea class="form-control mb-3" name="action" required>{{ old('action') }}</textarea>
<div class="row"><div class="col-md-4 mb-3"><label class="form-label">Penanggung jawab</label><input class="form-control" name="pic" required></div><div class="col-md-4 mb-3"><label class="form-label">Target penyelesaian</label><input class="form-control" type="date" name="target_date" required></div><div class="col-md-4 mb-3"><label class="form-label">Tanggal realisasi</label><input class="form-control" type="date" name="realized_date"></div></div>
<label class="form-label">Progres (%)</label><input class="form-control mb-3" type="number" min="0" max="100" name="progress" value="{{ old('progress',0) }}" required>
<label class="form-label">Keterangan</label><textarea class="form-control mb-3" name="description"></textarea>
<label class="form-label">Bukti tindak lanjut (maks. 10 MB per file)</label><input class="form-control mb-3" type="file" name="evidence[]" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.txt">
@foreach($errors->all() as $error)<div class="text-danger">{{ $error }}</div>@endforeach<button class="btn btn-primary">Kirim untuk Verifikasi</button></form>@endsection
