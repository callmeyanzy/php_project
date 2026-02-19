<?php
// models/Competency.php
require_once __DIR__ . '/../config/database.php';

class Competency
{
    public static function all()
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->query('SELECT * FROM competencies ORDER BY competency_code');
        return $stmt->fetchAll();
    }

    public static function find(int $id)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('SELECT * FROM competencies WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function create($code, $title, $description)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('INSERT INTO competencies (competency_code, competency_title, description) VALUES (:code, :title, :desc)');
        return $stmt->execute([':code'=>$code, ':title'=>$title, ':desc'=>$description]);
    }

    public static function update($id, $code, $title, $description)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('UPDATE competencies SET competency_code = :code, competency_title = :title, description = :desc WHERE id = :id');
        return $stmt->execute([':code'=>$code, ':title'=>$title, ':desc'=>$description, ':id'=>$id]);
    }

    public static function delete($id)
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare('DELETE FROM competencies WHERE id = :id');
        return $stmt->execute([':id'=>$id]);
    }
}
