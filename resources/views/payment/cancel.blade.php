<script>
  var payment = @json($payment);

  window.opener.postMessage({
    paymentStatus: 'cancel',
    paymentId: payment.id
  });

  top.close();
</script>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ config('app.name') }}</title>
</head>

<body>
<div class="grid place-items-center  h-screen">
    <div>
        <h1>Payment message.</h1>
    </div>
</div>
</body>

</html>
