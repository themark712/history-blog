<?php

if ($_SERVER["SERVER_NAME"] == "localhost") {
    // Database config
    define("DBNAME", "3826959_mark73");
    define("DBHOST", "localhost");
    define("DBUSER", "root");
    define("DBPASS", "");
    
    define("ROOT", "http://localhost/history-blog/");
} else {
    // Database config
    define("DBNAME", "3826959_mark73");
    define("DBHOST", "localhost");
    define("DBUSER", "root");
    define("DBPASS", "");
    
    // production root
    define("ROOT", "https://www.mywebsite.com");
}

define("APP_NAME", "History Blog");
define("APP_DESC", "Blog for history buffs");

// true means show errors
define("DEBUG", true);
