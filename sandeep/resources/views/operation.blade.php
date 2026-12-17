@switch($op)

@case('add')
<p>Sum = {{$a+$b}}</p>
@break;

@case('sub')
<p>Sub = {{$a-$b}}</p>
@break;

@case('mul')
<p>mul = {{$a*$b}}</p>
@break;

@case('div')
<p>div = {{$a/$b}}</p>
@break;

@default
<p>Invalid operation</p>

@endswitch
