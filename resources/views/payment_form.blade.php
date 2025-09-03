<!DOCTYPE html>
<html>
<head>
    <title>Fonepay Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title">Make Payment with Fonepay</h3>
                    </div>
                    <div class="card-body">
                        <form action="/payment/fonepay" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="amount" class="form-label">Amount (NPR)</label>
                                <input type="number" class="form-control" id="amount" name="amount" value="100" required>
                            </div>
                            <div class="mb-3">
                                <label for="product_reference" class="form-label">Product Reference</label>
                                <input type="text" class="form-control" id="product_reference" name="product_reference" value="ORDER{{ time() }}" required>
                            </div>
                            <div class="mb-3">
                                <label for="payment_info" class="form-label">Payment Information</label>
                                <input type="text" class="form-control" id="payment_info" name="payment_info" value="Payment for Order #123" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Pay with Fonepay</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>