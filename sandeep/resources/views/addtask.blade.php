<form action="/showtask" method="POST">
    @csrf 
    <input type="text" name="title" placeholder="Enter title">
    <br><br>
    <textarea name="description" placeholder="enter Desription"></textarea>
    <br><br>
    <button type="submit">Add Taskk</button>
</form>