@extends('schoolmanagement::website.layout')

@section('title', 'ہمارے کیمپس')
@section('description', 'واہ کینٹ میں مدرسے کے کیمپس: پتے، فون نمبر اور نقشہ۔')

@section('content')
    @include('schoolmanagement::website.partials.page-head', ['title' => 'ہمارے کیمپس', 'crumbs' => ['کیمپس' => null]])

    <section class="section">
        <div class="wrap">
            <div class="grid grid-2">
                @foreach ($campuses as $campus)
                    @include('schoolmanagement::website.partials.campus-card', ['campus' => $campus])
                @endforeach
            </div>
        </div>
    </section>

    @include('schoolmanagement::website.partials.cta')
@endsection
