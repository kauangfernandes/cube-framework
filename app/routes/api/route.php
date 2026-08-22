<?php
    use Bootstrap\Http\Route;

    Route::api()->prefix("/test")->group(function() {
        Route::get("list", function() {
            echo "List of tests";
        });
    });
?>