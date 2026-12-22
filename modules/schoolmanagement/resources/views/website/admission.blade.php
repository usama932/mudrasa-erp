@extends('schoolmanagement::website.layout')

@php
    $chosen = old('program', request('program'));
    $field = fn (string $name) => $errors->has($name) ? 'aria-invalid=true aria-describedby=' . $name . '-error' : '';
@endphp

@section('title', 'آن لائن داخلہ فارم')
@section('description', 'حفظِ قرآن، گردان اور ترجمۂ قرآن میں داخلے کے لیے آن لائن فارم۔')

@section('content')
    @include('schoolmanagement::website.partials.page-head', ['title' => 'آن لائن داخلہ فارم', 'crumbs' => ['داخلہ' => null]])

    <section class="section alt">
        <div class="wrap narrow">
            @if (session('applied'))
                <div class="alert alert-success" role="status">
                    <strong>جزاک اللہ خیراً!</strong> {{ session('applied_name') }} کی درخواست موصول ہو گئی ہے۔ درخواست نمبر: <span class="ltr">{{ session('applied') }}</span>۔
                    مدرسے کی طرف سے جلد آپ سے رابطہ کیا جائے گا۔
                </div>
            @endif

            @unless ($open)
                <div class="alert alert-error" role="status">فی الحال داخلے بند ہیں۔ مزید معلومات کے لیے <a href="{{ route('website.contact') }}">رابطہ کریں</a>۔</div>
            @else
                @if ($errors->any())
                    <div class="alert alert-error" role="alert">
                        <strong>براہِ کرم یہ درست کریں:</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="form-card" method="POST" action="{{ route('website.admission.store') }}" novalidate>
                    @csrf
                    <p style="color: var(--muted)">فارم بھریں، مدرسے کی انتظامیہ آپ سے فون پر رابطہ کر کے ملاقات کا وقت طے کرے گی۔ <span class="req" style="color: #b42318">*</span> والے خانے ضروری ہیں۔</p>
                    <div class="form-grid">
                        <div class="field">
                            <label for="program">شعبہ <span class="req">*</span></label>
                            <select id="program" name="program" required {!! $field('program') !!}>
                                <option value="">— منتخب کریں —</option>
                                @foreach ($programs as $slug => $program)
                                    <option value="{{ $slug }}" @selected($chosen === $slug)>{{ $program['title'] }}</option>
                                @endforeach
                            </select>
                            @error('program')<span class="error" id="program-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="campus_id">کیمپس</label>
                            <select id="campus_id" name="campus_id" {!! $field('campus_id') !!}>
                                <option value="">— کوئی بھی —</option>
                                @foreach ($campuses as $id => $name)
                                    <option value="{{ $id }}" @selected((string) old('campus_id') === (string) $id)>{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('campus_id')<span class="error" id="campus_id-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="student_name">طالب علم کا نام <span class="req">*</span></label>
                            <input id="student_name" name="student_name" value="{{ old('student_name') }}" required maxlength="191" autocomplete="off" {!! $field('student_name') !!}>
                            @error('student_name')<span class="error" id="student_name-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="father_name">والد کا نام <span class="req">*</span></label>
                            <input id="father_name" name="father_name" value="{{ old('father_name') }}" required maxlength="191" autocomplete="name" {!! $field('father_name') !!}>
                            @error('father_name')<span class="error" id="father_name-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="date_of_birth">تاریخِ پیدائش</label>
                            <input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth') }}" max="{{ now()->subDay()->toDateString() }}" {!! $field('date_of_birth') !!}>
                            @error('date_of_birth')<span class="error" id="date_of_birth-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="para_quantity">یاد شدہ پارے</label>
                            <input id="para_quantity" name="para_quantity" type="number" min="0" max="30" step="0.5" value="{{ old('para_quantity') }}" inputmode="decimal" {!! $field('para_quantity') !!}>
                            <span class="hint">اگر پہلے سے کچھ پارے یاد ہیں۔</span>
                            @error('para_quantity')<span class="error" id="para_quantity-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="phone">فون نمبر <span class="req">*</span></label>
                            <input id="phone" name="phone" type="tel" dir="ltr" value="{{ old('phone') }}" required placeholder="0300-1234567" autocomplete="tel" {!! $field('phone') !!}>
                            @error('phone')<span class="error" id="phone-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field">
                            <label for="whatsapp">واٹس ایپ نمبر</label>
                            <input id="whatsapp" name="whatsapp" type="tel" dir="ltr" value="{{ old('whatsapp') }}" placeholder="0300-1234567" {!! $field('whatsapp') !!}>
                            @error('whatsapp')<span class="error" id="whatsapp-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field full">
                            <label for="address">پتہ</label>
                            <input id="address" name="address" value="{{ old('address') }}" maxlength="500" autocomplete="street-address" {!! $field('address') !!}>
                            @error('address')<span class="error" id="address-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field full">
                            <label for="previous_education">سابقہ تعلیم</label>
                            <input id="previous_education" name="previous_education" value="{{ old('previous_education') }}" maxlength="191" placeholder="مثلاً: ناظرہ مکمل، اسکول جماعت چہارم" {!! $field('previous_education') !!}>
                            @error('previous_education')<span class="error" id="previous_education-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="field full">
                            <label for="message">مزید معلومات</label>
                            <textarea id="message" name="message" rows="3" maxlength="2000" {!! $field('message') !!}>{{ old('message') }}</textarea>
                            @error('message')<span class="error" id="message-error">{{ $message }}</span>@enderror
                        </div>
                        <div class="hp" aria-hidden="true">
                            <label for="website">ویب سائٹ</label>
                            <input id="website" name="website" tabindex="-1" autocomplete="off">
                        </div>
                    </div>
                    <p style="margin: 22px 0 0"><button type="submit" class="btn btn-green"><iconify-icon icon="lucide:send" aria-hidden="true"></iconify-icon> درخواست بھیجیں</button></p>
                </form>
            @endunless
        </div>
    </section>
@endsection
