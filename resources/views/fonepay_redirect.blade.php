<!DOCTYPE html>
<html>
<head>
    <title>Redirecting to Fonepay</title>
</head>
<body>
    <form id="fonepay-form" method="GET" action="{{ $paymentUrl }}">
        @foreach($paymentData as $key => $value)
            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
        @endforeach
    </form>
    
    <script>
        document.getElementById('fonepay-form').submit();
    </script>
    
    <div style="text-align: center; margin-top: 50px;">
        <h2>Redirecting to Fonepay Payment Gateway...</h2>
        <p>Please wait while we redirect you to the secure payment page.</p>
    </div>
</body>
</html>