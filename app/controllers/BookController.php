<?php
class BookController {
    public function index(){
        $books = Book::all();
        include __DIR__ . '/../views/book/index.php';
    }

    public function create(){
        $authors = Author::all();
        include __DIR__ . '/../views/book/create.php';
    }

    public function store(){
    $data = [
        'title' => $_POST['title'] ?? '',
        'author_id' => $_POST['author_id'] ?? null,
        'cover' => '',
        'status' => 'disponible'
    ];

    Book::create($data);

    $_SESSION['message'] = 'Libro guardado correctamente';
    $_SESSION['message_type'] = 'success';

    // ✅ Redirección corregida
    header('Location: http://localhost/biblioteca_mvc/public/?url=book/index');
    exit;

}
    public function edit($id){
        $book = Book::find($id);
        $authors = Author::all();
        include __DIR__ . '/../views/book/edit.php';
    }

    public function update(){
    $data = [
        'title' => $_POST['title'] ?? '',
        'author_id' => $_POST['author_id'] ?? null,
        'cover' => '',
        'status' => 'disponible'
    ];

    Book::create($data);

    $_SESSION['message'] = 'Libro guardado correctamente';
    $_SESSION['message_type'] = 'success';

    // ✅ Redirección corregida
    header('Location: http://localhost/biblioteca_mvc/public/?url=book/index');
    exit;

}


    public function delete($id = null) {
    if ($id === null && isset($_GET['id'])) {
        $id = $_GET['id'];
    }

    if (!empty($id)) {
        require_once __DIR__ . '/../models/Book.php';
        $book = new Book();
        $book->delete($id);

        $_SESSION['message'] = 'Libro eliminado correctamente';
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = 'Error: ID no válido para eliminar el libro';
        $_SESSION['message_type'] = 'danger';
    }

    header('Location: http://localhost/biblioteca_mvc/public/?url=book/index');
    exit;
}


}
