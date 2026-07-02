<?php

function jsonSuccess($data = null, $extra = []) {
    echo json_encode(array_merge(
        ["success" => true, "data" => $data],
        $extra
    ));
    exit;
}

function jsonError($message, $statusCode = 400) {
    http_response_code($statusCode);

    echo json_encode([
        "success" => false,
        "message" => $message
    ]);

    exit;
}

function readJsonInput() {
    return json_decode(file_get_contents("php://input"), true) ?? [];
}
