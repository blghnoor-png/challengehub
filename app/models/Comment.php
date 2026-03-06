<?php

class Comment {

private $conn;

public function __construct($db){
$this->conn=$db;
}

public function add($submission,$user,$content){

    $query="INSERT INTO comments(submission_id,user_id,content)
    VALUES(:s,:u,:c)";

    $stmt=$this->conn->prepare($query);

    $stmt->bindParam(":s",$submission);
    $stmt->bindParam(":u",$user);
    $stmt->bindParam(":c",$content);

    return $stmt->execute();
}

public function addToChallenge($challenge,$user,$content){
    $query="INSERT INTO comments(challenge_id,user_id,content)
    VALUES(:c,:u,:t)";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":c", $challenge);
    $stmt->bindParam(":u", $user);
    $stmt->bindParam(":t", $content);
    return $stmt->execute();
}

public function getByChallenge($challenge){
    $query = "SELECT comments.*, users.name as user_name, comments.created_at
              FROM comments
              JOIN users ON users.id = comments.user_id
              WHERE comments.challenge_id = :c
              ORDER BY comments.created_at DESC";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":c", $challenge);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

public function getBySubmission($submission){
    $query = "SELECT comments.*, users.name as user_name, comments.created_at
              FROM comments
              JOIN users ON users.id = comments.user_id
              WHERE comments.submission_id = :s
              ORDER BY comments.created_at DESC";

    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":s", $submission);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}