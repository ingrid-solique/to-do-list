<?php

require_once 'conexao.php';

class Task{
    function __construct(
        private string $title, 
        private string $description, 
        private ?int $id = null, 
        private string $completed = 'N')
    {}

    public function getId() : int {
        return $this->id;
    }

    public function getTitle(): string{
        return $this->title;
    }

    public function getDescription(): string{
        return $this->description;
    }

    public function getCompleted() : bool{
        return $this->completed;
    }

    public function setTitle(string $title): void{
        $this->title = $title;
    }

    public function setDescription(string $description): void{
        $this->description = $description;
    }

    public function setCompleted(bool $completed): void{
        $this->completed = $completed;
    }

    public function createTask(){
        global $conexao;

        $sql = "INSERT INTO task (title, description, completed) values (?, ?, ?) ";
        $stmt = $conexao->prepare($sql);
        $stmt->bind_param('sss', $this->title, $this->description, $this->completed);

        if(!$stmt->execute()){
            echo "Erro ao cadastrar";
        }else{
            echo "Sucesso";
        }

        header("Location: index.php");
        exit();
    }
}