<?php
class Loan {
    public static function all(){
        $stmt = db()->query('SELECT l.*, b.title as book_title, u.name as user_name FROM loan l JOIN book b ON l.book_id=b.id JOIN user_lector u ON l.user_id=u.id ORDER BY l.id DESC');
        return $stmt->fetchAll();
    }
    public static function create($data){
    $stmt = db()->prepare('
        INSERT INTO loan (book_id, user_id, start_date, due_date, state, image)
        VALUES (?, ?, ?, ?, ?, ?)
    ');
    $stmt->execute([
        $data['book_id'],
        $data['user_id'],
        $data['start_date'],
        $data['due_date'] ?? null,
        $data['state'] ?? 'prestado',
        $data['image'] ?? null
    ]);

    // actualizar estado del libro
    $stmt2 = db()->prepare('UPDATE book SET status=? WHERE id=?');
    $stmt2->execute(['prestado', $data['book_id']]);

    return db()->lastInsertId();
}

    public static function markReturned($id, $return_date = null){
        $stmt = db()->prepare('SELECT * FROM loan WHERE id=?');
        $stmt->execute([$id]);
        $loan = $stmt->fetch();
        if (!$loan) return false;
        $rd = $return_date ?? date('Y-m-d');
        $u = db()->prepare('UPDATE loan SET return_date=?, state=? WHERE id=?');
        $u->execute([$rd,'devuelto',$id]);
        $u2 = db()->prepare('UPDATE book SET status=? WHERE id=?');
        $u2->execute(['disponible',$loan['book_id']]);
        return true;
    }
}
