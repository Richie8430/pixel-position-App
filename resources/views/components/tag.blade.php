@props(['tag', 'size'=>'base'])

@php

$classes = "bg-white/10 hover:bg-white/25  rounded-xl  transition-colors font-bold duration-300ms";

    if ($size === 'small') {
        $classes .=' text-[0.65rem] py-1 px-2';
    }
    if($size==='base'){
        $classes .=' text-sm py-1 px-5';
    }
@endphp


  <a href="/tags/{{strtolower($tag->name)}}" class="{{$classes}}">{{$tag->name}}</a>
