@extends('adminlte::page', ['title' => ($admin ? 'Verifikasi Pembayaran' : 'Pembayaran Saya').' - SIM Kos'])

@section('content_header')
    <h1 class="h3">{{ $admin ? 'Verifikasi Pembayaran' : 'Pembayaran Saya' }}</h1>
@endsection

@section('content')
    @if (session('success'))
        <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
    @endif
    <x-adminlte-card title="Daftar Pembayaran" body-class="p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        @if ($admin) <th scope="col" class="px-3">Penghuni</th> @endif
                        <th scope="col" class="px-3">Periode</th>
                        <th scope="col" class="px-3 text-end">Jumlah</th>
                        <th scope="col" class="px-3">Informasi</th>
                        <th scope="col" class="px-3">Status</th>
                        @if ($admin) <th scope="col" class="px-3">Aksi</th> @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            @if ($admin) <td class="px-3">{{ $payment->bill->lease->tenant->name }}</td> @endif
                            <td class="px-3">{{ $payment->bill->period->locale('id')->translatedFormat('F Y') }}</td>
                            <td class="px-3 text-end text-nowrap">Rp {{ number_format($payment->bill->amount, 0, ',', '.') }}</td>
                            <td class="px-3 text-break">
                                {{ $payment->information }}
                                @if ($payment->review_note)
                                    <p class="small text-body-secondary mb-0 mt-1">{{ $payment->review_note }}</p>
                                @endif
                            </td>
                            <td class="px-3">
                                @if ($payment->confirmed_at)
                                    <span class="badge text-bg-success">Terverifikasi</span>
                                    <div class="small">{{ $payment->confirmed_at->format('d/m/Y H:i') }}</div>
                                @else
                                    <span class="badge text-bg-warning">Menunggu Verifikasi</span>
                                @endif
                                <div class="small">{{ $payment->bill->status === 'lunas' ? 'Tagihan lunas' : 'Tagihan belum lunas' }}</div>
                            </td>
                            @if ($admin)
                                <td class="px-3">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.payments.show', $payment) }}">Riwayat status</a>
                                    @if ($payment->proof_path)
                                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.payments.proof', $payment) }}">Unduh bukti</a>
                                    @endif
                                    @unless ($payment->confirmed_at)
                                        <form class="mt-2" method="POST" action="{{ route('admin.payments.verify', $payment) }}">
                                            @csrf
                                            @method('PATCH')
                                            <label class="visually-hidden" for="decision-{{ $payment->id }}">Hasil pemeriksaan</label>
                                            <select class="form-select form-select-sm mb-2" id="decision-{{ $payment->id }}" name="decision" required>
                                                <option value="">Pilih hasil pemeriksaan</option>
                                                <option value="pending">Bukti belum memadai</option>
                                                <option value="confirmed">Terverifikasi, tagihan belum lunas</option>
                                                <option value="paid">Terverifikasi, tagihan lunas</option>
                                            </select>
                                            <label class="visually-hidden" for="note-{{ $payment->id }}">Catatan pemeriksaan</label>
                                            <textarea class="form-control form-control-sm mb-2" id="note-{{ $payment->id }}" name="review_note" rows="2" maxlength="2000" placeholder="Catatan pemeriksaan"></textarea>
                                            <button class="btn btn-sm btn-primary" type="submit">Simpan hasil</button>
                                        </form>
                                    @endunless
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="{{ $admin ? 6 : 4 }}" class="py-4 text-center text-body-secondary">Belum ada pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($payments->hasPages())
            <div class="p-3">{{ $payments->links('pagination::simple-bootstrap-5') }}</div>
        @endif
    </x-adminlte-card>
@endsection
