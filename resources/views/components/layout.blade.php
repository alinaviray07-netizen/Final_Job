<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job List</title>
</head>
<body>

    <nav style="background:#eee; padding:10px;">
        @if(isset($links))
            @foreach($links as $link)
                <x-nav-link :href="$link['url']">
                    {{ $link['label'] }}
                </x-nav-link>
            @endforeach
        @else
          
            <a href="/" style="margin-right:10px;">Home</a>
            <a href="/contact" style="margin-right:10px;">Contact</a>
            <a href="/services" style="margin-right:10px;">Services</a>
            <a href="/jobs">Jobs</a>
        @endif
    </nav>


    {{ $slot }}

</body>
</html>