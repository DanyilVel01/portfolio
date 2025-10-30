<?php
$file='diary.txt';
if(
  $_SERVER['REQUEST_METHOD']==='POST'
){
  $date=date('Y-m-d H:i');
  $act=htmlspecialchars($_POST['activity']);
  $dur=htmlspecialchars($_POST['duration']);
  $desc=htmlspecialchars($_POST['description']);
  $entry="[$date] $act, $dur min\n$desc\n---\n";
  file_put_contents($file,$entry,FILE_APPEND);
  header('Location: diary.php?view=diary'); exit;
}
if(isset($_GET['view'])&&$_GET['view']==='diary'){
  echo '<pre>'.htmlspecialchars(file_get_contents($file)).'</pre>';
}
?>