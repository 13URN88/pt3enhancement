<?php
 
class ProductController extends Controller {
    private $model;
 
    public function __construct() {
        $this->model = $this->model("productmodel");
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context,
        ];
    }
 
    public function index() {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $this->renderProducts(['flash' => $flash]);
    }

    public function edit($id = '') {
        $product = $id === '' ? false : $this->model->readById($id);
        if (!$product) {
            http_response_code(404);
            $this->renderProducts(['formError' => 'Product not found.']);
            return;
        }

        $this->renderProducts([
            'aproduct' => $product,
            'originalProductNum' => $product['fld_product_num'],
        ]);
    }

        public function details($id = '') {
        $product = $id === '' ? false : $this->model->readById($id);
        if (!$product) {
            http_response_code(404);
            echo 'Product not found.';
            return;
        }

        $this->view('productdetails', ['product' => $product]);
    }

    public function save() {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            header('Allow: POST');
            http_response_code(405);
            return;
        }

        $data = $_POST;
        if ($data === []) {
            $this->renderSaveError('No form data received. Try an image of 5 MB or less.', [], 400);
            return;
        }

        $uploadedImage = null;
        try {
            $uploadedImage = $this->uploadProductImage($_FILES['product_image'] ?? []);
            $data['product_image'] = $uploadedImage;

            if (($data['original_product_num'] ?? '') === '') {
                $this->model->create($data);
                $this->flash('Product created successfully.');
            } else {
                $this->model->update($data);
                $this->flash('Product updated successfully.');
            }
        } catch (InvalidArgumentException $exception) {
            $this->renderSaveError($exception->getMessage(), $data, 422);
            return;
        } catch (PDOException $exception) {
            if ($uploadedImage !== null) {
                unlink(__DIR__ . '/../images/' . $uploadedImage);
            }
            if ((int) ($exception->errorInfo[1] ?? 0) !== 1062) {
                throw $exception;
            }

            $this->renderSaveError('That Product ID already exists. Choose a unique Product ID.', $data, 409);
            return;
        }

        header('Location: ' . BASE_URL . 'productcontroller', true, 303);
    }

    private function uploadProductImage(array $file): ?string {
        $error = $file['error'] ?? UPLOAD_ERR_NO_FILE;
        if ($error === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ($error === UPLOAD_ERR_INI_SIZE || ($file['size'] ?? 0) > 5 * 1024 * 1024) {
            throw new InvalidArgumentException('Choose an image of 5 MB or less.');
        }
        if ($error !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException('The upload failed. Please select the image again.');
        }

        $temporaryFile = $file['tmp_name'];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temporaryFile);
        $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($extensions[$mime]) || (@getimagesize($temporaryFile)['mime'] ?? '') !== $mime) {
            throw new InvalidArgumentException('Please upload a valid JPG, PNG, or WebP image.');
        }

        $filename = bin2hex(random_bytes(12)) . '.' . $extensions[$mime];
        if (!@move_uploaded_file($temporaryFile, __DIR__ . '/../images/' . $filename)) {
            throw new InvalidArgumentException('Could not save the image. Please try again.');
        }

        return $filename;
    }

    private function renderSaveError(string $message, array $data, int $status): void {
        http_response_code($status);
        $this->renderProducts([
            'formError' => $message,
            'originalProductNum' => $data['original_product_num'] ?? '',
            'aproduct' => [
                'fld_product_num' => $data['product_num'] ?? '',
                'fld_product_name' => $data['product_name'] ?? '',
                'fld_product_price' => $data['product_price'] ?? '',
                'fld_product_brand' => $data['product_brand'] ?? '',
                'fld_product_warranty_period' => $data['warranty_period'] ?? '',
                'fld_product_compatibility' => $data['compatibility'] ?? '',
                'fld_product_quantity' => $data['product_quantity'] ?? '',
            ],
        ]);
    }

    public function update() {
        $this->save();
    }

    public function delete($id = '') {
        if ($id === '') {
            http_response_code(404);
            $this->renderProducts(['formError' => 'Product not found.']);
            return;
        }

        $this->model->delete($id);
        $this->flash('Product deleted successfully.', 'danger');
        header('Location: ' . BASE_URL . 'productcontroller', true, 303);
    }

    private function renderProducts($data = []) {
        $data['products'] = $this->model->readAll();
        $this->view('products', $data);
    }
}
 
?>
