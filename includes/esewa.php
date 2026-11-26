<?php

function esewa_generate_signature(string $message): string
{
    $hash = hash_hmac('sha256', $message, ESEWA_SECRET_KEY, true);
    return base64_encode($hash);
}

function esewa_build_payment(array $order): array
{
    $amount = (float) $order['total_amount'];
    $tax = 0;
    $service = 0;
    $delivery = 0;
    $total = $amount + $tax + $service + $delivery;

    $fields = [
        'amount' => number_format($amount, 2, '.', ''),
        'tax_amount' => number_format($tax, 2, '.', ''),
        'total_amount' => number_format($total, 2, '.', ''),
        'transaction_uuid' => $order['transaction_uuid'],
        'product_code' => ESEWA_MERCHANT_ID,
        'product_service_charge' => number_format($service, 2, '.', ''),
        'product_delivery_charge' => number_format($delivery, 2, '.', ''),
        'success_url' => url('customer/esewa_success.php'),
        'failure_url' => url('customer/esewa_failure.php'),
        'signed_field_names' => 'total_amount,transaction_uuid,product_code',
    ];

    $signedMessage = sprintf(
        'total_amount=%s,transaction_uuid=%s,product_code=%s',
        $fields['total_amount'],
        $fields['transaction_uuid'],
        $fields['product_code']
    );

    $fields['signature'] = esewa_generate_signature($signedMessage);

    return $fields;
}

function esewa_verify_response(string $encodedData): ?array
{
    $decoded = base64_decode($encodedData, true);
    if ($decoded === false) {
        return null;
    }

    $data = json_decode($decoded, true);
    if (!is_array($data) || empty($data['signature']) || empty($data['signed_field_names'])) {
        return null;
    }

    $fieldNames = explode(',', $data['signed_field_names']);
    $parts = [];

    foreach ($fieldNames as $name) {
        $name = trim($name);
        if (!array_key_exists($name, $data)) {
            return null;
        }
        $parts[] = $name . '=' . $data[$name];
    }

    $message = implode(',', $parts);
    $expected = esewa_generate_signature($message);

    if (!hash_equals($expected, $data['signature'])) {
        return null;
    }

    return $data;
}

function esewa_check_status(string $transactionUuid, float $totalAmount): ?array
{
    $query = http_build_query([
        'product_code' => ESEWA_MERCHANT_ID,
        'total_amount' => number_format($totalAmount, 2, '.', ''),
        'transaction_uuid' => $transactionUuid,
    ]);

    $url = ESEWA_STATUS_URL . '?' . $query;

    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'timeout' => 15,
        ],
    ]);

    $response = @file_get_contents($url, false, $context);
    if ($response === false) {
        return null;
    }

    $data = json_decode($response, true);
    return is_array($data) ? $data : null;
}
