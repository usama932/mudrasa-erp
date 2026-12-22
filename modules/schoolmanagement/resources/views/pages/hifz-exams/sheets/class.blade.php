@extends('schoolmanagement::layouts.print-page')

{{--
    Class-wise exam sheet: one page per class with name, father's name and paras,
    then an empty box for every subject, filled in by hand and entered in the system later.
--}}

@section('page_margin', '7mm 8mm')
@section('title', bi('Class Exam Sheet') . ' — ' . $exam->name)
@section('page_size', 'A4 landscape')

@section('styles')
    @include('schoolmanagement::pages.hifz-exams.sheets.partials.list-styles')
    <style>
        .page { --w: 297mm; --h: 210mm; padding: 7mm 8mm; }
        .marks td { height: 9mm; }
        .marks th { line-height: 1.7; padding: 2px 4px; font-size: 12px; }
        .marks th small { display: block; font-weight: 400; opacity: .85; }
        .marks .name { width: 18%; }
        .marks .father { width: 15%; }
        .marks .paras { width: 9%; }
        .marks .box { width: 6.5%; }
        .marks .total { background: #fdf6e3; }
        .marks thead .total { background: #b7791f; }
        .marks td small { display: block; line-height: 1.4; font-size: 10px; color: #4a5568; }
        .meta { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 2mm; }
    </style>
@endsection

@section('content')
    @forelse ($classes as $students)
        <section class="page">
            <div class="head">
                <img src="{{ asset($letterhead['banner']) }}" alt="{{ config('receipt.title_text') }}">
                {{ bi('Class Exam Sheet') }} — {{ $exam->name }} @if ($exam->session) <bdi>{{ $exam->session }}</bdi> @endif
                <small>{{ bi('Class') }}: {{ $students->first()['class'] }} · {{ bi('Students') }}: {{ $students->count() }} · {{ bi('Exam Date') }}: <span class="ltr">{{ $exam->exam_date->format('d/m/Y') }}</span></small>
            </div>
            <table class="marks">
                <thead>
                    <tr>
                        <th class="num">#</th>
                        <th class="name">{{ bi('Name') }}</th>
                        <th class="father">{{ bi('Father Name') }}</th>
                        <th class="num paras">{{ bi('Amount memorised') }}</th>
                        @foreach ($subjects as $subject)
                            <th class="num box">{{ $subject['name'] }}<small>({{ $subject['total'] }})</small></th>
                        @endforeach
                        <th class="num box total">{{ bi('Total') }}<small>({{ collect($subjects)->sum('total') }})</small></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students->values() as $i => $student)
                        <tr>
                            <td class="num">{{ $i + 1 }}</td>
                            <td>{{ $student['name'] }}</td>
                            <td>{{ $student['father'] }}</td>
                            <td class="num">{{ $student['paras'] ?? '' }}@if ($student['para_detail'])<small>{{ $student['para_detail'] }}</small>@endif</td>
                            @foreach ($subjects as $subject)
                                <td></td>
                            @endforeach
                            <td class="total"></td>
                        </tr>
                    @endforeach
                    {{-- Room for a student who is not on the list yet. --}}
                    @for ($extra = 0; $extra < 2; $extra++)
                        <tr>
                            <td class="num">{{ $students->count() + $extra + 1 }}</td>
                            <td></td><td></td><td></td>
                            @foreach ($subjects as $subject)
                                <td></td>
                            @endforeach
                            <td class="total"></td>
                        </tr>
                    @endfor
                </tbody>
            </table>
            <div class="sign">
                <span>{{ bi('Class Teacher') }}</span>
                <span>{{ bi('Examiner') }}</span>
                <span>{{ bi('Exam Supervisor') }}</span>
            </div>
        </section>
    @empty
        @include('schoolmanagement::pages.hifz-exams.sheets.partials.empty')
    @endforelse
@endsection
