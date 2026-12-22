@extends('schoolmanagement::website.layout')

@section('title', 'شعبہ جات')
@section('description', 'حفظِ قرآن، گردان اور ترجمۂ قرآن: ہمارے تینوں شعبوں کی تفصیل اور داخلے کی معلومات۔')

@section('content')
    @include('schoolmanagement::website.partials.page-head', ['title' => 'شعبہ جات', 'crumbs' => ['شعبہ جات' => null]])

    <section class="section">
        <div class="wrap">
            <div class="section-head">
                <h2>قرآنِ مجید کی تعلیم کے تین شعبے</h2>
                <span class="ornament" aria-hidden="true"></span>
                <p>ہر شعبے کی تفصیل، اوقات اور داخلے کی معلومات کے لیے اس پر کلک کریں۔</p>
            </div>
            <div class="grid grid-3">
                @foreach ($programs as $program)
                    @include('schoolmanagement::website.partials.program-card', ['program' => $program])
                @endforeach
            </div>
        </div>
    </section>

    @include('schoolmanagement::website.partials.cta')
@endsection
