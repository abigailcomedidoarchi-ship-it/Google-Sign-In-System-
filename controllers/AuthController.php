<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../vendor/autoload.php';


class AuthController {

    private $userModel;

    public function __construct($conn) {
        $this->userModel = new User($conn);
    }

    public function register($email, $password, $csrf) {

        if ($csrf !== $_SESSION['csrf_token']) {
            return "Invalid CSRF token.";
        }

        return $this->userModel->register($email, $password);
    }

    public function verify($code) {
        return $this->userModel->verify($code);
    }

    public function login($email, $password, $csrf) {

        if ($csrf !== $_SESSION['csrf_token']) {
            return "Invalid CSRF token.";
        }

        $result = $this->userModel->login($email, $password);

        if (is_array($result)) {
            session_regenerate_id(true);
            $_SESSION['user'] = $result['email'];
            header("Location: index.php?action=home");
            exit();
        }

        return $result;
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?action=login");
        exit();
    }

    /* GOOGLE LOGIN */

    public function googleLogin()
    {
        $config = require __DIR__ . '/../config/google.php';

        $client = new \Google\Client();
        $client->setClientId($config['client_id']);
        $client->setClientSecret($config['client_secret']);
        $client->setRedirectUri($config['redirect_uri']);
        $client->addScope("email");
        $client->addScope("profile");

        $authUrl = $client->createAuthUrl();
        header("Location: " . $authUrl);
        exit();
    }

    public function googleCallback()
    {
        $config = require __DIR__ . '/../config/google.php';

        $client = new Google_Client();
        $client->setClientId($config['client_id']);
        $client->setClientSecret($config['client_secret']);
        $client->setRedirectUri($config['redirect_uri']);

        if (!isset($_GET['code'])) {
            header("Location: index.php?action=login");
            exit();
        }

        $token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

        if (isset($token['error'])) {
            die("Google Authentication failed.");
        }

        $client->setAccessToken($token);
        $oauth = new \Google\Service\Oauth2($client);
        $googleUser = $oauth->userinfo->get();

        $email = $googleUser->email;

        $existingUser = $this->userModel->findByEmail($email);

        if (!$existingUser) {
            $this->userModel->registerGoogleUser($email);
        }

        session_regenerate_id(true);
        $_SESSION['user'] = $email;

        header("Location: index.php?action=home");
        exit();
    }
}