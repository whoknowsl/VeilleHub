<?php
   require __DIR__ . '/../../config/database.php';
   $pdo = (new Database())->connecter();
    
if($_SERVER['REQUEST_METHOD'] =='POST'){
   
    try{
        $id =  (int) $_POST['id'];
        $stmt = $pdo->prepare('DELETE FROM subjects WHERE id = :id');
        $stmt->bindParam(':id',$id);
        $stmt->execute();
    } catch (PDOException $e) {
            if($e -> errorInfo[1] == 1451) {
            header('Location: index.php?error=deleted');
        }
    exit;
    }
    header('Location: index.php');
}
?>