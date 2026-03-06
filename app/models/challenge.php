<?php

class Challenge {

private $conn;

public function __construct($db){
$this->conn=$db;
}

public function create($user,$title,$desc,$cat,$deadline,$image=null){

$query="INSERT INTO challenges(user_id,title,description,category,deadline,image)
VALUES(:u,:t,:d,:c,:dl,:i)";

$stmt=$this->conn->prepare($query);

$stmt->bindParam(":u",$user);
$stmt->bindParam(":t",$title);
$stmt->bindParam(":d",$desc);
$stmt->bindParam(":c",$cat);
$stmt->bindParam(":dl",$deadline);
$stmt->bindParam(":i",$image);

return $stmt->execute();
}

public function getById($id){
    $query = "SELECT * FROM challenges WHERE id=:id";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":id", $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public function getAll(){

$query="SELECT * FROM challenges ORDER BY created_at DESC";

$stmt=$this->conn->prepare($query);

$stmt->execute();

return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

}