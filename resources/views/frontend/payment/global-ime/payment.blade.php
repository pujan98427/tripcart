<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1,shrink-to-fit=no" />
    <title>Checkout</title>
    <script defer="defer" src="https://minio.finpos.global/getpay-cdn/webcheckout/v5/bundle.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
</head>

<body>
    <div id="checkout"></div>
    <?php
        $sessionId = request('session_id');
        $sessionData = Session::get("global_ime_payment_options_$sessionId");
        $failUrl = $sessionData['failUrl'];
    ?>
    <script>
        document.querySelectorAll('.back-button').forEach(spanButton => {
            // Create new anchor element
            const anchorButton = document.createElement('a');
            
            // Copy attributes from span to anchor
            anchorButton.className = spanButton.className;
            anchorButton.setAttribute('tabindex', '0');
            anchorButton.href = "{{ $failUrl }}";
            
            // Copy the inner content (img and text span)
            anchorButton.innerHTML = spanButton.innerHTML;
            
            // Replace the span with the anchor
            spanButton.parentNode.replaceChild(anchorButton, spanButton);
        });
    </script>
</body>

</html>
