<svg width="520" height="450" viewBox="0 0 500 400" xmlns="http://www.w3.org/2000/svg">
  <style>
    .label {
      font-weight: bold;
      font-size: 16px;
    }
    .arrow {
      fill: none;
      stroke: #16417d;
      stroke-width: 2;
      marker-end: url(#arrowhead);
    }
    .blue { fill: #16417d; }
    .green { fill: #007f00; }
  </style>

  <!-- Marker untuk panah -->
  <defs>
    <marker id="arrowhead" 
            markerWidth="6" markerHeight="6" 
            refX="5" refY="3" 
            orient="auto" 
            markerUnits="strokeWidth">
      <path d="M0,0 L8,3 L0,6 Z" fill="#16417d" />
    </marker>
  </defs>

  <!-- Header -->
  <g>
    <rect x="70" y="-15" rx="10" ry="10" width="400" height="40" fill="#1f4a93"/>
    <text x="270" y="10" text-anchor="middle" font-size="16px" font-weight="bold" fill="white">Funneling Project</text>
  </g>


@foreach ($data as $item)
    @php
        $group = $item->project_win_group;
        $lop = number_format($item->jumlah_project, 0, ',', '.');
        $nilai = number_format($item->total_nilai_project / 1000000000, 2, ',', '.') . ' M';
        $profit = number_format($item->total_profit / 1000000000, 2, ',', '.') . ' M';

        if ($group === 'F0-F3') {
            $transform = 'translate(0, 20)';
            $ellipse = '<ellipse cx="400" cy="60" rx="100" ry="30" fill="#16417d" />';
            $polygon = '<polygon points="300,60 500,60 470,140 330,140" fill="#81b7e3" />';
            $arrow = '<path d="M290,60 H210" class="arrow"/>';
        } elseif ($group === 'F4') {
            $transform = 'translate(0, 130)';
            $ellipse = '<ellipse cx="400" cy="60" rx="80" ry="25" fill="#16417d" />';
            $polygon = '<polygon points="320,60 480,60 460,130 340,130" fill="#81b7e3" />';
            $arrow = '<path d="M310,60 H210" class="arrow"/>';
        } elseif ($group === 'F5') {
            $transform = 'translate(0, 225)';
            $ellipse = '<ellipse cx="400" cy="60" rx="60" ry="20" fill="#16417d" />';
            $polygon = '<polygon points="340,60 460,60 400,160" fill="#81b7e3" />';
            $arrow = '<path d="M330,60 H210" class="arrow"/>';
        } else {
            continue; // skip if not F0-F3, F4, F5
        }
    @endphp

    <g transform="{{ $transform }}">
        {!! $ellipse !!}
        {!! $polygon !!}
        <text x="400" y="55" text-anchor="middle" fill="white" font-weight="bold">{{ $group }}</text>
        <text x="400" y="100" text-anchor="middle" fill="black" font-weight="bold" font-size="16px">{{ $lop }} LOP</text>

        <!-- Teks kiri -->
        <text x="20" y="50" class="label blue">Nilai Project ➔ {{ $nilai }}</text>
        <text x="20" y="70" class="label green">Nilai Profit ➔ {{ $profit }}</text>

        <!-- Panah -->
        {!! $arrow !!}
    </g>

@endforeach
</svg>
