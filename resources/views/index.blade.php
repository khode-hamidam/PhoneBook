@extends('layouts.app')

@section('title','لیست مخاطب')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <form class="d-flex" method="get" action="{{ route('contacts.index') }}">
        <input name="q" value="{{ $q ?? '' }}" class="form-control me-2" placeholder="جستجو بر اساس نام، تلفن یا ایمیل">
        <button class="btn btn-outline-primary">جستجو</button>
    </form>
    <a href="{{ route('contacts.create') }}" class="btn btn-primary">مخاطب جدید</a>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead class="table-light">
                <tr>
                    <th>نام</th>
                    <th>نام خانوادگی</th>
                    <th>شمراه همراه</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contacts as $contact)
                    <tr>
                        <td>{{ $contact->Firstname }}</td>
                        <td>{{ $contact->Lastname }}</td>
                        <td>{{ $contact->Number }}</td>
                        <td>
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('contacts.show', $contact) }}">نمایش</a>
                            <a class="btn btn-sm btn-outline-success" href="{{ route('contacts.edit', $contact) }}">ویرایش</a>
                            <form action="{{ route('contacts.destroy', $contact) }}" method="post" style="display:inline-block" onsubmit="return confirm('آیا مطمئن هستید؟');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">حذف</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center">هیچ مخاطب یافت نشد.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    
</div>
@endsection
