<svg width="650" height="650" viewBox="50 20 500 420" xmlns="http://www.w3.org/2000/svg">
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
    <marker id="arrowhead" markerWidth="6" markerHeight="6" refX="5" refY="3" orient="auto" markerUnits="strokeWidth">
      <path d="M0,0 L8,3 L0,6 Z" fill="#16417d" />
    </marker>
  </defs>

@php
    $hasF0F3 = collect($data)->contains(fn($item) => $item->project_win_kb_sign === 'F0-F3');
    $hasF4 = collect($data)->contains(fn($item) => $item->project_win_kb_sign === 'F4');
    $hasF5 = collect($data)->contains(fn($item) => $item->project_win_kb_sign === 'F5');
    $hasTerminate = collect($data)->contains(fn($item) => $item->project_win_kb_sign === 'Terminate');
    $totalProfit = collect($data)->where('project_win_kb_sign', 'F5')->sum('total_profit');
    $totalNilaiProject = collect($data)->where('project_win_kb_sign', 'F5')->sum('total_nilai_project');
@endphp

  <g>
    <rect x="70" y="-15" rx="10" ry="10" width="400" height="40" fill="#a64d00"/>
    <text x="270" y="10" text-anchor="middle" font-size="16px" font-weight="bold" fill="white">SME</text>
    <circle cx="400" cy="15" r="30" fill="yellow" />
    <text x="400" y="10" text-anchor="middle" font-size="16px" font-weight="bold" fill="black">
      @if ($totalNilaiProject > 0)
      {{ number_format(($totalProfit / $totalNilaiProject) * 100, 0) }}%
      @else
          0%
      @endif
    </text>
    <text x="400" y="30" text-anchor="middle" font-size="14px" font-weight="bold" fill="black">Profit</text>
  </g>

@if (!$hasF0F3)
    <g transform="translate(0, 30)">
        <text x="150" y="70" text-anchor="middle" fill="black" font-weight="bold" >
            No Data
        </text>
    </g>
@endif

@if (!$hasF4)
    <g transform="translate(0, 120)">
        <text x="150" y="70" text-anchor="middle" fill="black" font-weight="bold">
            No Data
        </text>
    </g>
@endif

@if (!$hasF5)
    <g transform="translate(0, 195)">
        <text x="150" y="70" text-anchor="middle" fill="black" font-weight="bold" >
            No Data
        </text>
    </g>
@endif

@if (!$hasTerminate)
    <g transform="translate(160, 250)">
        <text x="100" y="45" text-anchor="middle" class="label">
            No Data
        </text>
    </g>
@endif

@foreach ($data as $item)
    @php
        $group = $item->project_win_kb_sign;
        $lop = number_format($item->jumlah_lop, 0, ',', '.');
        $nilai = number_format($item->total_nilai_project / 1000000000, 2, ',', '.') . ' M';
        $profit = number_format($item->total_profit / 1000000000, 2, ',', '.') . ' M';
        if ($group === 'F0-F3') {
            $transform = 'translate(0, 30)';
            $ellipse = '<ellipse cx="150" cy="40" rx="60" ry="30" fill="#a64d00" />';
            $polygon = '<polygon points="90,40 210,40 180,100 120,100" fill="#f7b785" />';
            $textFunneling = '<text x="150" y="35" text-anchor="middle" fill="white" font-weight="bold">'. $group .'</text>';
            $textLOP = '<text x="150" y="70" text-anchor="middle" fill="black" font-weight="bold" >'. $lop .' LOP</text>';
            $arrow = '<path d="M210,60 H280" class="arrow" />';
            $labelNilaiProject = '<text x="285" y="55" class="label" fill="blue">Nilai Project ➔ '. $nilai .'</text>';
            $labelNilaiProfit = '<text x="285" y="75" class="label" fill="green">Nilai Profit ➔ '.$profit.'</text>';
        } elseif ($group === 'F4') {
            $transform = 'translate(0, 120)';
            $ellipse = '<ellipse cx="150" cy="40" rx="50" ry="20" fill="#a64d00" />';
            $polygon = '<polygon points="100,40 200,40 180,90 120,90" fill="#f7b785" />';
            $textFunneling = '<text x="150" y="35" text-anchor="middle" fill="white" font-weight="bold">'. $group .'</text>';
            $textLOP = '<text x="150" y="70" text-anchor="middle" fill="black" font-weight="bold">'. $lop .' LOP</text>';
            $arrow = '<path d="M200,60 H270" class="arrow" />';
            $labelNilaiProject = '<text x="275" y="55" class="label" fill="blue">Nilai Project ➔ '. $nilai .'</text>';
            $labelNilaiProfit = '<text x="275" y="75" class="label" fill="green">Nilai Profit ➔ '.$profit.'</text>';
        } elseif ($group === 'F5') {
            $transform = 'translate(0, 195)';
            $ellipse = '<ellipse cx="150" cy="40" rx="40" ry="15" fill="#a64d00" />';
            $polygon = '<polygon points="110,40 190,40 150,100" fill="#f7b785" />';
            $textFunneling = '<text x="150" y="40" text-anchor="middle" fill="white" font-weight="bold">'. $group .'</text>';
            $textLOP = '<text x="150" y="70" text-anchor="middle" fill="black" font-weight="bold">'. $lop .' LOP</text>';
            $arrow = '<path d="M190,60 H260" class="arrow" />';
            $labelNilaiProject = '<text x="265" y="55" class="label" fill="blue">Nilai Project ➔ '. $nilai .'</text>';
            $labelNilaiProfit = '<text x="265" y="75" class="label" fill="green">Nilai Profit ➔ '.$profit.'</text>';
        } elseif ($group === 'Terminate') {
            $transform = 'translate(160, 250)';
            $ellipse = '';
            $polygon = '';
            $textFunneling = '';
            $textLOP = '';
            $arrow = '';
            $labelNilaiProject = '<text x="100" y="45" text-anchor="middle" class="label">Terminate = '.$lop.'</text>';
            $labelNilaiProfit = '';
        } else {
            continue; // skip if not F0-F3, F4, F5
        }
    @endphp

    <g transform="{{ $transform }}">
        {!! $ellipse !!}
        {!! $polygon !!}
        {{!! $textFunneling !!}}
        {{!! $textLOP !!}}
        {!! $arrow !!}
        {{!! $labelNilaiProject !!}}
        {{!! $labelNilaiProfit !!}}
    </g>
    <!-- Footer SME Box -->
    <g transform="translate(180, 300)">
      <rect x="0" y="0" rx="6" ry="6" width="150" height="30" fill="#a64d00" />
      <text x="80" y="20" text-anchor="middle" font-weight="bold" fill="white">Total LOP: {{ $item->jumlah_lop}}</text>
    </g>
@endforeach
</svg>