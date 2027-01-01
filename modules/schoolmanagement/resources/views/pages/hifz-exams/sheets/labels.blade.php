@extends('schoolmanagement::layouts.print-page')

@section('title', bi('Desk Labels') . ' — ' . $exam->name)
{{-- A small margin keeps the borders inside what any printer can print, so it prints at 100%. --}}
@section('page_margin', '6mm')

@section('styles')
<style>
    /* One landscape A4 sign for each examiner's desk: seat 1 for the first category, and so on. */
    .page { width: 297mm; height: 210mm; margin: 12px auto; padding: 6mm; background: #fff; break-after: page; display: flex; }
    .sign { flex: 1; border: 3px double #1a365d; border-radius: 6mm; display: flex; flex-direction: column; overflow: hidden; position: relative; }
    .sign::before { content: ""; position: absolute; inset: 0; background: url('{{ asset(config('schoolmanagement.hifz_exam.logo')) }}') center 60% / 105mm no-repeat; opacity: .06; }
    .sign > * { position: relative; }
    .top { background: #1a365d; color: #fff; text-align: center; padding: 3mm 6mm 2mm; }
    .top img { height: 17mm; max-width: 100%; display: block; margin: 0 auto; filter: brightness(0) invert(1); }
    .top div { font-size: 17px; line-height: 2; }
    .body { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4mm; color: #1a365d; }
    .kind { font-size: 22px; font-weight: 600; letter-spacing: .5px; color: #4a5568; line-height: 1.6; }
    .seat { display: flex; align-items: center; gap: 8mm; line-height: 1; }
    .seat span { font-size: 64px; font-weight: 700; }
    .seat strong { font-size: 150px; font-weight: 800; font-variant-numeric: tabular-nums; direction: ltr; }
    .cat { border: 2px solid #1a365d; border-radius: 5mm; padding: 1mm 12mm; font-size: 34px; font-weight: 700; line-height: 1.8; }
    .facts { font-size: 17px; color: #4a5568; line-height: 1.8; }
    .foot { display: flex; justify-content: space-between; gap: 10mm; border-top: 1px solid #cbd5e0; margin: 0 8mm; padding: 3mm 0 4mm; font-size: 15px; line-height: 2; }
    .ltr { direction: ltr; unicode-bidi: isolate; display: inline-block; }
    @media print {
        .page { margin: 0; width: 100%; height: 197mm; padding: 0; }
        .page:last-child { break-after: auto; }
        .top, .cat { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>
@endsection

@section('content')
    @forelse ($papers as $paper)
        <section class="page">
            <article class="sign">
                <div class="top">
                    <img src="{{ asset($letterhead['banner']) }}" alt="{{ config('receipt.title_text') }}">
                    <div>{{ $exam->name }} · <span class="ltr">{{ $exam->exam_date->format('d/m/Y') }}</span></div>
                </div>
                <div class="body">
                    <div class="kind">{{ bi('Examiner seat') }}</div>
                    <div class="seat"><span>{{ bi('Seat') }}</span><strong>{{ $paper['seat'] }}</strong></div>
                    <div class="cat">{{ bi('Category') }}: {{ bi('Para') }} <span class="ltr">{{ $paper['category'] }}</span></div>
                    <div class="facts">{{ bi('Students') }}: {{ $paper['students']->count() }} · {{ bi('Total Marks') }}: {{ $paper['total'] }}</div>
                </div>
                <div class="foot">
                    <span>{{ bi('Examiner Name') }}: ______________________________</span>
                    <span>{{ bi('Examiner Signature') }}: ______________________</span>
                </div>
            </article>
        </section>
    @empty
        @include('schoolmanagement::pages.hifz-exams.sheets.partials.empty')
    @endforelse
@endsection
