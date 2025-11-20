@extends('layouts.app')

@section('title','ایجاد مخاطب جدید')

@section('content')
<h3>ایجاد مخاطب جدید</h3>
<div class="card p-3">
    @include('contacts._form')
</div>
@endsection
