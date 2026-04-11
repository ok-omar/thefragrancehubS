<?php

function setApiHeaders() {
    header('Content-Type: application/json; charset=UTF-8');
}

function jsonResponse($statusCode, array $payload) {
    http_response_code($statusCode);
    setApiHeaders();
    echo json_encode($payload, JSON_UNESCAPED_SLASHES);
    exit;
}

function jsonSuccess($data = null, $message = null, $pagination = null) {
    $payload = [
        'status' => 'success',
        'data' => $data,
    ];

    if ($message !== null) {
        $payload['message'] = $message;
    }

    if ($pagination !== null) {
        $payload['pagination'] = $pagination;
    }

    jsonResponse(200, $payload);
}

function jsonError($statusCode, $message) {
    jsonResponse($statusCode, [
        'status' => 'error',
        'message' => $message,
    ]);
}
