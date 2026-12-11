{{-- Glowing glass input. Params: name, label, type, autocomplete, placeholder, required, toggle (password eye) --}}
@php $type = $type ?? 'text'; $hasError = $errors->has($name); @endphp
<div>
    <label for="{{ $name }}" class="auth-label">{{ $label }}@if(! empty($optional)) <span class="normal-case tracking-normal text-white/40">(optional)</span>@endif</label>
    <div class="auth-input-wrap {{ $hasError ? 'is-invalid' : '' }}">
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
               @if($type !== 'password') value="{{ old($name) }}" @endif
               autocomplete="{{ $autocomplete ?? 'off' }}" placeholder="{{ $placeholder ?? '' }}"
               @if(! empty($required)) required @endif
               @if(! empty($minlength)) minlength="{{ $minlength }}" @endif
               @if(! empty($autofocus)) autofocus @endif
               @if(! empty($meter)) data-strength-input @endif
               @if($hasError) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif
               class="auth-input">
        @if(! empty($toggle))
            <button type="button" class="auth-eye" data-password-toggle="{{ $name }}" aria-label="Show password" aria-pressed="false">
                <svg class="eye-open h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                <svg class="eye-closed hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 3l18 18M10.6 5.1A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a17 17 0 0 1-3.2 4.1M6.6 6.6C3.9 8.4 2 12 2 12s3.6 7 10 7a9.9 9.9 0 0 0 5.4-1.6M9.9 9.9a3 3 0 0 0 4.2 4.2"/></svg>
            </button>
        @endif
    </div>
    @error($name)
        <p id="{{ $name }}-error" class="mt-2 text-sm text-[#ff9b8a]">{{ $message }}</p>
    @enderror
</div>
