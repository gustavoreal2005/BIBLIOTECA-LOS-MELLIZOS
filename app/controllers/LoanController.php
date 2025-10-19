<?php
class LoanController {

    public function index() {
        $loans = Loan::all();
        include __DIR__ . '/../views/loan/index.php';
    }

    public function create() {
        $books = Book::all();
        $users = User::all();
        include __DIR__ . '/../views/loan/create.php';
    }

    public function store() {
        // Recoge los datos del formulario
        $data = [
            'book_id' => $_POST['book_id'] ?? null,
            'user_id' => $_POST['user_id'] ?? null,
            'start_date' => $_POST['start_date'] ?? date('Y-m-d'),
            'due_date' => $_POST['due_date'] ?? null,
            'state' => 'prestado'
        ];

        // Valida datos mínimos
        if (empty($data['book_id']) || empty($data['user_id'])) {
            $_SESSION['message'] = 'Debe seleccionar libro y usuario.';
            $_SESSION['message_type'] = 'danger';
            header('Location: http://localhost/biblioteca_mvc/public/?url=loan/create');
            exit;
        }

        // Guarda en la base de datos
        Loan::create($data);

        // Mensaje de éxito
        $_SESSION['message'] = 'Préstamo registrado correctamente';
        $_SESSION['message_type'] = 'success';

        // ✅ Redirección corregida
        header('Location: http://localhost/biblioteca_mvc/public/?url=loan/index');
        exit;
    }

    public function returnLoan($id) {
        Loan::markReturned($id);
        $_SESSION['message'] = 'Préstamo marcado como devuelto';
        $_SESSION['message_type'] = 'info';

        // ✅ Redirección corregida
        header('Location: http://localhost/biblioteca_mvc/public/?url=loan/index');
        exit;
    }
}
