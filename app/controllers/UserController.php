<?php
class UserController {

    public function index() {
        $users = User::all();
        include __DIR__ . '/../views/user/index.php';
    }

    public function create() {
        include __DIR__ . '/../views/user/create.php';
    }

    public function store() {
        $data = [
            'name' => $_POST['name'] ?? '',
            'email' => $_POST['email'] ?? '',
            'phone' => $_POST['phone'] ?? ''
        ];

        User::create($data);

        $_SESSION['message'] = "Usuario guardado correctamente";
        $_SESSION['message_type'] = "success";
        header("Location: http://localhost/biblioteca_mvc/public/?url=user/index");
        exit;

    }

    public function edit($id) {
        $user = User::find($id);
        include __DIR__ . '/../views/user/edit.php';
    }

    public function update($id) {
        $data = [
            'name' => $_POST['name'] ?? '',
            'email' => $_POST['email'] ?? '',
            'phone' => $_POST['phone'] ?? ''
        ];

        User::update($id, $data);

        $_SESSION['message'] = "Usuario actualizado correctamente";
        $_SESSION['message_type'] = "success";
        header("Location: http://localhost/biblioteca_mvc/public/?url=user/index");
        exit;

    }

    public function delete($id) {
        User::delete($id);
        $_SESSION['message'] = "Usuario eliminado correctamente";
        $_SESSION['message_type'] = "danger";
        header("Location: http://localhost/biblioteca_mvc/public/?url=user/index");
        exit;
    }
}
