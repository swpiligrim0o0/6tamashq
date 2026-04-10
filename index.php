<?php
class Book{
    public $page;
    public $column;
    public $title;
    public function __construct($page,$column,$title){
        $this->page=$page;
        $this->column=$column;
        $this->title=$title;
    }
    public function givedata(){
        echo "Page: ".$this->page."<br>";
        echo "Column: ".$this->column."<br>";
        echo "Title: ".$this->title."<br>";
    }
    public function openbrain(){
        echo "Brain is open";
    }
}
$book1=new Book(100, 2, "PHP Book");
$book1->givedata();
$book1->openbrain();
class Talaba{
    public $name;
    public $age;
    public $course;
    public function __construct($name,$age,$course){
        $this->name=$name;
        $this->age=$age;
        $this->course=$course;
    }
    public function learn(){
        echo "talaba is learning";
    }
    public function walk(){
        echo "talaba is walking";
    }
}
?>