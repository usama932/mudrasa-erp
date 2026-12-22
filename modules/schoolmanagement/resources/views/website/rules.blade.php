@extends('schoolmanagement::website.layout')

@section('title', 'داخلے کی شرائط اور قواعد و ضوابط')
@section('description', 'مدرسہ محمدیہ دارالقرآن واہ کینٹ میں داخلے کی شرائط، انٹری ٹیسٹ، یونیفارم، تعطیلات، حاضری اور رخصت کے قواعد۔')

@section('content')
    @include('schoolmanagement::website.partials.page-head', ['title' => 'داخلے کی شرائط اور قواعد و ضوابط', 'crumbs' => ['قواعد و ضوابط' => null]])

    <section class="section">
        <div class="wrap">
            <p class="lead narrow" style="text-align: center">{{ $rules['intro'] }}</p>

            <nav class="toc" aria-label="اس صفحے پر">
                @foreach (array_keys($rules['sections']) as $i => $title)
                    <a href="#rule-{{ $i }}">{{ $title }}</a>
                @endforeach
                <a href="#holidays">تعطیلات</a>
                <a href="#uniform">یونیفارم</a>
            </nav>

            <div class="grid grid-2" style="margin-top: 28px">
                @foreach ($rules['sections'] as $title => $items)
                    <article class="card" id="rule-{{ $loop->index }}">
                        <div class="card-body">
                            <h2 class="card-title">{{ $title }}</h2>
                            <ul class="ticks">
                                @foreach ($items as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section alt" aria-labelledby="holidays">
        <div class="wrap grid grid-2" style="align-items: start">
            <div>
                <h2 id="holidays">مدرسے کی تعطیلات</h2>
                <div class="table-wrap">
                    <table class="table">
                        <tbody>
                            @foreach ($rules['holidays'] as $label => $value)
                                <tr><th scope="row">{{ $label }}</th><td>{{ $value }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div>
                <h2 id="uniform">یونیفارم</h2>
                <div class="grid grid-2">
                    @foreach ($rules['uniform'] as $season => $items)
                        <div class="card">
                            <div class="card-body">
                                <h3>{{ $season }}</h3>
                                <ul class="ticks">
                                    @foreach ($items as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section class="section" aria-labelledby="leave-contact">
        <div class="wrap">
            <div class="section-head">
                <h2 id="leave-contact">رخصت اور ہنگامی اطلاع کے لیے رابطہ</h2>
                <span class="ornament" aria-hidden="true"></span>
            </div>
            <div class="grid grid-2">
                @foreach ($campuses as $campus)
                    @include('schoolmanagement::website.partials.campus-card', ['campus' => $campus])
                @endforeach
            </div>
        </div>
    </section>

    @include('schoolmanagement::website.partials.cta')
@endsection
