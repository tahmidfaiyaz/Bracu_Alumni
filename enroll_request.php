<?php

require_once "config.php";
if (!isLoggedIn() || currentUserType()!=='student') { header("Location: login.php"); exit; }

$alumni_user_id = (int)($_GET['alumni_id'] ?? 0);
$student_id = currentUserId();
$alumni_id = $alumni_user_id;

$stmt = $pdo->prepare("INSERT INTO Enrollment (student_id,alumni_id,status)
                       VALUES (?,?, 'pending')");
$stmt->execute([$student_id,$alumni_id]);
header("Location: alumni_search.php");
