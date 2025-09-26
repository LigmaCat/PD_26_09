<?php

class book{
    public $title = "";
    public $author = "";
    public $status = "";

    function __construct($title, $author, $status){
        $this->title = $title;
        $this->author = $author;
        $this->status = $status;
    }

    function display(){
        echo "Title: $this->title  // Author: $this->author  // Status: $this->status \n\n";
    }

    function setStatus(){
        $newStatus = readline("Enter new status: ");
        $this->status = $newStatus; 
    }
}