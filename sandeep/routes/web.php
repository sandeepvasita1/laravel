<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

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
#program 11
Route::get('/tasks11',function()
{
    $tasks11=[];
    return view('tasks11',compact('tasks11'));

});
#program 12
Route::get('/taskstatus',function()
{
    $status='completed';
    return view('taskstatus',compact('status'));

});
#program 13
Route::get('/sampletasks',function()
{
    return view('sampletasks');

});
#program 14
Route::get('/table/{num}',function($num)
{
    return view('table',compact('num'));

});
#program 15
Route::get('/factorial/{num}',function($num)
{
    return view('factorial',compact('num'));

});
#program 16
Route :: get('/check/{num}',function($num)
{
    return view('check',compact('num'));

});
#program 17
Route :: get('/elements',function()
{
    $items=['HTML','CSS','PHP','JavaScript','Laravel'];
    return view('elements',compact('items'));

});
#program 18
Route :: get('/home18', function()
{
    return view('home18');

});
#program 19
Route :: get('/sum', function()
{
    return view('sum');

});
#program 20
Route :: get('/oddeven/{num}', function($num)
{
    return view('oddeven', compact('num'));

});

#program 21
Route :: get ('/operation/{op}',function($op)
{
    $a=10;
    $b=5;

    return view('operation',compact('op','a','b'));

});

#program 22

Route :: get ('/color/{color}',function($color)
{
    return view('color',compact('color'));

});
#program 23

Route :: get('/addtask',function()
{
    return view('addtask');

});

Route :: post('/showtask',function(Request $request)
{
    return view('showtask',[
        'title'=>$request->input('title'),
        'description'=>$request->input('description')
    ]);

});

