<?php
 
class OrderDetailController extends Controller {
    private $detailModel;
    private $orderModel;
    private $productModel;
 
    public function __construct() {
        $this->detailModel  = $this->model("orderdetailmodel");
        $this->orderModel   = $this->model("ordermodel");
        $this->productModel = $this->model("productmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function flash($message, $context = 'success') {
        $_SESSION['order_detail_flash'] = [
            'message' => $message,
            'context' => $context,
        ];
    }
 
    public function index($orderNum = null) {
        if ($orderNum === null || $orderNum === '') {
            exit;
        }
 
        $order = $this->orderModel->readById($orderNum);
        if (!$order) {
            exit;
        }
        $flash = $_SESSION['order_detail_flash'] ?? null;
        unset($_SESSION['order_detail_flash']);
        $this->view("orderdetails", [
            "order"    => $order,
            "details"  => $this->detailModel->readByOrder($orderNum),
            "products" => $this->productModel->readAll(),
            "flash"    => $flash,
        ]);
    }
 
    public function save() {
        $data = $_POST;
        $orderNum = $data['order_num'] ?? '';
        if ($orderNum === '') {
            http_response_code(400);
            echo "Order number is required.";
            return;
        }

        $this->detailModel->create($data);
        $this->flash('Order detail created successfully.', 'success');
 
        $this->index($orderNum);
    }
 
    public function edit($id) {
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            exit;
        }
 
        $this->view("orderdetails", [
            "order"    => $this->orderModel->readById($detail['fld_order_num']),
            "details"  => $this->detailModel->readByOrder($detail['fld_order_num']),
            "products" => $this->productModel->readAll(),
            "adetail"  => $detail
        ]);
    }
 
    public function update() {
        $data = $_POST;
        $orderNum = $data['order_num'] ?? '';
        if ($orderNum === '') {
            http_response_code(400);
            echo "Order number is required.";
            return;
        }

        $this->detailModel->update($data);
        $this->flash('Order detail updated successfully.', 'success');
 
        $this->index($orderNum);
    }
 
    public function delete($id) {
        $detail = $this->detailModel->readById($id);
        if (!$detail) {
            exit;
        }
        $orderNum = $detail['fld_order_num'];
        $this->detailModel->delete($id);
        $this->flash('Order detail deleted successfully.', 'danger');
 
        $this->index($orderNum);
    }
}
 
?>
