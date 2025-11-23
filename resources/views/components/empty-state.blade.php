@props(['title','desc'=>null,'action'=>null])
<div class="text-center py-16 bg-white border border-dashed border-slate-200 rounded-xl">
  <h3 class="text-lg font-semibold">{{ $title }}</h3>
  @if($desc)<p class="mt-2 text-slate-600">{{ $desc }}</p>@endif
  @if($action)<div class="mt-6">{{ $action }}</div>@endif
</div>