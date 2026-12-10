@switch($status)

@case('completed')
<p>Task completed</p>
@break

@case('pending')
<p>Task pending</p>
@break

@default
<p>Unknown status</p>

@endswitch