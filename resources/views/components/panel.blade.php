  @php
      $defaultclasses='p-4 bg-white/5 rounded-xl  text-center border border-transparent hover:border-blue-800 group transition-colors duration-300'
  @endphp

  <div {{$attributes(['class'=> $defaultclasses])}} >
{{$slot}}</div>
