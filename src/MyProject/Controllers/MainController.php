<?php

namespace MyProject\Controllers;

class MainController
{
  public function main()
  {
      require __DIR__ . '/../../../www/main.php';
  }
  
  public function aboutMe()
  {
      $title = 'Обо мне';
      $content = '<h2>Страница обо мне</h2>';
      require __DIR__ . '/../../../www/main.php';
  }
  
  public function sayHello(string $name)
  {
      $title = 'Страница приветствия';
      $safeName = htmlspecialchars($name);
      $content = '<h2>Привет, ' . $safeName . '</h2>';
      require __DIR__ . '/../../../www/main.php';
  }
  
  public function sayBye(string $name)
  {
      $safeName = htmlspecialchars($name);
      $title = "Прощание с $safeName";
      $content = '<h2>Пока, ' . $safeName . '</h2>';
      require __DIR__ . '/../../../www/main.php';
  }
}