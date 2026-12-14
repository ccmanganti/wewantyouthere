<span class="rr-petals" aria-hidden="true">
    @foreach([[7,12,-24,0],[14,72,22,-2],[92,15,64,-1],[83,80,-35,-3],[5,46,47,-4],[96,55,-14,-2],[25,5,12,-1],[74,94,80,-5]] as [$left,$top,$tilt,$delay])
        <i style="left:{{ $left }}%;top:{{ $top }}%;--tilt:{{ $tilt }}deg;--delay:{{ $delay }}s"></i>
    @endforeach
</span>
