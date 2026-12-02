<?php

use Illuminate\Support\Facades\Route;

Route::get('/welcome', function () {
    return 'welcome sandeep';
});
Route::get('/tasks',function(){
    $tasks=[
        "learn Laravel",
        "Create Routes",
        "Learn Blande",
        "Practice PHP"
    ];
    return $tasks;
});
Route::get('/task/{name}',function($name){
    return "Task Name:".$name;

});
Route::get('/task/{name}/{priority}',function($name,$priority){
    return "Task:" . $name . "Priority:" . $priority;

});
Route::get('/tasklist',function(){
    $tasks=[
        "Learn Laravel",
        "Create Routes",
        "Learn Blande",
        "Practice PHP"
    ];
    return view('tasklist',compact('tasks'));
});
