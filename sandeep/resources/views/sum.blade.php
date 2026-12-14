@php
$sum=0;
@endphp
@for($i=1;$i<=10;$i++)
@php
$sum=$sum+$i;
@endphp
@endfor
<p>Sum = {{$sum}}</p>