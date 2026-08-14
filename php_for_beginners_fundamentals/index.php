<?php

$variable = "Variables";

$didLearnConditionals = true;
if ($didLearnConditionals) {
  $message = 'If-Else Statement Syntax';
} else {
  $message = 'Didn\'t learn conditionals';
}

$items = ["item1", "item2", "item3"];

$books = ["Book 1", "Book 2", 'Book 3', 'Book 4'];

# Book data can use nested arrays and would still work, as shown below. but this is not ideal so we use associated arrays instead.
$nestedBookData = [
  [
    "Book 1",
    "Auther 1",
    "https://book-1-link.com"
  ],
  [
    "Book 2",
    "Auther 2",
    "https://book-2-link.com"
  ],
  [
    "Book 3",
    "Auther 3",
    "https://book-3-link.com"
  ],
  [
    "Book 4",
    "Auther 4",
    "https://book-4-link.com"
  ]
];

$associatedBookData = [
  [
    'name' => "Book 1",
    'author' => "Auther 1",
    'purchaseUrl' => "https://book-1-link.com"
  ],
  [
    'name' => "Book 2",
    'author' => "Auther 2",
    'purchaseUrl' => "https://book-2-link.com"
  ],
  [
    'name' => "Book 3",
    'author' => "Auther 3",
    'purchaseUrl' => "https://book-3-link.com"
  ],
  [
    'name' => "Book 4",
    'author' => "Auther 4",
    'purchaseUrl' => "https://book-4-link.com"
  ]

];

# Define function
function filterByAuthor($books, $author)
{
  $filteredBooks = [];
  foreach ($books as $book) {
    if ($book['author'] === $author) {
      $filteredBooks[] = $book;
    }
  }

  return $filteredBooks;
}

function changeBook2Author()
{
  global $associatedBookData;
  $associatedBookData[1]['author'] = 'Auther 1';
}

# lambda filter function assigned to a variable
$lambdaFilterByAuthor = function ($books, $author) {
  $filtered = [];
  foreach ($books as $book) {
    if ($book['author'] === $author) {
      $filtered[] = $book;
    }
  }
  return $filtered;
};

$genericFilter = function ($items, $key, $value) {
  $result = [];
  foreach ($items as $item) {
    if ($item[$key] === $value) {
      $result[] = $item;
    }
  }

  return $result;
};

require('index.view.php');