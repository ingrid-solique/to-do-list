<?php

require_once 'Task.php';

if(isset($_POST['title'])){
    $title = $_POST['title'];
    $description = $_POST['description'] ?? '';

    $task = new Task($title, $description);
    $task->createTask();
}