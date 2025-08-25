<?php
if (function_exists('curl_version')) {
    echo "¡La extensión cURL está habilitada! 😊";
    print_r(curl_version());
} else {
    echo "🚨 La extensión cURL NO está habilitada. 🚨";
}
?>