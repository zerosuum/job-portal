@props(['href'=>null,'variant'=>'primary'])
@php
$base='inline-flex items-center justify-center rounded-lg text-sm px-4 py-2 transition';
$variants=[
  'primary'=>'bg-slate-900 text-white hover:bg-slate-800',
  'secondary'=>'bg-white text-slate-900 border border-slate-200 hover:bg-slate-50',
  'danger'=>'bg-red-600 text-white hover:bg-red-500',
  'ghost'=>'bg-transparent text-slate-700 hover:bg-slate-100',
];
$cls="$base ".$variants[$variant];
@endphp
@if($href)
  <a href="{{ $href }}" {{ $attributes->merge(['class'=>$cls]) }}>{{ $slot }}</a>
@else
  <button {{ $attributes->merge(['class'=>$cls]) }}>{{ $slot }}</button>
@endif