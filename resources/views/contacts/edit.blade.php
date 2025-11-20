@extends('layouts.app')

@section('title', 'ویرایش مخاطب')

@section('content')
    <h3>ویرایش مخاطب</h3>
    <div class="card p-3">
        @include('contacts._form', ['contact' => $contact])
    </div>
@endsection
