<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include "db.php";

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case "GET":
        if(isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $result = $conn->query("SELECT * FROM students WHERE id=$id");
            echo json_encode($result->fetch_assoc());
        } else {
            $result = $conn->query("SELECT * FROM students");
            $students = [];
            while($row = $result->fetch_assoc()) {
                $students[] = $row;
            }
            echo json_encode($students);
        }
        break;

    case "POST":
        $data = json_decode(file_get_contents("php://input"), true);
        $name = $data['name'];
        $dob = $data['date_of_birth'];
        $class = $data['intake_class'];
        $dept = $data['department_id'];

        $sql = "INSERT INTO students (name, date_of_birth, intake_class, department_id)
                VALUES ('$name','$dob','$class','$dept')";
        if ($conn->query($sql)) {
            echo json_encode(["message" => "Student added successfully"]);
        } else {
            echo json_encode(["error" => $conn->error]);
        }
        break;

    case "PUT":
        $data = json_decode(file_get_contents("php://input"), true);
        $id = $data['id'];
        $name = $data['name'];
        $dob = $data['date_of_birth'];
        $class = $data['intake_class'];
        $dept = $data['department_id'];

        $sql = "UPDATE students SET name='$name', date_of_birth='$dob',
                intake_class='$class', department_id='$dept' WHERE id=$id";
        if ($conn->query($sql)) {
            echo json_encode(["message" => "Student updated successfully"]);
        } else {
            echo json_encode(["error" => $conn->error]);
        }
        break;

    case "DELETE":
        if(isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $sql = "DELETE FROM students WHERE id=$id";
            if ($conn->query($sql)) {
                echo json_encode(["message" => "Student deleted successfully"]);
            } else {
                echo json_encode(["error" => $conn->error]);
            }
        } else {
            echo json_encode(["error" => "No student ID provided"]);
        }
        break;
}
?>
