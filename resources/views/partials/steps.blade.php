@php
    $urut = ['disiapkan' => 1, 'dikirim' => 2, 'diterima' => 3, 'bermasalah' => 3];
    $pos = $urut[$d->status];
    $akhirBad = $d->status === 'bermasalah';
@endphp
<div class="steps">
    <div class="step done"><div class="dot"><x-icon name="box" size="sm" /></div>Disiapkan</div>
    <div class="step {{ $pos >= 2 ? 'done' : 'current' }}"><div class="dot"><x-icon name="truck" size="sm" /></div>Dikirim</div>
    <div class="step {{ $akhirBad ? 'bad' : ($pos >= 3 ? 'done' : ($pos == 2 ? 'current' : '')) }}">
        <div class="dot"><x-icon :name="$akhirBad ? 'alert' : 'check'" size="sm" /></div>{{ $akhirBad ? 'Bermasalah' : 'Diterima' }}
    </div>
</div>
