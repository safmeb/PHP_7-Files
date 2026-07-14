<?php
declare(strict_types=1);

$uploadDir = 'C:\Users\1\Desktop\PHP\\';
$uploadFile = $uploadDir. basename($_FILES['file_name']['name']);
if (empty($_FILES['file_name']['name'])){
    header('Location: index.html');
    exit;
}
if (move_uploaded_file($_FILES['file_name']['tmp_name'],$uploadFile)){
echo '<pre>';  
echo "файл успешно загружен".PHP_EOL;
  echo 'Расположение файла: '.$uploadDir.PHP_EOL;
  echo 'Название файла: '.$_FILES['file_name']['name'].PHP_EOL;
  echo 'Размер файла: '.$_FILES['file_name']['size'].' байт'.PHP_EOL;
  echo '</pre>'; 
}else {
  echo "что-то пошло не так".PHP_EOL;
  header('Location: index.html');
}
