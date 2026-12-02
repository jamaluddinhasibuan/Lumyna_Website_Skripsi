@if ($riwayat->isEmpty())
    <div class="empty" style="padding:20px">Belum ada riwayat.</div>
@else
<div class="timeline">
    @foreach ($riwayat as $r)
        @php $baru = $r->getProperty('status_baru'); @endphp
        <div class="tl-item">
            <span class="tl-dot {{ $baru }}"></span>
            <div style="display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap">
                <div class="tl-title">{{ $r->description }}</div>
                @if ($baru) <x-status :status="$baru" /> @endif
            </div>
            <div class="tl-meta">
                <x-icon name="clock" size="sm" style="width:12px;height:12px;vertical-align:-2px" />
                {{ $r->created_at->translatedFormat('d M Y, H:i') }} WIB
                @if (! empty($showCauser))
                    · oleh {{ $r->causer->name ?? $r->getProperty('oleh') ?? 'Penerima' }}
                @elseif ($r->getProperty('oleh'))
                    · oleh {{ $r->getProperty('oleh') }}
                @endif
            </div>
            @if ($r->getProperty('catatan'))
                <div class="tl-note">“{{ $r->getProperty('catatan') }}”</div>
            @endif
        </div>
    @endforeach
</div>
@endif
