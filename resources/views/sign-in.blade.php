@use('BeSmartAndPro\MyPassport\SignInLabel')
@php($signInLabel = $label ?? SignInLabel::forLocale($locale ?? app()->getLocale()))
@php($iconOnly = $iconOnly ?? false)
<a class="mypassport-signin{{ ($dark ?? false) ? ' mypassport-signin--dark' : '' }}{{ ($fullWidth ?? false) ? ' mypassport-signin--full' : '' }}{{ $iconOnly ? ' mypassport-signin--icon' : '' }}" href="{{ $loginUrl }}" @if($iconOnly) aria-label="{{ $signInLabel }}" title="{{ $signInLabel }}" @endif>
    <img class="mypassport-signin__logo" src="{{ asset('vendor/mypassport/mypassport-mark.png') }}" width="26" height="26" alt="">
    @unless($iconOnly)<span>{{ $signInLabel }}</span>@endunless
</a>
