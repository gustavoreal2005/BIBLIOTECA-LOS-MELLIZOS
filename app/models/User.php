<?php
class User {
    public static function all() {
        $stmt = db()->query("SELECT * FROM user_lector ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    public static function find($id) {
        $stmt = db()->prepare("SELECT * FROM user_lector WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public static function create($data) {
        $stmt = db()->prepare("INSERT INTO user_lector (name, email, phone) VALUES (?, ?, ?)");
        $stmt->execute([$data['name'], $data['email'], $data['phone']]);
    }

    public static function update($id, $data) {
        $stmt = db()->prepare("UPDATE user_lector SET name = ?, email = ?, phone = ? WHERE id = ?");
        $stmt->execute([$data['name'], $data['email'], $data['phone'], $id]);
    }

    public static function delete($id) {
        $stmt = db()->prepare("DELETE FROM user_lector WHERE id = ?");
        $stmt->execute([$id]);
    }
}
