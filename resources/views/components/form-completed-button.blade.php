@props(['active' => 'Completed'])
<td>
    <a {{ $attributes->merge(['class'=>"px-2 py-1.5 bg-teal-950 text-white font-semibold hover:bg-teal-800 hover:cursor-pointer rounded-full",
        'type'=>"button"]) }}>{{ $active }}</a>

</td>