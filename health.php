<?php
// Endpoint status: 200 "OK" bila DB terhubung, 503 "DB DOWN" bila tidak.
require "fuction.php";

header('Content-Type: text/plain');

if ($db_ok && mysqli_ping($conn)) {
    echo "OK";
} else {
    http_response_code(503);
    echo "DB DOWN";
}
