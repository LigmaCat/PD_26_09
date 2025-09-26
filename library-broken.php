<?php

require_once 'Book.php';

$books = [

    1 =>[new book("The Great Gatsby", "F. Scott Fitzgerald", "available")],
    2 =>[new book("1984", "George Orwell", "not availible")], 
    3 =>[new book("Pride and Prejudice", "Jane Austen", "availible")], 

    // 1 => [
    //     'title' => 'The Great Gatsby',
    //     'author' => 'F. Scott Fitzgerald',
    //     'status' => 'available',
    // ],
    // 2 => [
    //     'title' => '1984',
    //     'author' => 'George Orwell',
    //     'status' => 'not available'
    // ],
    // 3 => [
    //     'title' => 'Pride and Prejudice',
    //     'author' => 'Jane Austen',
    //     'status' => 'available',
    // ]
];

function addBook(&$books) {
    $title = readline("Enter title: ");
    $author = readline("Enter author: ");
    $status = readline("Enter status: ");
    
    new book($title, $author, $status);
}

function deleteBook(&$books) {
    $id = readline("Enter book ID you want to delete: ");
    unset($books[$id]);
}

function displayBook($id, $book) {
    echo $id->display;
}

function setStatus(&$book){
    $status = readline("Set status: ");
    $book['status'] = $status;
}

echo "\n\nWelcome to the Library\n";
$continue = true;

do {
    echo "\n\n";
    echo "1 - show all books\n";
    echo "2 - show a book\n";
    echo "3 - add a book\n";
    echo "4 - delete a book\n";
    echo "5 - set status\n";
    echo "6 - quit\n\n";
    $choice = readline();

    switch ($choice) {
        case 1:
            foreach ($books as $id => $book) {
                displayBook($id, $book);
            }

            break;
        case 2:
            $id = readline("Enter book id: ");
            displayBook($id, $books[$id]);

            break;
        case 3:
            addBook($books);
            break;
        case 4:
            deleteBook($books);
            break;
        case 5:
            $id = readline("Enter book id: ");
            setStatus($books[$id]);
            break;
        case 6:
            echo "Goodbye!\n";
            $continue = false;
            break;
        
        case 13:
            print_r($books); // hidden option to see full $books content
            break;
        default:
            echo "Invalid choice\n";
    };

} while ($continue == true);