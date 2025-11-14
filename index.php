<?php

require('class.php');

// Post
class Post{
    public $titolo;
    public $categoria;
    public $tag;

    public function __construct($_titolo, Category $_categoria, array $_tag){
        $this->titolo = $_titolo;
        $this->categoria = $_categoria;
        $this->tag = $_tag;
    }

    public function getMyCategory(){
        echo "$this->titolo \n";
        $this->categoria->getMyCategory();
        echo "Tag: ";
        foreach ($this->tag as $tag) {
            echo "$tag ";
        }
        echo "\n";
    }
}

$post1 = new Post("Il mio titolo", new Sport, ["PHP", "Esercizi"]);
// print_r($post1);
$post1->getMyCategory();

