{{-- Four sails around 0,0, 40 units long. Place inside an <svg>. --}}
@foreach ([0, 90, 180, 270] as $angle)
    <path transform="rotate({{ $angle }})" d="M-1.5 -4L-1.5 -40L10 -36L7 -9L1.5 -4Z" />
@endforeach
<circle r="4.5" />
