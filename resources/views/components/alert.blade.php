@props(['type' => 'success'])

@if(session($type))
    <div class="alert alert-{{ $type }} mb-4 rounded border border-[#c8e6d0] bg-[#e6f4ea] px-3.5 py-2.5 text-[#137333]">
        {{ session($type) }}
    </div>
@endif
