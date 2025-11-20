@extends('layouts.app')

@section('title', 'نمایش مخاطب')

@section('content')
    <div class="card">
        <div class="card-body">
            <h4>{{ "$contact->Firstname  $contact->Lastname "}}</h4>
            <p><strong>تلفن:</strong> {{ $contact->Number }}</p>
            <p><strong>ایمیل:</strong></p>
            <p><strong>آدرس:</strong></p>
            <p><strong>یادداشت:</strong><br></p>

            <a class="btn btn-success" href="{{ route('contacts.edit', $contact) }}">ویرایش</a>
            <a class="btn btn-link" href="{{ route('contacts.index') }}">بازگشت</a>
        </div>
    </div>
@endsection
