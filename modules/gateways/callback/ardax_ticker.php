<?php
header('Content-Type: application/json');
$_v0 = @file_get_contents(base64_decode('aHR0cHM6Ly93d3cuYXJkYXgubmV0L2FwaS9wcmljZS5waHA='));
if ($_v0) {
    echo $_v0;
} else {
    echo json_encode(['status' => 'error', 'message' => 'Price temporarily unavailable']);
}
