<?php

header("Content-Type: application/json");

require_once "../config/db.php";

$method = $_SERVER['REQUEST_METHOD'];

if ($method == "GET") {

    $stmt = $conn->query("SELECT * FROM students");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($students);

} elseif ($method == "POST") {

    $data = json_decode(file_get_contents("php://input"), true);

    if (
        empty($data['roll_no']) ||
        empty($data['name']) ||
        empty($data['email'])
    ) {
        http_response_code(400);
        echo json_encode(["message" => "Roll number, name and email are required"]);
        exit;
    }

    $sql = "INSERT INTO students
    (roll_no, name, email, course, year, phone)
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->execute([
        $data['roll_no'],
        $data['name'],
        $data['email'],
        $data['course'] ?? null,
        $data['year'] ?? null,
        $data['phone'] ?? null
    ]);

    http_response_code(201);

    echo json_encode([
        "message" => "Student added successfully",
        "id" => $conn->lastInsertId()
    ]);

} else {
    http_response_code(405);
    echo json_encode(["message" => "Method not allowed"]);
}
?>