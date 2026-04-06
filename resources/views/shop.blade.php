<!DOCTYPE html>
<html>
<head>
    <title>Mac_ufo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2>Products</h2>
    <div class="row">
        @foreach($products as $product)
            <div class="col-md-3">
                <div class="card">
                    <img src="{{ $product->image }}" class="card-img-top">
                    <div class="card-body">
                        <h5>{{ $product->name }}</h5>
                        <p>{{ $product->price }} EGP</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

</body>
</html>