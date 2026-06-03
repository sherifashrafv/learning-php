<?php
$_SESSION['name'] = "sherif";


$books = [
    [
        "name" => "Do Androids Dream of Electric Sheep?",
        "author" => "Philip K. Dick",
        "purchaseUrl" => "https://www.amazon.com/Do-Androids-Dream-Electric-Sheep/dp/0345404475",
        "releaseYear" => 1968   
    ],
    [
        "name" => "The Way of Kings",
        "author" => "Brandon Sanderson",
        "purchaseUrl" => "https://www.amazon.com/Way-Kings-Book-1-Stormlight-Archive/dp/0765392966",
        "releaseYear" => 2010
    ],
    [
        "name" => "The Name of the Wind",
        "author" => "Patrick Rothfuss",
        "purchaseUrl" => "https://www.amazon.com/Name-Wind-Kingkiller-Chronicle-Book/dp/0756404074",
        "releaseYear" => 2007
    ]
];

function filter($items, $fn)
{
    $filterdItems = [];

    foreach ($items as $item) {
        if ($fn($item)) {
            $filterdItems[] = $item;
        }
    }

    return $filterdItems;
}

// $filteredBooks = filter($books, function($book) {
//     return $book['author'] === 'Patrick Rothfuss';
// }); 
#### AND NOTE HERE THERE BUILT IN FUNCTION CALLED array_filter
$filteredBooks = array_filter($books, function ($book) {
    return $book['releaseYear'] >= 1950;
});


view('index.view.php', [
    'heading' => 'Home'
]);
