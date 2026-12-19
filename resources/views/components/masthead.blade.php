@props(['title', 'sub' => null])

<header class="masthead">
    @if ($sub)
        <p class="masthead-sub">{{ $sub }}</p> 
    @endif
    <h1 class="masthead-title" >{{ $title }}</h1>   
</header>
<div class="rule"></div>
