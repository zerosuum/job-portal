@props(['title'=>null,'actions'=>null])
<section {{ $attributes->merge(['class'=>'bg-white border border-slate-200 rounded-xl p-5']) }}>
  @if($title || $actions)
    <div class="mb-4 flex items-center justify-between gap-3">
      @if($title)<h2 class="text-lg font-semibold">{{ $title }}</h2>@endif
      @if($actions)<div>{{ $actions }}</div>@endif
    </div>
  @endif
  {{ $slot }}
</section>