@extends('schoolmanagement::layouts.print-page')

@section('title', bi('Examiner Remarks Sheet') . ' — ' . $exam->name)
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
    .page { width: 210mm; height: 297mm; margin: 12px auto; padding: 6mm 8mm; background: #fff; overflow: hidden; break-after: page; display: flex; flex-direction: column; position: relative; }
    .page::before { content: ""; position: absolute; inset: 0; background: url('{{ asset(config('schoolmanagement.hifz_exam.logo')) }}') center / 80mm no-repeat; opacity: .07; }
    .page > * { position: relative; }
    .head { text-align: center; border-bottom: 2px solid #000; padding-bottom: 1mm; margin-bottom: 3mm; font-size: 13px; line-height: 2; }
    .head img { height: 13mm; display: block; margin: 0 auto; max-width: 100%; }
    .tag { display: inline-block; border: 1px solid #000; border-radius: 10px; padding: 0 10px; margin-inline-start: 8px; }
    .blocks { flex: 1; display: grid; grid-template-rows: repeat(var(--per-page), 1fr); gap: 2.5mm; min-height: 0; }
    .block { border: 1px solid #000; border-radius: 6px; padding: 1.5mm 3mm; display: flex; flex-direction: column; min-height: 0; overflow: hidden; }
    .who { display: flex; gap: 4mm; align-items: baseline; border-bottom: 1px solid #000; padding-bottom: 1mm; font-size: 12px; line-height: 2; }
    .who .num { font-weight: 700; }
    .who strong { background: #fff3b0; padding: 0 6px; font-size: 14px; }
    .who .father { margin-inline-start: auto; }
    .lines { flex: 1; display: flex; flex-direction: column; justify-content: space-evenly; }
    .lines div { display: flex; align-items: flex-end; gap: 2mm; font-size: 11px; line-height: 1.6; }
    .lines div::after { content: ""; flex: 1; border-bottom: 1px dotted #000; }
    .lines .label { font-weight: 600; white-space: nowrap; }
    .foot { display: flex; justify-content: space-between; border-top: 1px dashed #000; margin-top: 2mm; padding-top: 1mm; font-size: 11px; line-height: 2.2; }
    .ltr { direction: ltr; unicode-bidi: isolate; display: inline-block; }
    @media print {
        .page { margin: 0; width: 100%; height: 284mm; padding: 2mm 3mm; }
        .page:last-child { break-after: auto; }
    }
</style>
@endsection

@section('content')
    @forelse ($papers as $paper)
        {{-- Same students on each page as the examiner's sheet, so the two pages go together. --}}
        @foreach ($paper['students']->values()->chunk($paper['per_page']) as $page)
            <section class="page">
                <div class="head">
                    <img src="{{ asset($letterhead['banner']) }}" alt="{{ config('receipt.title_text') }}">
                    {{ bi('Examiner Remarks Sheet') }} — {{ $exam->name }}
                    <span class="tag">{{ bi('Category') }}: {{ bi('Para') }} <span class="ltr">{{ $paper['category'] }}</span></span>
                </div>
                {{-- No class on this sheet: the examiner should not know which class a student is in. --}}
                <div class="blocks" style="--per-page: {{ $paper['per_page'] }}">
                    @foreach ($page as $index => $student)
                        <article class="block">
                            <div class="who">
                                <span class="num">{{ $index + 1 }}۔</span>
                                <span>{{ bi('Name') }}: <strong>{{ $student['name'] ?? '' }}</strong></span>
                                <span class="father">{{ bi('Father Name') }}: <strong>{{ $student['father'] ?? '' }}</strong></span>
                            </div>
                            <div class="lines">
                                <div><span class="label">{{ bi('Examiner remarks') }}:</span></div>
                                <div></div>
                                <div></div>
                            </div>
                        </article>
                    @endforeach
                </div>
                <div class="foot">
                    <span>{{ bi('Exam Date') }}: <span class="ltr">{{ $exam->exam_date->format('d/m/Y') }}</span></span>
                    <span>{{ bi('Examiner Name') }}: ______________________</span>
                    <span>{{ bi('Examiner Signature') }}: ______________________</span>
                </div>
            </section>
        @endforeach
    @empty
        <p class="empty">{{ bi('No student here has paras written yet. Write the paras on the marks screen first, or print a blank sheet.') }}</p>
    @endforelse
@endsection
