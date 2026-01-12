<?php
class User {
    public function register($data) {
        $_SESSION['user_db'] = $data;
    }
    public function login($user, $pass) {
        if (isset($_SESSION['user_db']) && $_SESSION['user_db']['username'] === $user && $_SESSION['user_db']['password'] === $pass) {
            $_SESSION['active_user'] = $_SESSION['user_db'];
            return true;
        }
        return false;
    }
    public function update($name, $course, $year, $contact) {
        $_SESSION['user_db']['name'] = $name;
        $_SESSION['user_db']['course'] = $course;
        $_SESSION['user_db']['year'] = $year;
        $_SESSION['user_db']['contact'] = $contact;
        $_SESSION['active_user'] = $_SESSION['user_db'];
    }
    public function logout() {
        session_unset();
        session_destroy();
    }
}
