<?php
class Book {
    public static function all(){
        $stmt = db()->query('SELECT b.*, a.name as author_name FROM book b LEFT JOIN author a ON b.author_id=a.id ORDER BY b.id DESC');
        return $stmt->fetchAll();
    }
    public static function find($id){
        $stmt = db()->prepare('SELECT * FROM book WHERE id=?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public static function create($data){
        $stmt = db()->prepare('INSERT INTO book (title, author_id, cover, status) VALUES (?, ?, ?, ?)');
        $stmt->execute([$data['title'], $data['author_id'] ?: null, $data['cover'] ?? '', $data['status'] ?? 'disponible']);
        return db()->lastInsertId();
    }
    public static function update($id,$data){
        $stmt = db()->prepare('UPDATE book SET title=?, author_id=?, cover=?, status=? WHERE id=?');
        return $stmt->execute([$data['title'], $data['author_id'] ?: null, $data['cover'] ?? '', $data['status'] ?? 'disponible', $id]);
    }
    public static function delete($id){
        $stmt = db()->prepare('DELETE FROM book WHERE id=?');
        return $stmt->execute([$id]);
    }
}
