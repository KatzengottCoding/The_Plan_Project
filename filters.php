<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $work = $_POST["work"];
    $personal = $_POST["personal"];
    $school = $_POST["school"];
    
    

    try{
        require_once "test2.inc.php";
        $query = "INSERT INTO filter3 (works, personals, schools)
        VALUES(:works,:personals,:schools);";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(":works",$work);
        $stmt->bindParam(":personals",$personal);
        $stmt->bindParam(":schools",$school);
      
        

        $stmt->execute();

        $pdo = null;
        $stmt = null;

        header("Location: ../github");
        die();
    } catch(PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }
    
} else{
    header("Location: ../github");
}