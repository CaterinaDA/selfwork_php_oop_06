<?php

//Category
abstract class Category{
    abstract public function getMyCategory();
}

// Attualità
class Attualità extends Category{
    public function getMyCategory(){
        echo "Si parla di Attualità \n";
    }
}

// Sport
class Sport extends Category{
    public function getMyCategory(){
        echo "Si parla di Sport \n";
    }
} 

// Gossip
class Gossip extends Category{
     public function getMyCategory(){
        echo "Si parla di Gossip \n";
     }
}

// Storia
class Storia extends Category{
    public function getMyCategory(){
        echo "Si parla di Storia \n";
    }
}

$cat1  = new Attualità();
$cat1->getMyCategory();

$cat2 = new Sport();
$cat2->getMyCategory();

$cat3 = new Gossip();
$cat3->getMyCategory();

$cat4 = new Storia(); 
$cat4->getMyCategory();