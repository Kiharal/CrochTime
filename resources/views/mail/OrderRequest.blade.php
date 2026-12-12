    @php
    $isUrl = filter_var($item->image_path, FILTER_VALIDATE_URL);
    $path = $isUrl ? null : Storage::disk('public')->path($item->image_path);
    @endphp
    <p>Congratulations! You have successfully made a request for the item {{ $item->item_name }}</p>
    <p>
        shown below
        <span>
            @if($isUrl)
                <img src="{{ $item->image_path }}" width="200">
            @else
                <img src="{{ $message->embedData(file_get_contents($path), basename($path), mime_content_type($path)) }}" width="300">
            @endif
        
        </span>
        This item may be between Ksh.{{ $item->category->min_price }} and Ksh.{{ $item->category->max_price }}.
        We will notify you as soon as the product has been accurately priced. Thank you for shopping with us!
    </p>