@php
    $isEdit = isset($contact);
@endphp

<form action="{{ $isEdit ? route('contacts.update', $contact) : route('contacts.store') }}" method="post">
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label class="form-label">نام *</label>
        <input class="form-control @error('Firstname') is-invalid @enderror" name="Firstname"
            value="{{ old('Firstname', $contact->Firstname ?? '') }}">
        @error('Firstname')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">نام خانوادگی *</label>
        <input class="form-control @error('Lastname') is-invalid @enderror" name="Lastname"
            value="{{ old('Lastname', $contact->Lastname ?? '') }}">
        @error('Lastname')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">شماره همراه*</label>
        <input class="form-control @error('Number') is-invalid @enderror" name="Number"
            value="{{ old('Number', $contact->Number ?? '') }}">
        @error('Number')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>




    <button class="btn btn-primary">{{ $isEdit ? 'بروزرسانی' : 'ذخیره' }}</button>
    <a class="btn btn-link" href="{{ route('contacts.index') }}">انصراف</a>
</form>
