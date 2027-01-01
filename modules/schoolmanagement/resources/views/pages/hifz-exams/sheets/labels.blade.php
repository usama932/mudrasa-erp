@extends('schoolmanagement::layouts.print-page')

@section('title', bi('Desk Labels') . ' — ' . $exam->name)
@section('page_size', 'A4 portrait')
{{-- A small margin keeps the borders inside what any printer can print, so it prints at 100%. --}}
@section('page_margin', '6mm')

@section('toolbar_note')
    @if ($withoutParas)
        <div>{{ bi('Students left out because their paras are not written:') }} {{ $withoutParas }}</div>
    @endif
@endsection

@section('styles')
<style>
    /* Eight labels on an A4 page (2 × 4), with dashed lines to cut along. */
    .page { width: 210mm; height: 297mm; margin: 12px auto; padding: 6mm; background: #fff; break-after: page; display: grid; grid-template-columns: repeat(2, 1fr); grid-template-rows: repeat(4, 1fr); }
    .cell { border: 1px dashed #9ca3af; padding: 2.5mm; display: flex; min-height: 0; }
    .label { flex: 1; border: 1.5px solid #1a365d; border-radius: 4mm; display: flex; flex-direction: column; overflow: hidden; position: relative; }
    .label::before { content: ""; position: absolute; inset: 0; background: url('{{ asset(config('schoolmanagement.hifz_exam.logo')) }}') center 62% / 34mm no-repeat; opacity: .07; }
    .label > * { position: relative; }
    .top { background: #1a365d; color: #fff; text-align: center; padding: 1mm 2mm .5mm; }
    .top img { height: 8mm; max-width: 100%; display: block; margin: 0 auto; filter: brightness(0) invert(1); }
    .top div { font-size: 10px; line-height: 1.8; }
    .seat { flex: 1; display: flex; align-items: center; justify-content: center; gap: 3mm; color: #1a365d; }
    .seat span { font-size: 22px; font-weight: 700; line-height: 1; }
    .seat strong { font-size: 52px; font-weight: 800; line-height: 1; font-variant-numeric: tabular-nums; direction: ltr; }
    .who { margin: 0 3mm; border-top: 1px solid #cbd5e0; font-size: 11px; line-height: 1.9; }
    .who div { display: flex; gap: 2mm; white-space: nowrap; overflow: hidden; }
    .who b { font-weight: 600; color: #4a5568; min-width: 14mm; }
    .who em { font-style: normal; font-weight: 700; font-size: 13px; overflow: hidden; text-overflow: ellipsis; }
    .foot { display: flex; justify-content: space-between; align-items: center; margin: 1mm 3mm 1.5mm; font-size: 10px; color: #4a5568; }
    .cat { border: 1px solid #1a365d; color: #1a365d; border-radius: 3mm; padding: 0 2.5mm; font-weight: 700; line-height: 1.8; }
    .ltr { direction: ltr; unicode-bidi: isolate; display: inline-block; }
    @media print {
        .page { margin: 0; width: 100%; height: 284mm; padding: 0; }
        .page:last-child { break-after: auto; }
        .top, .cat { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    }
</style>
@endsection

@section('content')
    @forelse ($papers as $paper)
        {{-- Each category starts on its own page, so its labels stay together. --}}
        @foreach ($paper['students']->values()->chunk(8) as $page)
            <section class="page">
                @foreach ($page as $student)
                    <div class="cell">
                        <article class="label">
                            <div class="top">
                                <img src="{{ asset($letterhead['banner']) }}" alt="{{ config('receipt.title_text') }}">
                                <div>{{ $exam->name }} · <span class="ltr">{{ $exam->exam_date->format('d/m/Y') }}</span></div>
                            </div>
                            <div class="seat"><span>{{ bi('Seat') }}</span><strong>{{ $student['seat'] }}</strong></div>
                            {{-- No class here either: the examiner should not know which class a student is in. --}}
                            <div class="who">
                                <div><b>{{ bi('Name') }}:</b><em>{{ $student['name'] }}</em></div>
                                <div><b>{{ bi('Father Name') }}:</b><em>{{ $student['father'] }}</em></div>
                            </div>
                            <div class="foot">
                                <span class="cat">{{ bi('Category') }}: {{ bi('Para') }} <span class="ltr">{{ $paper['category'] }}</span></span>
                                <span>{{ bi('Admission No.') }}: <span class="ltr">{{ $student['admission_no'] }}</span></span>
                            </div>
                        </article>
                    </div>
                @endforeach
            </section>
        @endforeach
    @empty
        @include('schoolmanagement::pages.hifz-exams.sheets.partials.empty')
    @endforelse
@endsection
