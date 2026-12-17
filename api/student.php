<?php

header("Content-Type: application/json");

require_once "../config/db.php";

$id = $_GET['id'] ?? null;

if (!$id || !ctype_digit((string)$id)) {
    http_response_code(400);
    echo json_encode(["message" => "Valid student ID required"]);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method == "GET") {

    $stmt = $conn->prepare(
        "SELECT * FROM students WHERE id = ?"
    );
    $stmt->execute([$id]);

    $student = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$student) {
        http_response_code(404);
        echo json_encode(["message" => "Student not found"]);
    } else {
        echo json_encode($student);
    }

} elseif ($method == "PUT") {

    $data = json_decode(file_get_contents("php://input"), true);

    if (empty($data['name']) || empty($data['email'])) {
        http_response_code(400);
        echo json_encode(["message" => "Name and email are required"]);
        exit;
    }

    $stmt = $conn->prepare(
        "UPDATE students
         SET name=?, email=?, course=?, year=?, phone=?
         WHERE id=?"
    );

    $stmt->execute([
        $data['name'],
        $data['email'],
        $data['course'] ?? null,
        $data['year'] ?? null,
        $data['phone'] ?? null,
        $id
    ]);

    echo json_encode(["message" => "Student updated successfully"]);

} elseif ($method == "DELETE") {

    $stmt = $conn->prepare(
        "DELETE FROM students WHERE id = ?"
    );

    $stmt->execute([$id]);

    if ($stmt->rowCount() == 0) {
        http_response_code(404);
        echo json_encode(["message" => "Student not found"]);
    } else {
        echo json_encode(["message" => "Student deleted successfully"]);
    }

} else {
    http_response_code(405);
    echo json_encode(["message" => "Method not allowed"]);
}
?>