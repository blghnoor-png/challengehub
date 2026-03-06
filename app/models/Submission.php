<?php

class Submission {

private $conn;

public function __construct($db){
$this->conn=$db;
}

public function add($challenge,$user,$desc,$mediaType=null,$mediaUrl=null){

    $query="INSERT INTO submissions(challenge_id,user_id,description,media_type,media_url)
    VALUES(:c,:u,:d,:mt,:mu)";

$stmt=$this->conn->prepare($query);

$stmt->bindParam(":c",$challenge);
    $stmt->bindParam(":u",$user);
    $stmt->bindParam(":d",$desc);
    $stmt->bindParam(":mt",$mediaType);
    $stmt->bindParam(":mu",$mediaUrl);

return $stmt->execute();
}

public function getByChallenge($id){

    $query="SELECT submissions.*, users.name as user_name
            FROM submissions
            JOIN users ON users.id = submissions.user_id
            WHERE challenge_id=:id
            ORDER BY submissions.created_at DESC";

$stmt=$this->conn->prepare($query);

$stmt->bindParam(":id",$id);

$stmt->execute();

return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getById($id){
    $query = "SELECT * FROM submissions WHERE id=:id";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":id", $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
}