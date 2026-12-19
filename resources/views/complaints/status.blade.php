@switch($complaint->status)
    @case('diajukan')
        <span class="badge text-bg-secondary">Diajukan</span>
        @break
    @case('diproses')
        <span class="badge text-bg-warning">Diproses</span>
        @break
    @case('selesai')
        <span class="badge text-bg-success">Selesai</span>
        @break
    @default
        <span class="badge text-bg-secondary">{{ $complaint->status }}</span>
@endswitch
