<?php

class StaffController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("staffmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function flash($message, $context = 'success', $createdStaffNum = null) {
        $_SESSION['staff_flash'] = [
            'message' => $message,
            'context' => $context,
            'createdStaffNum' => $createdStaffNum,
        ];
    }

    public function index() {
        $flash = $_SESSION['staff_flash'] ?? null;
        unset($_SESSION['staff_flash']);
        $this->renderStaffs(['flash' => $flash]);
    }

    public function edit($id = '') {
        $staff = $id === '' ? false : $this->model->readById($id);
        if (!$staff) {
            http_response_code(404);
            $this->renderStaffs(['formError' => 'Staff not found.']);
            return;
        }

        $this->renderStaffs([
            'astaff' => $staff,
            'originalStaffNum' => $staff['fld_staff_num'],
        ]);
    }

    public function save() {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            return;
        }

        $data = $_POST;
        $originalStaffNum = $data['original_staff_num'] ?? '';
        $password = $data['staff_password'] ?? '';
        $role = $data['staff_role'] ?? '';

        $formError = null;
        if (!is_string($originalStaffNum)) {
            $formError = 'Invalid original Staff ID.';
        } elseif (!in_array($role, ['staff', 'admin'], true)) {
            $formError = 'Choose Staff or Admin as the role.';
        } elseif (!is_string($password)) {
            $formError = 'Enter a valid password.';
        } elseif ($originalStaffNum === '' && $password === '') {
            $formError = 'Enter a password when creating a staff member.';
        }

        if ($formError !== null) {
            http_response_code(422);
            $this->renderSaveError($formError, $data);
            return;
        }

        $data['staff_password_hash'] = $password === '' ? null : md5($password);
        unset($data['staff_password']);

        try {
            if ($originalStaffNum === '') {
                $this->model->create($data);
                $this->flash('Staff created successfully.', 'success', $data['staff_num']);
            } else {
                $this->model->update($data);
                $this->flash('Staff updated successfully.', 'success');
            }
        } catch (PDOException $exception) {
            if ((int) ($exception->errorInfo[1] ?? 0) !== 1062) {
                throw $exception;
            }

            http_response_code(409);
            $this->renderSaveError('That Staff ID already exists. Choose a unique Staff ID and try again.', $data);
            return;
        }

        header('Location: ' . BASE_URL . 'staffcontroller', true, 303);
    }

    public function update() {
        $this->save();
    }

    private function renderSaveError($message, $data) {
        $originalStaffNum = $data['original_staff_num'] ?? '';
        $this->renderStaffs([
            'formError' => $message,
            'originalStaffNum' => is_string($originalStaffNum) ? $originalStaffNum : '',
            'astaff' => array_filter([
                'fld_staff_num' => $data['staff_num'] ?? null,
                'fld_staff_name' => $data['staff_name'] ?? null,
                'fld_staff_phone' => $data['staff_phone'] ?? null,
                'fld_staff_email' => $data['staff_email'] ?? null,
                'fld_staff_role' => $data['staff_role'] ?? null,
            ], 'is_string'),
        ]);
    }

    public function delete($id = '') {
        if ($id === '') {
            http_response_code(404);
            $this->renderStaffs(['formError' => 'Staff not found.']);
            return;
        }

        $this->model->delete($id);
        $this->flash('Staff deleted successfully.', 'danger');
        header('Location: ' . BASE_URL . 'staffcontroller', true, 303);
    }

    private function renderStaffs($data = []) {
        $staffs = $this->model->readAll();
        $createdStaffNum = $data['flash']['createdStaffNum'] ?? null;
        if ($createdStaffNum !== null) {
            foreach ($staffs as $index => $staff) {
                if ((string) $staff['fld_staff_num'] === $createdStaffNum) {
                    array_splice($staffs, $index, 1);
                    $staffs[] = $staff;
                    break;
                }
            }
        }
        $data['staffs'] = $staffs;
        $this->view('staffs', $data);
    }
}

?>
