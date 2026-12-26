<?php
   require __DIR__ . '/../../config/database.php';
   
if($_SERVER['REQUEST_METHOD'] =='POST'){    
     $id = $_POST['id'];
        $stmt = $pdo->prepare('DELETE FROM presentations WHERE id = :id');
        $stmt->execute([':id'=>$id]);
         header('Location: index.php?deleted=1');
         exit;
    
    
}
header('Location: index.php');
   exit;
?>