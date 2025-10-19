<?php
class Author {
    public static function all() {
        $stmt = db()->query('SELECT * FROM author');
        return $stmt->fetchAll();
    }
    public static function find($id){
        $stmt = db()->prepare('SELECT * FROM author WHERE id=?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
