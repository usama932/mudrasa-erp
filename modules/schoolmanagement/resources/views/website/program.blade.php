@extends('schoolmanagement::website.layout')

@section('title', $program['title'])
@section('description', $program['summary'])

@section('content')
    @include('schoolmanagement::website.partials.page-head', ['title' => $program['title'], 'crumbs' => ['شعبہ جات' => route('website.programs'), $program['title'] => null]])

    <section class="section">
        <div class="wrap about-block" style="align-items: start">
            <div>
                <span class="program-icon"><iconify-icon icon="{{ $program['icon'] }}" aria-hidden="true"></iconify-icon></span>
                <h2>{{ $program['title'] }}</h2>
                <p>{{ $program['summary'] }}</p>
                <h3>اس شعبے میں</h3>
                <ul class="ticks">
                    @foreach ($program['points'] as $point)
                        <li>{{ $point }}</li>
                    @endforeach
                </ul>
                <a class="btn btn-green" href="{{ route('website.admission', ['program' => $program['slug']]) }}"><iconify-icon icon="lucide:file-pen-line" aria-hidden="true"></iconify-icon> {{ $program['title'] }} میں داخلہ</a>
            </div>
            <aside class="card" aria-labelledby="details-title">
                <div class="card-body">
                    <h3 id="details-title">اہم معلومات</h3>
                    @if ($program['details'])
                        <ul class="ticks">
                            @foreach ($program['details'] as $line)
                                <li>{{ $line }}</li>
                            @endforeach
                        </ul>
                    @else
                        <p>اوقات، فیس اور داخلے کی شرائط کے لیے مدرسے سے رابطہ کریں۔</p>
                    @endif
                    <a class="more" href="{{ route('website.contact') }}">رابطہ کریں <iconify-icon icon="lucide:arrow-left" aria-hidden="true"></iconify-icon></a>
                </div>
            </aside>
        </div>
    </section>

    <section class="section alt" aria-labelledby="other-title">
        <div class="wrap">
            <div class="section-head"><h2 id="other-title">دیگر شعبے</h2><span class="ornament" aria-hidden="true"></span></div>
            <div class="grid grid-2">
                @foreach (collect($programs)->except($program['slug']) as $other)
                    @include('schoolmanagement::website.partials.program-card', ['program' => $other])
                @endforeach
            </div>
        </div>
    </section>
@endsection
