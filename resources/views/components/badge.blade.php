@props(['status' => 'draft', 'label' => null])
<span {{ $attributes->merge(['class' => 'badge badge--'.$status]) }}>{{ $label ?? ucfirst(str_replace('_', ' ', $status)) }}</span>
