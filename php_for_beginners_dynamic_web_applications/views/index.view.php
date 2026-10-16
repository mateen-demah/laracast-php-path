<?php require base_path('views/partials/head.php') ?>
<?php require base_path('views/partials/navigation.php') ?>
<?php require base_path('views/partials/banner.php') ?>

<main>
    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        Hello, Welcome to the Homepage.
        <h3>In this lesson:</h3>
        <br>
        <ul>
            <li>PHP's internal server defaults to the default view (index.php) when user navigates to a
                non-existent page. <a href='/non-existent-page'>Example(click here)</a>. Notice how the address
                in the address bar changes but the home page is still presented</li>
            <br>
            <li>Echo Always expects strings, passing a different type will error</li>
            <br>
            <li>Superglobals: globally available variables; could contain objects or functions</li>
            <br>
            <li>var_dump built-in function to dump variables to the browser view, useful for debugging</li>
            <br>
            <li>The <'pre'> html tag</li>
            <br>
            <li>The 'die' function: terminates execuation. Anything after it doesn't execute</li>
            <br>
            <li>Tenary operator. Works just like in dart</li>
            <br>
            <li>PDO(PHP Data Objects): Built-in class for connecting to databases</li>
            <li>dsn(Data Source Name): A string that defines where a database is and how to connect to it. consists of the DBMS, the connection(host, then port), the database, the database user, the password, the encoding(eg. utf8mb4) </li>
            <br>
            <li>Scope resolution operator(::) : Used to get access to constants in a class. Equivalent concept in dart is static variables</li>
            <li>Extraction of database configuration into a config file</li>
            <li>Fetch modes</li>
            <br>
            <li>Preventing SQL Injection by using query parameters instead of in-lining them into queries.
                <br> 
                Parameters may be keyed(eg. :user_id), or keyless(eg. ?). Keyed parameters require associative arrays to be passed to the execute method of the statement instead of a regular array for keyless parameters.
            </li>
        </ul>
    </div>
</main>

<?php require base_path('views/partials/footer.php') ?>