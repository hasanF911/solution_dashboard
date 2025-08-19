@extends('layouts.app')
@section('title', 'PROFITABILITY')
@section('content_header')
<h1>Funneling Dashboard</h1>
@endsection
@section('content')
<style>
   .profit-circle {
   display: inline-block;
   width: 60px;
   height: 60px;
   background-color: yellow;
   color: black;
   border-radius: 50%;
   font-size: 14px;
   line-height: 1.2;
   font-weight: bold;
   text-align: center;
   padding-top: 12px;
   box-shadow: 0 2px 4px rgba(0,0,0,0.3);
   }
</style>
<div class="row">
   <div class="col-md-3">
      <x-funnel-diagram :data="$funnelingAll" />
   </div>
   <div class="col-md-9">
      <div class="card">
         <div class="card-header">
            <b>BREAKDOWN FUNNELING PROJECT PER WITEL</b>
         </div>
         <div class="card-body p-0 table-responsive">
            <table class="table table-bordered text-sm">
               <thead class="bg-danger text-white">
                  <tr class="bg-danger text-white">
                     <th rowspan="2" class="align-middle text-center">Sales Funnel</th>

                     @foreach($summary['witel_table'] as $witel)
                     @php
                        $f5 = $witel['data']['F5'];
                        $total_nilai_project = $f5[0];
                        $total_profit = $f5[1];
                        $profit_ratio = $total_nilai_project > 0 ? $total_profit / $total_nilai_project : 0;
                    @endphp

                     <th colspan="3" class="text-center align-middle" style="position: relative;">
                        <span>{{ $witel['witel'] }}</span>
                        <span class="profit-circle-inline">
                           <div class="profit-circle">
                              <strong>{{ number_format($profit_ratio * 100, 0) }}%</strong><br>Profit
                           </div>
                        </span>
                     </th>
                     @endforeach

                  </tr>
                  <tr>
                     @foreach($summary['witel_table'] as $witel)
                     <th class="text-center">Nilai Project</th>
                     <th class="text-center">Profit</th>
                     <th class="text-center">Jumlah LOP</th>
                     @endforeach
                  </tr>
               </thead>
               <tbody>
                  @php $stages = ['F0–F3', 'F4', 'F5', 'Terminate', 'TOTAL']; @endphp
                  @foreach($stages as $stage)
                  <tr @if($stage == 'TOTAL') class="table-secondary" @endif>
                  <td><strong>{{ $stage }}</strong></td>
                  @foreach($summary['witel_table'] as $witel)
                  <td class="text-end text-nowrap">Rp {{ number_format($witel['data'][$stage][0], 0, ',', '.') }}</td>
                  <td class="text-end text-nowrap">Rp {{ number_format($witel['data'][$stage][1], 0, ',', '.') }}</td>
                  <td class="text-center">{{ $witel['data'][$stage][2] }}</td>
                  @endforeach
                  </tr>
                  @endforeach
               </tbody>
            </table>
         </div>
      </div>
   </div>
</div>
<div class="row">
    <div class="col-md-3">
        <div class="card">
            <div class="card-header">
                <b>BREAKDOWN FUNNELING PROJECT PER WITEL</b>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-bordered text-center text-sm">
                    <thead>
                    <tr class="bg-primary text-white">
                        <th colspan="3">2024</th>
                        <th colspan="3">2025</th>
                    </tr>
                    <tr class="bg-light">
                        <th>Jml LOP</th>
                        <th>Nilai Project</th>
                        <th>Nilai Profit</th>
                        <th>Jml LOP</th>
                        <th>Nilai Project</th>
                        <th>Nilai Profit</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr style="font-size: 15px; font-weight: bold;">
                        <td>{{ $summary['breakdown_f5'][2024]['jumlah_lop'] }}</td>
                        <td>{{ number_format($summary['breakdown_f5'][2024]['nilai_project'] / 1_000_000_000, 2, ',', '.') }} <span >M</span></td>
                        <td>{{ number_format($summary['breakdown_f5'][2024]['nilai_profit'] / 1_000_000_000, 2, ',', '.') }} <span >M</span></td>
                        <td>{{ $summary['breakdown_f5'][2025]['jumlah_lop'] }}</td>
                        <td>{{ number_format($summary['breakdown_f5'][2025]['nilai_project'] / 1_000_000_000, 2, ',', '.') }} <span >M</span></td>
                        <td>{{ number_format($summary['breakdown_f5'][2025]['nilai_profit'] / 1_000_000_000, 2, ',', '.') }} <span >M</span></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="row">
            <!-- GAP to 2024 -->
            <div class="col-md-6">
                <x-adminlte-card title="GAP to 2024" theme="danger" icon="fas fa-chart-line" class="h-100">
                    <div class="d-flex flex-column gap-3">
                        <div>
                            <div><strong>Revenue YTD</strong></div>
                            <div class="bg-dark text-white rounded text-center py-2" style="font-size: 22px;">
                                {{ number_format($summary['gap']['revenue_ytd_percent'], 2, ',', '.') }} %
                            </div>
                        </div>
                        <div>
                            <div><strong>GAP Revenue</strong></div>
                            <div class="bg-dark text-white rounded text-center py-2" style="font-size: 22px;">
                                {{ number_format($summary['gap']['gap_revenue'] / 1000000000, 2, ',', '.') }} M
                            </div>
                        </div>
                        <div>
                            <div><strong>GAP Profit</strong></div>
                            <div class="bg-dark text-white rounded text-center py-2" style="font-size: 22px;">
                                {{ number_format($summary['gap']['gap_profit'] / 1000000000, 2, ',', '.') }} M
                            </div>
                        </div>
                    </div>
                </x-adminlte-card>
            </div>

            <!-- Avg Profit WIN -->
            <div class="col-md-6">
                <x-adminlte-card title="Avg Profit WIN" theme="success" icon="fas fa-percentage" class="h-100">
                    <div class="text-center">
                        <div class="fw-bold mb-1">Avg Profit WIN 2024</div>
                        <div class="bg-primary text-white rounded text-center py-2 mb-2" style="font-size: 24px; font-weight: bold;">
                            {{ $summary['gap']['avg_profit_2024'] }}%
                        </div>
                        <div class="text-warning my-1" style="font-size: 24px;">
                            <i class="fas fa-arrow-down"></i>
                        </div>
                        <div class="fw-bold mb-1">Avg Profit WIN 2025</div>
                        <div class="bg-green text-white rounded text-center py-2" style="font-size: 24px; font-weight: bold;">
                            {{ $summary['gap']['avg_profit_2025'] }}%
                        </div>
                    </div>
                </x-adminlte-card>
            </div>
        </div>

    </div>
    <div class="col-md-3">
      <x-funnel-segmen-sme :data="$funnelingSME"/>
   </div>
   <div class="col-md-3">
      <x-funnel-segmen-es :data="$funnelingRES"/>
   </div>
   <div class="col-md-3">
      <x-funnel-segmen-gs :data="$funnelingRGS"/>
   </div>
</div>


@endsection