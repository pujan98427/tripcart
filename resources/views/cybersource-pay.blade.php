<?php
$sessionId = request('session_id');
$payload = session($sessionId);
$url = Config::get('travel-sass.cybersource_checkout_url', 'https://testsecureacceptance.cybersource.com/pay');
?>
<form id="payment_confirmation" action="{{ $url }}" method="post">
    <?php
    foreach ($payload as $name => $value) {
        echo "<input type=\"hidden\" id=\"" . $name . "\" name=\"" . $name . "\" value=\"" . $value . "\"/>\n";
    }
    ?>
    <input type="submit" id="submitButton" value="Confirm " style="display: none" />
</form>

<script type="text/javascript">
    window.onload = function() {
        document.getElementById('payment_confirmation').submit();
    };
</script>
