<!doctype html>
<html lang="en">

<head>
    <title>Demo</title>
</head>

<body>
    <h1><?php
    echo 'Hello World!';
    ?>
    </h1>
    <h2>
        <?php
        echo 'Lesson 1: What did I learn?'
            ?>
    </h2>
    <ul>
        <li><?php echo 'Echo and how it differes from print. Echo is faster and doesn\'t return a value' ?></li>
        <li><?php echo 'Double and single quotes can be used' ?></li>
        <li><?php echo 'Semi-colon seems optional'; ?></li>
        <li><?php echo 'html and php can be mixed' ?></li>
        <li><?php echo '\'\\\' is the escape character in strings' ?></li>
    </ul>

    <h2>
        <?php echo 'Lesson 2: Variables and concatination' ?>
    </h2>
    <ul>
        <li><?php echo "Concatination" . " " . "with '.'"; ?></li>
        <li> <?php echo "Just using echo", ' ', 'followed by comma-separated strings', ' ', 'also work' ?></li>
        <li><?php echo $variable ?></li>
        <li><?php echo "interpolation with $variable: only supported for double quoted strings" ?></li>
        <li><?php echo "semi-colon required for multiline php tags. Not entirely optional as previously thought" ?></li>
    </ul>

    <h2>
        <?php echo 'Lesson 3: Condionals (If-Else)' ?>
    </h2>
    <ul>
        <li>"<?php echo 'PHP tags can be used as HTML string Content' ?>"</li>
        <li><?php echo $message ?></li>
        <li><?php echo "$variable can be used across tags" ?></li>
        <li><?php echo "Multiple echo statements in different tags just continue on same line" ?>
            <?php echo "Like so. With a space between them" ?>
        </li>
        <li><?= "Shorthand for echo" ?></li>
    </ul>
    <h2><?= 'Lesson 4: Arrays' ?></h2>
    <h3><?= 'Lesson 4.1: Instantiate and Iterate' ?></h3>
    <ul>
        <li><?= "ForEach loop Syntax" ?>
            </br>
            <?php
            foreach ($items as $item) {
                echo "item: {$item}" . ", ";
            }
            ?>
            </br>
            <?php
            foreach ($items as $item) {
                echo "<li>item: {$item}</li>";
            } ?>
        </li>
        <li><?= "Alternate forEach loop syntax" ?>
            <ul>
                <?php foreach ($items as $item): ?>
                    <li><?= "item: $item" ?></li>
                <?php endforeach; ?>
            </ul>
        </li>

    </ul>

    <h2><?= "Lesson 5: Associative Arrays" ?></h2>
    <p> Associative arrays are essentially hashmaps </p>
    <h3><?= 'Using nested list' ?></h3>
    <ul>
        <?php foreach ($nestedBookData as $nestedBook): ?>
            <li><?= $nestedBook[0] . ', authored by ' . $nestedBook[1] ?></li>
        <?php endforeach; ?>
    </ul>

    <h3><?= 'Now using an associative array' ?></h3>
    <ul>
        <?php
        foreach ($associatedBookData as $associatedBook) {
            echo "<li><a href='{$associatedBook['purchaseUrl']}'> {$associatedBook['name']} </a></li>";
        }
        ?>
    </ul>

    <h2><?= 'Lesson 6: Functions and filtering' ?></h2>
    <p><?= 'Book One' ?></p>
    <ul>
        <?php foreach (filterByAuthor($associatedBookData, 'Auther 1') as $book): ?>
            <li><a href=''><?= $book['name'] . ' by ', $book['author'] ?></a></li>
        <?php endforeach; ?>
    </ul>

    <p><?= 'Book Two' ?></p>
    <ul>
        <?php foreach (filterByAuthor($associatedBookData, 'Auther 2') as $book): ?>
            <li><a href=''><?= $book['name'] . ' by ', $book['author'] ?></a></li>
        <?php endforeach; ?>
    </ul>

    <p>Now changing author of book two to Author 1</p>
    <?php changeBook2Author() ?>
    <p>Change done; Filtering again...</p>
    <p><?= 'Book One' ?></p>
    <ul>
        <?php foreach (filterByAuthor($associatedBookData, 'Auther 1') as $book): ?>
            <li><a href=''><?= $book['name'] . ' by ', $book['author'] ?></a></li>
        <?php endforeach; ?>
    </ul>

    <p><?= 'Book Two' ?></p>
    <ul>
        <?php foreach (filterByAuthor($associatedBookData, 'Auther 2') as $book): ?>
            <li><a href=''><?= $book['name'] . ' by ', $book['author'] ?></a></li>
        <?php endforeach; ?>
    </ul>

    <p> End</p>

    <h3>6.1 Lambda Functions</h3>
    <p> Also termed anonymous functions, they allow creating funtions without names, assigning functions to variables
        and
        passing functions to other functions </p>

    <p> Using Lamda Filter Function </p>
    <p><?= 'Book One' ?></p>
    <ul>
        <?php foreach ($lambdaFilterByAuthor($associatedBookData, 'Auther 1') as $book): ?>
            <li><a href=''><?= $book['name'] . ' by ', $book['author'] ?></a></li>
        <?php endforeach; ?>
    </ul>

    <p><?= 'Book Two' ?></p>
    <ul>
        <?php foreach ($lambdaFilterByAuthor($associatedBookData, 'Auther 2') as $book): ?>
            <li><a href=''><?= $book['name'] . ' by ', $book['author'] ?></a></li>
        <?php endforeach; ?>
    </ul>

    <p> End</p>

    <h3> 6.2 Generic filter function </h3>
    <p>Objective: create a generic filter function that takes an array, a key to search for and a value to filter by</p>
    <p>Books filtered by author 1 generically with variable extraction</p>
    <ul>
        <?php
        $booksByAuthor1 = $genericFilter($associatedBookData, 'author', 'Auther 1');
        foreach ($booksByAuthor1 as $book): ?>
            <li><a href=''><?= $book['name'] . ' by ', $book['author'] ?></a></li>
        <?php endforeach; ?>
    </ul>
</body>

</html>