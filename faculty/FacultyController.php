<?php
require_once __DIR__ . '/FacultyModel.php';

class FacultyController {
    private $model;

    public function __construct() {
        $this->model = new FacultyModel();
    }

    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Basic Input Validation
            $data = [
                'first_name' => trim($_POST['first_name']),
                'middle_name' => trim($_POST['middle_name']),
                'last_name' => trim($_POST['last_name']),
                'age' => filter_var($_POST['age'], FILTER_VALIDATE_INT),
                'gender' => trim($_POST['gender']),
                'address' => trim($_POST['address']),
                'position' => trim($_POST['position']),
                'salary' => filter_var($_POST['salary'], FILTER_VALIDATE_FLOAT)
            ];

            if (isset($_POST['id']) && !empty($_POST['id'])) {
                $this->model->update($_POST['id'], $data);
            } else {
                $this->model->create($data);
            }
            
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        }

        if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
            $this->model->delete($_GET['id']);
            
            header("Location: " . $_SERVER['PHP_SELF']);
            exit();
        }
    }

    public function getFacultyList() {
        return $this->model->getAll();
    }

    public function getFaculty($id) {
        return $this->model->getById($id);
    }
}
?>