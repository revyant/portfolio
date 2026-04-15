<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Your Name | Web Designer & Developer' }}</title>
    <meta name="description" content="Modern web design and development services for businesses that want a strong online presence, more trust, and more enquiries.">

    @vite(['resources/css/app.css'])
</head>
<body>
<div class="global-bg"></div>

@yield('content')
</body>
</html>
