@php 
$fact=1;
@endphp
@for($i=1;$i<=$num;$i++)
@php
$fact = $fact * $i;
@endphp
@endfor
<p>Factorial of {{$num}} is {{$fact}}</p>
