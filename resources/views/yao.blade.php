<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mai Yao</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/yao.css') }}">
</head>

<body>

    <div class="container" style="margin-top: 100px;">
        <div class="catalog-box">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>Medicine Catalog</h2>

                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#cartModal">
                    <i class="bi bi-cart3"></i> Cart (<span id="cart-count">0</span>)
                </button>
            </div>

            <div class="row" id="product-list"></div>
        </div>
    </div>

    <div class="modal fade" id="cartModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Your Cart</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <ul class="list-group mb-3" id="cart-items"></ul>
                    <h5>Total: $ <span id="cart-total">0</span></h5>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button class="btn btn-success" onclick="saveOrder()">Pay Now</button>
                </div>
            </div>
        </div>
    </div>

     <script>
        window.catalogUsername = "{{ $username ?? 'Guest' }}";
        window.catalogImages = {
            goodb: "{{ asset('foto/goodb.jpg') }}",
            wkai: "{{ asset('foto/wkai.jpg') }}",
            huh: "{{ asset('foto/huh.jpg') }}",
            kaister: "{{ asset('foto/kaister.jpg') }}",
            chipster: "{{ asset('foto/chipster.jpg') }}",
            dont: "{{ asset('foto/dont.jpg') }}"
        };
    </script>

     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

     <script src="{{ asset('js/yao.js') }}"></script>

</body>
</html>
