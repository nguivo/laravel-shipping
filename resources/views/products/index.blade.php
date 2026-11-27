<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Products Index</title>
</head>
<body style="background-color: #aaa;">
    <h1>Product Listings</h1>
    {{-- Loop through eahc product and display detials --}}

    @foreach ($products as $product)
        <div style="border: 1px solid #ccc; padding: 15px; margin-bottom: 15px;">
            {{ $product['name'] }} (ID: {{ $product['id'] }}) <br>
            Price: ${{ number_format($product['price'], 2) }} <br><br>
            <b>Features:</b> <br>
            @foreach($product['features'] as $key => $value)
                {{ $key }}: {{ $value }} <br>
            @endforeach
            <br>
            <b>Images:</b> <br>
            @foreach($product['images'] as $view => $filename)
                {{ ucfirst($view) }} View: <img src="/images/{{ $filename }}" alt="{{ $product['name'] }} {{ $view }}" width="100">
                <br>
            @endforeach
        </div>
    @endforeach
</body>
</html>
