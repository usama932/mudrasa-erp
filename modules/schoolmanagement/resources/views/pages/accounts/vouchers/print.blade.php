@extends('schoolmanagement::layouts.print')

@php
    $titles = ['receipt' => bi('Receipt Voucher'), 'payment' => bi('Payment Voucher'), 'journal' => bi('Journal Voucher')];
    $money = fn ($v) => (float) $v > 0 ? number_format((float) $v, 2) : '';
    $isJournal = $voucher->type === 'journal';
    // For receipts/payments the cash line is shown in the header, the rest as the body.
    $cashLine = $isJournal ? null : $voucher->lines->first(fn ($l) => $l->account?->isCashOrBank());
    $bodyLines = $isJournal ? $voucher->lines : $voucher->lines->reject(fn ($l) => $cashLine && $l->id === $cashLine->id);
    $details = array_filter([
        bi('Voucher No.') => ['<span class="ltr">' . e($voucher->voucher_no) . '</span>', true],
        bi('Date') => ['<span class="ltr">' . e($voucher->date->format('d/m/Y')) . '</span>', false],
        bi('Fund') => [e($voucher->fund?->name), false],
        bi('Reference') => [$voucher->reference ? '<span class="ltr">' . e($voucher->reference) . '</span>' : null, false],
        ($voucher->type === 'receipt' ? bi('Received from') : bi('Paid to')) => [$voucher->party ? e($voucher->party) : null, true],
        ($voucher->type === 'receipt' ? bi('Received into') : bi('Paid from')) => [$cashLine ? e($cashLine->account?->name) : null, false],
    ], fn ($d) => filled($d[0]));
@endphp

@section('title', $titles[$voucher->type] . ' ' . $voucher->voucher_no)
@section('campus', $voucher->campus?->name ?? '')

@section('toolbar_extra')
    @can('school_accounts.entry')
        <a href="{{ route('school.accounts.vouchers.create', ['type' => $voucher->type]) }}">{{ bi('New Voucher') }}</a>
    @endcan
    <a href="{{ route('school.accounts.vouchers.index') }}">{{ bi('Day Book') }}</a>
    @if (! $voucher->isCancelled())
        @can('school_accounts.cancel')
            <form method="POST" action="{{ route('school.accounts.vouchers.cancel', $voucher->id) }}"
                  onsubmit="const r = prompt('{{ bi('Reason for cancelling') }}'); if (!r) return false; this.cancel_reason.value = r; return true;">
                @csrf
                <input type="hidden" name="cancel_reason">
                <button type="submit" class="danger">{{ bi('Cancel voucher') }}</button>
            </form>
        @endcan
    @endif
@endsection

