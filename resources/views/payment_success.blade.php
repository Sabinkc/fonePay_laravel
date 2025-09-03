<!DOCTYPE html>
<html>
<head>
    <title>Payment Successful</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-success text-white">
                        <h3 class="card-title">Payment Successful</h3>
                    </div>
                    <div class="card-body">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        
                        @if(session('transaction_id'))
                            <p><strong>Transaction ID:</strong> {{ session('transaction_id') }}</p>
                        @endif
                        
                        @if(session('amount_paid'))
                            <p><strong>Amount Paid:</strong> NPR {{ session('amount_paid') }}</p>
                        @endif
                        
                        <a href="/payment" class="btn btn-primary">Make Another Payment</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>