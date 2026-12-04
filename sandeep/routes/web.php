<?php

use Illuminate\Support\Facades\Route;

#program 1
Route::get('/task/{name}',function($name){
    return "Task Name:".$name;

});
#program 2
Route::get('/task/{name}/{priority}',function($name,$priority){
    return "Task:" . $name . "Priority:" . $priority;

});
#program 3
Route::get('/tasklist',function(){
   
    return view('tasklist');
});
#program 4
Route::get('/welcome/{name}',function($name)
{
    return view('welcomeuser',['name'=>$name]);

});
#program 5
Route::get('/multi/{name}/{age}',function($name,$age)
{
    return view('multi',compact ("name","age"));

});
#program 6
Route::get('/compact',function()
{
    $name="president";
    $course ="BCA";
    return view('compactview',compact("name","course"));
    });
Route::get('/with',function()
{
    
    return view('withview')->with('title','laravel')
    ->with('year',2026);
});
#program 7
Route::get('/home',function()
{
     return view('home');

});
#program 8
Route::get('/home8',function()
{
    return view('home8');

});
#program 9
Route :: get('/tasks',function()
{
    $tasks =["HTMl","CSS","PHP","LARAVEL"];
    return view('tasks',compact('tasks'));

});
#program 10
Route ::get('/task',function()
{
$status = ' not completed';
return view('task',compact('status'));
});