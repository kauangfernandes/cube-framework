<?php
    use Bootstrap\Http\Route;

    Route::prefix("Teste")->prefix("/v1")->get("", function () {
        echo "Hello World!";
    });
?>