@section('content')
    <style>
        .sheet { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        .v-title { display: flex; justify-content: center; margin: 6px 0 14px; }
        .v-title span { border: 2px solid var(--brand); border-radius: 6px; padding: 0 28px; font-size: 18px; font-weight: 700; color: var(--brand); line-height: 2.1; }
        .v-details { display: grid; grid-template-columns: repeat(2, 1fr); border: 1px solid var(--line); border-radius: 6px; overflow: hidden; margin-bottom: 14px; }
        .v-details div { display: flex; gap: 8px; padding: 2px 10px; border-bottom: 1px solid var(--line); }
        .v-details div:nth-child(odd) { border-inline-end: 1px solid var(--line); }
        .v-details div:nth-last-child(-n + 2) { border-bottom: 0; }
        .v-details dt { color: var(--muted); min-width: 92px; }
        .v-details dd { margin: 0; font-weight: 600; }
        .v-details .strong dd { font-size: 14px; font-weight: 700; }
        .v-lines th { background: var(--brand); border-color: var(--brand); color: #fff; }
        .v-lines td { padding: 4px 8px; }
        .v-lines .num { width: 28%; }
        .v-lines .totals td { background: #ecfdf5; border-top: 2px solid var(--brand); font-size: 14px; }
        .v-note { margin: 10px 0 0; padding: 4px 10px; border-inline-start: 3px solid var(--line); background: var(--soft); }
        .v-amount { display: flex; justify-content: flex-end; align-items: center; gap: 10px; margin-top: 12px; }
        .v-amount strong { border: 2px solid var(--brand); border-radius: 6px; padding: 0 16px; font-size: 20px; line-height: 1.9; }
        .v-sign { display: grid; grid-template-columns: repeat(var(--signs), 1fr); gap: 18px; margin-top: 56px; text-align: center; }
        .v-sign div { border-top: 1px solid var(--ink); padding-top: 2px; }
        .v-sign small { display: block; color: var(--muted); line-height: 1.6; }
        .v-foot { margin-top: 28px; padding-top: 4px; border-top: 1px dashed var(--line); color: var(--muted); font-size: 11px; display: flex; justify-content: space-between; }
        .cancelled-stamp { text-align: center; color: #b91c1c; font-weight: 700; border: 2px solid #b91c1c; border-radius: 8px; padding: 4px; margin-bottom: 10px; }
    </style>

    @if (session('success'))
        <p role="status" class="no-print" style="text-align:center;color:#047857;font-weight:700;margin:0 0 8px;">{{ session('success') }}</p>
    @endif

    @if ($voucher->isCancelled())
        <div class="cancelled-stamp" role="status">
            {{ bi('Cancelled') }} — {{ $voucher->cancel_reason }}
            <span class="ltr">({{ $voucher->cancelled_at->format('d/m/Y') }})</span>
        </div>
    @endif

    <div class="v-title"><span>{{ $titles[$voucher->type] }}</span></div>

    <dl class="v-details">
        @foreach ($details as $label => [$value, $strong])
            <div @class(['strong' => $strong])><dt>{{ $label }}:</dt><dd>{!! $value !!}</dd></div>
        @endforeach
    </dl>

    <table class="v-lines">
        <thead>
            <tr>
                <th>{{ bi('Code') }}</th>
                <th>{{ bi('Account') }}</th>
                <th>{{ bi('Details') }}</th>
                @if ($isJournal)
                    <th class="num">{{ bi('Debit') }}</th>
                    <th class="num">{{ bi('Credit') }}</th>
                @else
                    <th class="num">{{ bi('Amount') }}</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($bodyLines as $line)
                <tr>
                    <td class="ltr">{{ $line->account?->code }}</td>
                    <td>{{ $line->account?->name }}</td>
                    <td>{{ $line->description }}</td>
                    @if ($isJournal)
                        <td class="num">{{ $money($line->debit) }}</td>
                        <td class="num">{{ $money($line->credit) }}</td>
                    @else
                        <td class="num">{{ number_format((float) $line->debit + (float) $line->credit, 2) }}</td>
                    @endif
                </tr>
            @endforeach
            <tr class="totals">
                <td colspan="3">{{ bi('Total') }}</td>
                @if ($isJournal)
                    <td class="num">{{ number_format((float) $voucher->lines->sum('debit'), 2) }}</td>
                    <td class="num">{{ number_format((float) $voucher->lines->sum('credit'), 2) }}</td>
                @else
                    <td class="num">{{ number_format((float) $voucher->amount, 2) }}</td>
                @endif
            </tr>
        </tbody>
    </table>

    @if ($voucher->description)
        <p class="v-note"><b>{{ bi('Description') }}:</b> {{ $voucher->description }}</p>
    @endif

    <div class="v-amount">{{ bi('Amount') }}: <strong class="ltr">{{ number_format((float) $voucher->amount, 2) }}</strong></div>

    @php
        $signs = array_filter([
            [bi('Prepared by'), $voucher->creator?->full_name],
            [bi('Checked by'), null],
            [bi('Approved by'), null],
            $isJournal ? null : [$voucher->type === 'receipt' ? bi('Payer Signature') : bi('Receiver Signature'), null],
        ]);
    @endphp
    <div class="v-sign" style="--signs: {{ count($signs) }}">
        @foreach ($signs as [$label, $name])
            <div>{{ $label }}@if ($name)<small>{{ $name }}</small>@endif</div>
        @endforeach
    </div>

    <div class="v-foot">
        <span>{{ $titles[$voucher->type] }} · <span class="ltr">{{ $voucher->voucher_no }}</span></span>
        <span>{{ config('receipt.title_text') }}</span>
    </div>

    @if ($autoPrint)
        <script>window.addEventListener('load', () => setTimeout(() => window.print(), 300));</script>
    @endif
@endsection
