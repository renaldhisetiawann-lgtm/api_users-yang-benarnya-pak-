<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $user;

    public function __construct($conn) {
        $this->user = new User($conn);
    }

    public function handleRequest() {
        $method = $_SERVER['REQUEST_METHOD'];

        switch ($method) {
            case 'GET':
                echo json_encode($this->user->getAll());
                break;

            case 'POST':
                $data = json_decode(file_get_contents("php://input"), true);
                echo json_encode($this->user->create(
                    $data['name'] ?? '',
                    $data['email'] ?? '',
                    $data['password'] ?? ''
                ));
                break;

            case 'PUT':
                $data = json_decode(file_get_contents("php://input"), true);
                echo json_encode($this->user->update(
                    $data['id'] ?? '',
                    $data['name'] ?? '',
                    $data['email'] ?? '',
                    $data['password'] ?? null
                ));
                break;

            case 'DELETE':
                $data = json_decode(file_get_contents("php://input"), true);
                echo json_encode($this->user->delete($data['id'] ?? ''));
                break;

            default:
                echo json_encode(["status" => "error", "message" => "Metode tidak dikenali"]);
                break;
        }
    }
}
?>
