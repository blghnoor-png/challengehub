<?php

class Vote{

private $conn;

public function __construct($db){
$this->conn=$db;
}

public function vote($submission,$user){

$query="INSERT IGNORE INTO votes(submission_id,user_id)
VALUES(:s,:u)";

$stmt=$this->conn->prepare($query);

$stmt->bindParam(":s",$submission);
$stmt->bindParam(":u",$user);

return $stmt->execute();
}

public function count($submission){

$query="SELECT COUNT(*) as total FROM votes WHERE submission_id=:s";

$stmt=$this->conn->prepare($query);

$stmt->bindParam(":s",$submission);

$stmt->execute();

return $stmt->fetch(PDO::FETCH_ASSOC);
}

}