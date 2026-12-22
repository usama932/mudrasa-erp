@extends('schoolmanagement::website.layout')

@php
    $site = app(\Modules\SchoolManagement\Services\WebsiteService::class);
    $syllabus = $program['syllabus'] ?? null;
    $courseLd = json_encode(array_filter([
        '@context' => 'https://schema.org',
        '@type' => 'Course',
        'name' => $program['title'],
        'description' => $program['summary'],
        'inLanguage' => 'ur',
        'url' => route('website.program', $program['slug']),
        'provider' => ['@type' => 'EducationalOrganization', 'name' => $site->siteName(), 'url' => route('website.home')],
        'hasCourseInstance' => $site->campuses()->map(fn ($c) => [
            '@type' => 'CourseInstance',
            'courseMode' => 'onsite',
            'location' => ['@type' => 'Place', 'name' => $c['label'] . ' — ' . $c['name'], 'address' => strip_tags($c['address']) . '، واہ کینٹ'],
        ])->values()->all(),
    ]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG);
@endphp

@section('title', $program['title'] . ' — واہ کینٹ')
@section('description', $program['summary'])

@section('content')
    <script type="application/ld+json">{!! $courseLd !!}</script>
    @include('schoolmanagement::website.partials.page-head', ['title' => $program['title'], 'crumbs' => ['شعبہ جات' => route('website.programs'), $program['title'] => null]])

    <section class="section">
        <div class="wrap about-block" style="align-items: start">
            <div>
                <span class="program-icon"><iconify-icon icon="{{ $program['icon'] }}" aria-hidden="true"></iconify-icon></span>
                <h2>{{ $program['title'] }}</h2>
                <p class="lead">{{ $program['summary'] }}</p>

                @foreach ($program['sections'] ?? [] as $section)
                    <h3 class="sub-title">{{ $section['title'] }}</h3>
                    @if (! empty($section['text']))
                        <p>{{ $section['text'] }}</p>
                    @endif
                    @if (! empty($section['list']))
                        <ul class="ticks">
                            @foreach ($section['list'] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    @endif
                @endforeach

                <p style="margin-top: 20px">
                    <a class="btn btn-green" href="{{ route('website.admission', ['program' => $program['slug']]) }}"><iconify-icon icon="lucide:file-pen-line" aria-hidden="true"></iconify-icon> {{ $program['short'] ?? $program['title'] }} میں داخلہ</a>
                </p>
            </div>
            <aside class="side-stack">
                <div class="card">
                    <div class="card-body">
                        <h3>ایک نظر میں</h3>
                        <ul class="ticks">
                            @foreach ($program['points'] as $point)
                                <li>{{ $point }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <h3>اہم معلومات</h3>
                        @if ($program['details'])
                            <ul class="ticks">
                                @foreach ($program['details'] as $line)
                                    <li>{{ $line }}</li>
                                @endforeach
                            </ul>
                        @else
                            <p>اوقات، فیس اور داخلے کی تفصیل کے لیے مدرسے سے رابطہ کریں۔</p>
                        @endif
                        <a class="more" href="{{ route('website.rules') }}">داخلے کی شرائط <iconify-icon icon="lucide:arrow-left" aria-hidden="true"></iconify-icon></a>
                        <a class="more" href="{{ route('website.contact') }}" style="margin-top: 4px">رابطہ کریں <iconify-icon icon="lucide:arrow-left" aria-hidden="true"></iconify-icon></a>
                    </div>
                </div>
            </aside>
        </div>
    </section>

    @if ($syllabus)
        <section class="section alt" aria-labelledby="syllabus-title">
            <div class="wrap">
                <div class="section-head">
                    <span class="eyebrow">مدت اور رفتار</span>
                    <h2 id="syllabus-title">{{ $syllabus['title'] }}</h2>
                    <span class="ornament" aria-hidden="true"></span>
                    <p>بچے کی استعداد کے مطابق چار میں سے ایک نصاب: روزانہ سبق کی لائنیں پہلے پارے میں کم اور آخری پاروں میں زیادہ ہوتی ہیں۔</p>
                </div>
                <div class="table-wrap">
                    <table class="table">
                        <caption class="sr-only">{{ $syllabus['title'] }}</caption>
                        <thead>
                            <tr>
                                <th scope="col">تفصیل</th>
                                @foreach ($syllabus['plans'] as $plan)
                                    <th scope="col">{{ $plan }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($syllabus['rows'] as $label => $values)
                                <tr @class(['total' => $loop->last])>
                                    <th scope="row">{{ $label }}</th>
                                    @foreach ($values as $value)
                                        <td>{{ $value }}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="grid grid-4" style="margin-top: 28px">
                    @foreach ($syllabus['plans'] as $i => $plan)
                        <div class="card plan-card">
                            <div class="card-body">
                                <h3>{{ $plan }} نصاب</h3>
                                <ol class="steps">
                                    @foreach ($syllabus['milestones'][$i] ?? [] as $step)
                                        <li>{{ $step }}</li>
                                    @endforeach
                                </ol>
                            </div>
                        </div>
                    @endforeach
                </div>
                <p class="note"><iconify-icon icon="lucide:info" aria-hidden="true"></iconify-icon> {{ $syllabus['note'] }}</p>
            </div>
        </section>
    @endif

    <section class="section" aria-labelledby="other-title">
        <div class="wrap">
            <div class="section-head"><h2 id="other-title">دیگر شعبہ جات</h2><span class="ornament" aria-hidden="true"></span></div>
            <div class="grid grid-3">
                @foreach (collect($programs)->except($program['slug']) as $other)
                    @include('schoolmanagement::website.partials.program-card', ['program' => $other])
                @endforeach
            </div>
        </div>
    </section>
@endsection
