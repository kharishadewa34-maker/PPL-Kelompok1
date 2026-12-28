<x-adminlte-card title="Tindak Lanjut">
    @forelse ($followups as $followup)
        <div class="border-bottom pb-2 mb-2">
            <small class="text-body-secondary">{{ \Illuminate\Support\Carbon::parse($followup->created_at)->format('d/m/Y H:i') }}</small>
            <div class="text-break">{!! nl2br(e($followup->note)) !!}</div>
        </div>
    @empty
        <p class="text-body-secondary">Belum ada tindak lanjut.</p>
    @endforelse
    {{ $followups->links('pagination::simple-bootstrap-5') }}

    @if (request()->routeIs('admin.complaints.show'))
        <form method="POST" action="{{ route('admin.complaints.followup.store', $complaint) }}">
            @csrf
            <label class="form-label" for="note">Catatan tindak lanjut</label>
            <textarea class="form-control mb-2" name="note" id="note" maxlength="2000" required>{{ old('note') }}</textarea>
            @error('note') <div class="text-danger">{{ $message }}</div> @enderror
            <button type="submit" class="btn btn-primary">Simpan catatan</button>
        </form>
    @endif
</x-adminlte-card>
