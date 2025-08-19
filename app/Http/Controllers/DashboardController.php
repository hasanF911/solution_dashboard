<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {

    }

    public function profitability()
    {
        // // GET FUNNELING ALL
        // $funnelingAll = Project::selectRaw("
        //                     CASE
        //                         WHEN project_win_kb_sign = 'F0-F3' THEN 'F0-F3'
        //                         WHEN project_win_kb_sign = 'F4' THEN 'F4'
        //                         WHEN project_win_kb_sign = 'F5' THEN 'F5'
        //                         WHEN project_win_kb_sign = 'Terminate' THEN 'Terminate'
        //                         ELSE 'Other'
        //                     END AS project_win_group,
        //                     SUM(nilai_project_total) AS total_nilai_project,
        //                     SUM(profit) AS total_profit,
        //                     COUNT(*) AS jumlah_project
        //                 ")
        //                 ->groupBy('project_win_group')
        //                 ->get();

        // // GET FUNNELING SME
        // $funnelingSME = Project::select(
        //                     'segment',
        //                     'project_win_kb_sign',
        //                     DB::raw('SUM(nilai_project_total) as total_nilai_project'),
        //                     DB::raw('SUM(profit) as total_profit'),
        //                     DB::raw('COUNT(*) as jumlah_lop')
        //                 )
        //                 ->where('segment', 'SME')
        //                 ->whereIn('project_win_kb_sign', ['F0-F3', 'F4', 'F5', 'Terminate'])
        //                 ->groupBy('segment', 'project_win_kb_sign')
        //                 ->orderByRaw("FIELD(project_win_kb_sign, 'F0-F3', 'F4', 'F5', 'Terminate')")
        //                 ->get();

        // // GET FUNNELING ES 
        // $funnelingRES = Project::select(
        //                     'segment',
        //                     'project_win_kb_sign',
        //                     DB::raw('SUM(nilai_project_total) as total_nilai_project'),
        //                     DB::raw('SUM(profit) as total_profit'),
        //                     DB::raw('COUNT(*) as jumlah_lop')
        //                 )
        //                 ->where('segment', 'RES')
        //                 ->whereIn('project_win_kb_sign', ['F0-F3', 'F4', 'F5', 'Terminate'])
        //                 ->groupBy('segment', 'project_win_kb_sign')
        //                 ->orderByRaw("FIELD(project_win_kb_sign, 'F0-F3', 'F4', 'F5', 'Terminate')")
        //                 ->get();

        // // GET FUNNELING GS
        // $funnelingRGS = Project::select(
        //                     'segment',
        //                     'project_win_kb_sign',
        //                     DB::raw('SUM(nilai_project_total) as total_nilai_project'),
        //                     DB::raw('SUM(profit) as total_profit'),
        //                     DB::raw('COUNT(*) as jumlah_lop')
        //                 )
        //                 ->where('segment', 'RGS')
        //                 ->whereIn('project_win_kb_sign', ['F0-F3', 'F4', 'F5', 'Terminate'])
        //                 ->groupBy('segment', 'project_win_kb_sign')
        //                 ->orderByRaw("FIELD(project_win_kb_sign, 'F0-F3', 'F4', 'F5', 'Terminate')")
        //                 ->get();

        // // GET FUNNELING BREAKDOWN WITEL 
        // // Daftar witel yang akan ditampilkan
        // $witels = ['BALIKPAPAN', 'KALTIMTARA', 'KALSELTENG', 'KALBAR'];

        // $witelTable = [];

        // foreach ($witels as $witel) {
        //     $data = [];

        //     // Group kondisi project_win_kb_sign
        //     $groups = [
        //         'F0–F3' => ['F0', 'F1', 'F2', 'F3'],
        //         'F4' => ['F4'],
        //         'F5' => ['F5'],
        //         'Terminate' => ['Terminate'], // ganti sesuai value sebenarnya kalau berbeda
        //     ];

        //     $totalNilai = 0;
        //     $totalProfit = 0;
        //     $totalCount = 0;

        //     foreach ($groups as $label => $statuses) {
        //         $query = Project::where('witel', $witel)
        //             ->whereIn('project_win_kb_sign', $statuses);

        //         $nilai = $query->sum('nilai_project_total');
        //         $profit = $query->sum('profit');
        //         $count = $query->count();

        //         $data[$label] = [$nilai, $profit, $count];

        //         $totalNilai += $nilai;
        //         $totalProfit += $profit;
        //         $totalCount += $count;
        //     }

        //     // Tambahkan TOTAL
        //     $data['TOTAL'] = [$totalNilai, $totalProfit, $totalCount];

        //     $witelTable[] = [
        //         'witel' => $witel,
        //         'data' => $data
        //     ];
        // }

        // // SEGMENT PROFIT
        // $segments = ['SME', 'RES', 'RGS'];
        // $segmenData = [];

        // foreach ($segments as $seg) {
        //     $totalProfitSegment = Project::where('segment', $seg)->sum('profit');
        //     $segmenData[] = [
        //         'nama' => $seg,
        //         'profit' => $totalProfitSegment
        //     ];
        // }

        // // GET FUNNELING BREAKDOWN F5 2024-2025 
        // // Ambil total project status F5 tahun 2025 dari model Project
        // $f5_2025 = Project::where('tahun_start', 2025)
        //     ->where('project_win_kb_sign', 'F5')
        //     ->selectRaw('COUNT(*) as jumlah_lop, SUM(nilai_project_total) as nilai_project, SUM(profit) as nilai_profit')
        //     ->first();

        // // Data hardcode 2024
        // $breakdown_f5_2024 = [
        //     'jumlah_lop'   => 219,
        //     'nilai_project'=> 205240000000,
        //     'nilai_profit' => 64800000000
        // ];

        // // Data hitung dari DB untuk 2025
        // $breakdown_f5_2025 = [
        //     'jumlah_lop'   => (int) $f5_2025->jumlah_lop,
        //     'nilai_project'=> (float) $f5_2025->nilai_project,
        //     'nilai_profit' => (float) $f5_2025->nilai_profit
        // ];

        // // Hitung gap
        // $gap_revenue = $breakdown_f5_2025['nilai_project'] - $breakdown_f5_2024['nilai_project'];
        // $gap_profit  = $breakdown_f5_2025['nilai_profit'] - $breakdown_f5_2024['nilai_profit'];
        // $gap_revenue_percent = $breakdown_f5_2024['nilai_project'] > 0 ? round(($breakdown_f5_2025['nilai_project'] / $breakdown_f5_2024['nilai_project']) * 100, 2) : 0;
        // $avg_profit_2024 = $breakdown_f5_2024['nilai_project'] > 0 ? round(($breakdown_f5_2024['nilai_profit'] / $breakdown_f5_2024['nilai_project']) * 100, 0): 0;
        // $avg_profit_2025 = $breakdown_f5_2025['nilai_project'] > 0 ? round(($breakdown_f5_2025['nilai_profit'] / $breakdown_f5_2025['nilai_project']) * 100, 0) : 0;

        // // Hasil akhir
        // $summary = [
        //     'witel_table' => $witelTable,
        //     'segmen' => $segmenData,
        //     'breakdown_f5' => [
        //         2024 => $breakdown_f5_2024,
        //         2025 => $breakdown_f5_2025,
        //     ],
        //     'gap' => [
        //         'revenue_ytd_percent' => $gap_revenue_percent,
        //         'gap_revenue' => $gap_revenue,
        //         'gap_profit' => $gap_profit,
        //         'avg_profit_2024' => $avg_profit_2024,
        //         'avg_profit_2025' => $avg_profit_2025,
        //     ],
        // ];
        // return view('pages.dashboard.profitability', compact('summary', 'funnelingAll', 'funnelingSME', 'funnelingRES', 'funnelingRGS',));
        return view('pages.dashboard.profitability');
    }

    public function F5toBC() {

        $labels = ['DFT','CoreSite','CyrusOne','QTS','Digital Realty','Interxion','Equinix'];
        $core_shell = [2.1, 1.7, 1.3, 1.4, 2.0, 2.4, 2.7];
        $building = [0.2, 1.1, 0.1, 1.8, 1.9, 2.4, 2.7];
        $mep = [4.5, 3.5, 5.0, 4.8, 5.2, 4.8, 5.5];
        $other = [0.2, 1.1, 1.2, 0.0, 0.1, 0.8, 0.9];
        return view('pages.dashboard.F5toBC', compact('labels','core_shell','building','mep','other'));
    }

}