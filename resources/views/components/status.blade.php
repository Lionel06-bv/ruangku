@props(['status'])

<span {{ $attributes->merge(['class' => 'rk-status ' . $status]) }}>{{ __('label.status.' . $status) }}</span>
