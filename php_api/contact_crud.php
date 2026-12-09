<?php
include 'condb.php';
header("Content-Type: application/json; charset=UTF-8");

try {
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === "GET") {
        $stmt = $conn->prepare("SELECT * FROM contacts ORDER BY contact_id DESC");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(["success" => true, "data" => $result]);
    }

    elseif ($method === "POST") {
        $contentType = $_SERVER["CONTENT_TYPE"] ?? '';
        if (stripos($contentType, "application/json") !== false) {
            $data = json_decode(file_get_contents("php://input"), true);
        } else {
            $data = $_POST;
        }

        if (empty($data["subject"]) || empty($data["detail"]) || empty($data["fullname"]) || empty($data["email"])) {
            echo json_encode(["success" => false, "message" => "กรุณากรอกข้อมูลให้ครบ"]);
            exit;
        }

        $stmt = $conn->prepare("INSERT INTO contacts (subject, detail, fullname, email)
                                VALUES (:subject, :detail, :fullname, :email)");
        $stmt->execute([
            ":subject" => $data["subject"],
            ":detail" => $data["detail"],
            ":fullname" => $data["fullname"],
            ":email" => $data["email"]
        ]);

        if ($stmt->rowCount() === 1) {
            echo json_encode(["success" => true, "message" => "เพิ่มข้อมูลติดต่อเรียบร้อย"]);
        } else {
            echo json_encode(["success" => false, "message" => "ไม่สามารถเพิ่มข้อมูลติดต่อได้"]);
        }
    }

    elseif ($method === "PUT") {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data["contact_id"])) {
            echo json_encode(["success" => false, "message" => "ไม่พบค่า contact_id"]);
            exit;
        }

        $stmt = $conn->prepare("UPDATE contacts
                                SET subject = :subject,
                                    detail = :detail,
                                    fullname = :fullname,
                                    email = :email
                                WHERE contact_id = :id");
        $success = $stmt->execute([
            ":subject" => $data["subject"],
            ":detail" => $data["detail"],
            ":fullname" => $data["fullname"],
            ":email" => $data["email"],
            ":id" => intval($data["contact_id"])
        ]);

        if ($success) {
            echo json_encode(["success" => true, "message" => "แก้ไขข้อมูลเรียบร้อย"]);
        } else {
            echo json_encode(["success" => false, "message" => "ไม่สามารถแก้ไขข้อมูลได้"]);
        }
    }

    elseif ($method === "DELETE") {
        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data["contact_id"])) {
            echo json_encode(["success" => false, "message" => "ไม่พบค่า contact_id"]);
            exit;
        }

        $stmt = $conn->prepare("DELETE FROM contacts WHERE contact_id = :id");
        $stmt->bindParam(":id", $data["contact_id"], PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "ลบข้อมูลเรียบร้อย"]);
        } else {
            echo json_encode(["success" => false, "message" => "ไม่สามารถลบข้อมูลได้"]);
        }
    }

    else {
        echo json_encode(["success" => false, "message" => "Method ไม่ถูกต้อง"]);
    }

} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>
