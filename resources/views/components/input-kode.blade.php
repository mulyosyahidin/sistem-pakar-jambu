@props(['prefix', 'value' => ''])

@php($errorKode = $errors->first('nomor') ?: $errors->first('kode'))

<div class="input-group {{ $errorKode ? 'has-validation' : '' }}">
    <span class="input-group-text fw-bold">{{ $prefix }}</span>
    <input type="text" name="nomor" id="nomor" value="{{ old('nomor', $value) }}"
        inputmode="numeric" pattern="[0-9]{1,3}" maxlength="3"
        title="Isi dengan angka 1 sampai 3 digit"
        {{ $attributes->merge(['class' => 'form-control'.($errorKode ? ' is-invalid' : '')]) }} required>

    @if ($errorKode)
        <div class="invalid-feedback">{{ $errorKode }}</div>
    @endif
</div>
