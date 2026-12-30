<?php

require_once __DIR__ . '/../core/turnstile.php';

class AuthController extends Controller
{
    public function index()
    {
        $this->view('login');
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . 'authcontroller', true, 303);
            exit;
        }

        if (!$this->verifyTurnstile($_POST['cf-turnstile-response'] ?? '')) {
            $this->view('login', ['error' => 'CAPTCHA verification failed. Please try again.']);
            return;
        }

        $staffNum = $_POST['staff_num'] ?? '';
        $password = $_POST['password'] ?? '';
        $staff = is_string($staffNum) && trim($staffNum) !== ''
            ? $this->model('staffmodel')->readById(trim($staffNum))
            : false;
        $storedHash = $staff['fld_staff_password'] ?? null;

        if (!is_string($storedHash) || !is_string($password) ||
            !hash_equals($storedHash, md5($password))) {
            $this->view('login', ['error' => 'Incorrect Staff ID or password.']);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['staff'] = [
            'id' => $staff['fld_staff_num'],
            'name' => $staff['fld_staff_name'],
            'email' => $staff['fld_staff_email'],
            'role' => $staff['fld_staff_role'],
        ];
        $_SESSION['logout_token'] = bin2hex(random_bytes(32));

        $destination = $_SESSION['staff']['role'] === 'admin'
            ? BASE_URL
            : BASE_URL . 'productcontroller';

        header('Location: ' . $destination, true, 303);
        exit;
    }

    private function verifyTurnstile($token)
    {
        if (!is_string($token) || $token === '' || strlen($token) > 2048) {
            return false;
        }

        $request = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
        curl_setopt_array($request, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query([
                'secret' => TURNSTILE_SECRET,
                'response' => $token,
            ]),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
        ]);

        $body = curl_exec($request);
        if ($body === false || curl_getinfo($request, CURLINFO_HTTP_CODE) !== 200) {
            return false;
        }

        $result = json_decode($body, true);

        return ($result['success'] ?? false) === true
            && ($result['action'] ?? '') === 'login'
            && ($result['hostname'] ?? '') === TURNSTILE_HOSTNAME;
    }

    public function logout()
{
    $token = $_POST['token'] ?? '';
    $expectedToken = $_SESSION['logout_token'] ?? '';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || $expectedToken === '' ||
        !is_string($token) || !hash_equals($expectedToken, $token)) {
        http_response_code(403);
        return;
    }

    $_SESSION = [];
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', time() - 3600, $cookie['path'],
        $cookie['domain'], $cookie['secure'], $cookie['httponly']);
    session_destroy();

    header('Location: ' . BASE_URL . 'authcontroller', true, 303);
    exit;
}
}
