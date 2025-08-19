@extends('layouts.app')
@section('title', '')
@section('content_header')
<h1>Funneling Dashboard</h1>
@endsection
@section('content')

    <style>
        .bg-ibl { background-color: #d9534f !important; color: #fff; }
        .bg-obl { background-color: #0275d8 !important; color: #fff; }
        th, td { font-size: 14px; vertical-align: middle; }
        .table thead th { text-align: center; vertical-align: middle; }
        .table tbody td { vertical-align: middle; }
        input, textarea { width: 100%; padding: 2px; }
        .btn-delete { color: red; font-weight: bold; cursor: pointer; }
        .form-label { font-weight: bold; }
        .sticky-head thead th { position: sticky; top: 0; z-index: 5; }
        .sub-total-obl {font-weight: bold; }
    </style>

<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">RAB PERHITUNGAN</h5>
        </div>
        <div class="card-body">
            <!-- Form Data Project -->
            <div class="row mb-2">
                <div class="col-md-2 form-label">CC:</div>
                <div class="col-md-4"><input type="text" placeholder="Masukkan CC"></div>
            </div>
            <div class="row mb-2">
                <div class="col-md-2 form-label">AM:</div>
                <div class="col-md-4"><input type="text" placeholder="Account Manager"></div>
            </div>
            <div class="row mb-2">
                <div class="col-md-2 form-label">Periode (Bulan):</div>
                <div class="col-md-4"><input type="number" step="0.01" placeholder="12.00"></div>
            </div>
            <div class="row mb-2">
                <div class="col-md-2 form-label">Kontrak Start:</div>
                <div class="col-md-4"><input type="date"></div>
                {{-- <div class="col-md-2 form-label">Kontrak End:</div> --}}
                {{-- <div class="col-md-4"><input type="date"></div> --}}
            </div>
            <div class="row mb-2">
                <div class="col-md-2 form-label">Kontrak End:</div>
                <div class="col-md-4"><input type="date"></div>
            </div>
            <div class="row mb-5">
                <div class="col-md-2 form-label">Deskripsi / Background Project:</div>
                <div class="col-md-10"><textarea rows="2" placeholder="Deskripsi project..."></textarea></div>
            </div>
 

            <!-- Tombol Tambah -->
            <div class="mb-2">
                <button id="addIblRow" class="btn btn-danger btn-sm">+ Tambah Baris IBL</button>
                <button id="addOblRow" class="btn btn-info btn-sm">+ Tambah Baris OBL</button>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table id="rabTable" class="table table-bordered table-striped sticky-head align-middle">
                    <thead class="table-warning">
                        <tr>
                            <th rowspan="2" class="w-nowrap">Aksi</th>
                            <th rowspan="2">No</th>
                            <th rowspan="2" class="text-wrap" style="min-width:400px;">Item dan SOW Singkat</th>
                            <th rowspan="2" class="text-wrap" style="min-width:400px;">BW/SOW Singkat</th>
                            <th rowspan="2" class="text-wrap" style="min-width:300px;">Penyedia</th>
                            <th rowspan="2" class="w-nowrap">Tanggal Aktif</th>
                            <th rowspan="2" class="w-nowrap">Tanggal Selesai</th>
                            <th rowspan="2">Jumlah Hari</th>
                            <th rowspan="2" class="text-wrap" style="min-width:100px;">Tipe</th>
                            <th rowspan="2" class="text-wrap" style="min-width:100px;">Qty</th>
                            <th rowspan="2" class="text-wrap" style="min-width:100px;">Satuan</th>
                            <th rowspan="2" class="w-nowrap">Kontrak (bulan)</th>
                            <th colspan="6" class="bg-danger">Harga Dasar (NDE)</th>
                            <th colspan="2" class="bg-warning">Diskon / Profit Mitra</th>
                            <th colspan="6" class="bg-primary">Harga KL ke Mitra / Prorate IBL</th>
                            <th colspan="2" class="bg-success">Diskon / Profit Telkom (OBL)</th>
                            <th colspan="6" style="background-color: #d4edda; color: #155724; padding: 8px;">Harga Input NCX</th>
                            <th rowspan="2" style="background-color: #6f42c1; color: white; padding: 8px;">Komposisi NCX</th>
                            <th colspan="6" style="background-color: #052c65; color: white;">Harga Ke Pelanggan</th>
                            <th rowspan="2" class="bg-light" style="min-width:400px;">Keterangan</th>
                        </tr>
                        <tr class="subhdr">
                            <!-- HARGA DASAR NDE -->
                            <th class="bg-danger" style="min-width:150px;">OTC</th>
                            <th class="bg-danger" style="min-width:150px;">OTC Total</th>
                            <th class="bg-danger" style="min-width:150px;">Abonemen Satuan</th>
                            <th class="bg-danger" style="min-width:150px;">Abonemen Qty</th>
                            <th class="bg-danger" style="min-width:150px;">Abonemen Total</th>
                            <th class="bg-danger" style="min-width:150px;">Total</th>
                            <!-- DISKON / PROFIT MITRA-->
                            <th class="bg-warning" style="min-width:100px;">OTC</th>
                            <th class="bg-warning" style="min-width:100px;">Abonemen</th>
                            <!-- HARGA KL KE MITRA / PRORATE IBL -->
                            <th class="bg-primary" style="min-width:150px;">OTC</th>
                            <th class="bg-primary" style="min-width:150px;">OTC Total</th>
                            <th class="bg-primary" style="min-width:150px;">Abonemen Satuan</th>
                            <th class="bg-primary" style="min-width:150px;">Abonemen Qty</th>
                            <th class="bg-primary" style="min-width:150px;">Abonemen Total</th>
                            <th class="bg-primary" style="min-width:150px;">Total</th>
                            <!-- DISKON / PROFIT TELKOM (OBL)-->
                            <th class="bg-success" style="min-width:100px;">OTC</th>
                            <th class="bg-success" style="min-width:100px;">Abonemen</th>
                            <!-- HARGA INPUT NCX -->
                            <th style="background-color: #d4edda; color: #155724; padding: 8px; min-width:150px;">OTC</th>
                            <th style="background-color: #d4edda; color: #155724; padding: 8px; min-width:150px;">OTC Total</th>
                            <th style="background-color: #d4edda; color: #155724; padding: 8px; min-width:150px;">Abonemen Satuan</th>
                            <th style="background-color: #d4edda; color: #155724; padding: 8px; min-width:150px;">Abonemen Qty</th>
                            <th style="background-color: #d4edda; color: #155724; padding: 8px; min-width:150px;">Abonemen Total</th>
                            <th style="background-color: #d4edda; color: #155724; padding: 8px; min-width:150px;">Total</th>
                            <!-- HARGA KE PELANGGAN -->
                            <th style="background-color: #052c65; color: white; min-width:150px;">OTC</th>
                            <th style="background-color: #052c65; color: white; min-width:150px;">OTC Total</th>
                            <th style="background-color: #052c65; color: white; min-width:150px;">Abonemen Satuan</th>
                            <th style="background-color: #052c65; color: white; min-width:150px;">Abonemen Qty</th>
                            <th style="background-color: #052c65; color: white; min-width:150px;">Abonemen Total</th>
                            <th style="background-color: #052c65; color: white; min-width:150px;">Total</th>

                        </tr>
                    </thead>
                    <tbody>
                        <!-- IBL -->
                        <tr class="bg-ibl">
                            <td colspan="42"><strong>A. IBL</strong></td>
                        </tr>
                        <tr>
                            <td class="text-center"><span class="btn-delete">❌</span></td>
                            <td>1</td>
                            <td><input placeholder="Astinet Dedicated 200 Mbps"></td>
                            <td><textarea rows="2" placeholder=""></textarea></td>
                            <td><input></td>
                            <td><input type="date"></td>
                            <td><input type="date"></td>
                            <td><input type="number"></td>
                            <td><input></td>
                            <td><input type="number" value="1"></td>
                            <td><input></td>
                            <td><input type="number"></td>
                            <!-- HARGA DASAR NDE -->
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <!-- DISKON / PROFIT MITRA-->
                            <td><input type="text" placeholder="0.00%"></td>
                            <td><input type="text" placeholder="0.00%"></td>
                            <!-- HARGA KL KE MITRA / PRORATE IBL -->
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <!-- DISKON / PROFIT TELKOM (OBL)-->
                            <td><input type="text" placeholder="0.00%"></td>
                            <td><input type="text" placeholder="0.00%"></td>
                            <!-- HARGA INPUT NCX -->
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <!-- KOMPOSISI NCX-->
                            <td><input type="text" placeholder="0.00%"></td>
                            <!-- HARGA KE PELANGGAN -->
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <!-- KETERANGAN-->
                            <td><textarea rows="2" placeholder=""></textarea></td>
                        <!-- OBL -->
                        <tr class="bg-obl">
                            <td colspan="42"><strong>B. OBL</strong></td>
                        </tr>
                        <tr>
                            <td class="text-center"><span class="btn-delete">❌</span></td>
                            <td>1</td>
                            <td><input placeholder="Astinet Dedicated 200 Mbps"></td>
                            <td><textarea rows="2" placeholder=""></textarea></td>
                            <td><input></td>
                            <td><input type="date"></td>
                            <td><input type="date"></td>
                            <td><input type="number"></td>
                            <td><input></td>
                            <td><input type="number" value="1"></td>
                            <td><input></td>
                            <td><input type="number"></td>
                            <!-- HARGA DASAR NDE -->
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <!-- DISKON / PROFIT MITRA-->
                            <td><input type="text" placeholder="0.00%"></td>
                            <td><input type="text" placeholder="0.00%"></td>
                            <!-- HARGA KL KE MITRA / PRORATE IBL -->
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <!-- DISKON / PROFIT TELKOM (OBL)-->
                            <td><input type="text" placeholder="0.00%"></td>
                            <td><input type="text" placeholder="0.00%"></td>
                            <!-- HARGA INPUT NCX -->
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <!-- KOMPOSISI NCX-->
                            <td><input type="text" placeholder="0.00%"></td>
                            <!-- HARGA KE PELANGGAN -->
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <td><input type="number" placeholder="Rp"></td>
                            <!-- KETERANGAN-->
                            <td><textarea rows="2" placeholder=""></textarea></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr class="table-secondary fw-bold">
                            <td colspan="12" class="text-primary sub-total-obl">SUBTOTAL OBL</td>
                            <td class="sub-total-obl">Rp</td><td class="sub-total-obl">Rp</td><td>Rp</td><td></td><td>Rp</td><td>Rp</td>
                            <td>0.00%</td><td>0.00%</td>
                            <td>Rp</td><td>Rp</td><td>Rp</td><td></td><td>Rp</td><td>Rp</td>
                            <td>0.00%</td><td>0.00%</td>
                            <td>Rp</td><td>Rp</td><td>Rp</td><td></td><td>Rp</td><td>Rp</td>
                            <td>0.00%</td>
                            <td>Rp</td><td>Rp</td><td>Rp</td><td></td><td>Rp</td><td>Rp</td><td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script>
    const tbody = document.querySelector('#rabTable tbody');

    function createRow(no) {
        let row = document.createElement("tr");
        row.innerHTML = `
            <td class="text-center"><span class="btn-delete">❌</span></td>
            <td>${no}</td>
            <td><input placeholder="Astinet Dedicated 200 Mbps"></td>
            <td><textarea rows="2" placeholder=""></textarea></td>
            <td><input></td>
            <td><input type="date"></td>
            <td><input type="date"></td>
            <td><input type="number"></td>
            <td><input></td>
            <td><input type="number" value="1"></td>
            <td><input></td>
            <td><input type="number"></td>
            <!-- HARGA DASAR NDE -->
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <!-- DISKON / PROFIT MITRA-->
            <td><input type="text" placeholder="0.00%"></td>
            <td><input type="text" placeholder="0.00%"></td>
            <!-- HARGA KL KE MITRA / PRORATE IBL -->
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <!-- DISKON / PROFIT TELKOM (OBL)-->
            <td><input type="text" placeholder="0.00%"></td>
            <td><input type="text" placeholder="0.00%"></td>
            <!-- HARGA INPUT NCX -->
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <!-- KOMPOSISI NCX-->
            <td><input type="text" placeholder="0.00%"></td>
            <!-- HARGA KE PELANGGAN -->
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <td><input type="number" placeholder="Rp"></td>
            <!-- KETERANGAN-->
            <td><textarea rows="2" placeholder=""></textarea></td>
        `;
        return row;
    }

    function updateRowNumbers(sectionClass) {
        let table = document.getElementById("rabTable").getElementsByTagName("tbody")[0];
        let startIndex = Array.from(table.rows).findIndex(r => r.classList.contains(sectionClass));
        let endIndex = sectionClass === "bg-ibl" 
            ? Array.from(table.rows).findIndex(r => r.classList.contains("bg-obl")) 
            : table.rows.length;

        let no = 1;
        for (let i = startIndex + 1; i < endIndex; i++) {
            table.rows[i].cells[1].textContent = no++; // index 1 karena kolom Aksi di index 0
        }
    }

    document.getElementById("addIblRow").addEventListener("click", function() {
        let table = document.getElementById("rabTable").getElementsByTagName("tbody")[0];
        let iblIndex = Array.from(table.rows).findIndex(r => r.classList.contains("bg-obl"));
        let countIbl = iblIndex - 1;
        table.insertBefore(createRow(countIbl + 1), table.rows[iblIndex]);
        updateRowNumbers("bg-ibl");
    });

    document.getElementById("addOblRow").addEventListener("click", function() {
        let table = document.getElementById("rabTable").getElementsByTagName("tbody")[0];
        table.appendChild(createRow( table.rows.length )); 
        updateRowNumbers("bg-obl");
    });

    document.getElementById("rabTable").addEventListener("click", function(e) {
        if (e.target.classList.contains("btn-delete")) {
            let row = e.target.closest("tr");
            let table = document.getElementById("rabTable").getElementsByTagName("tbody")[0];
            let oblHeaderIndex = Array.from(table.rows).findIndex(r => r.classList.contains("bg-obl"));
            let iblHeaderIndex = Array.from(table.rows).findIndex(r => r.classList.contains("bg-ibl"));

            let sectionClass = Array.from(table.rows).indexOf(row) > oblHeaderIndex ? "bg-obl" : "bg-ibl";

            row.remove();
            updateRowNumbers(sectionClass);
        }
    });
    const qs  = s => document.querySelector(s);
    const qsa = s => document.querySelectorAll(s);

    const ymd = v => v ? new Date(...v.split('-').map((n,i)=> i?+n-1:+n)) : null;

    // selisih bulan, ceil bila ada sisa hari
    const mceil = (a,b) => {
    if(!(a&&b) || b<a) return 0;
    let m = (b.getFullYear()-a.getFullYear())*12 + (b.getMonth()-a.getMonth());
    const anchor = new Date(a.getFullYear(), a.getMonth()+m, a.getDate());
    return anchor < b ? m+1 : m;
    };

    // ---- Periode global ----
    function updPeriode(){
    const s = ymd(qs('#kontrak_start')?.value);
    const e = ymd(qs('#kontrak_end')?.value);
    qs('#periode') && (qs('#periode').value = mceil(s,e) || '');
    }
    qs('#kontrak_start')?.addEventListener('change', updPeriode);
    qs('#kontrak_end')  ?.addEventListener('change', updPeriode);

    // ---- Kontrak per baris (event delegation) ----
    qs('#rabTable tbody')?.addEventListener('change', e=>{
    if(!e.target.matches('.tgl-aktif,.tgl-selesai')) return;
    const tr = e.target.closest('tr');
    const s  = ymd(tr.querySelector('.tgl-aktif')?.value);
    const f  = ymd(tr.querySelector('.tgl-selesai')?.value);
    const out = tr.querySelector('.kontrak-bulan');
    if(out) out.value = mceil(s,f) || '';
    });

    // inisialisasi saat load (opsional)
    qsa('#rabTable tbody tr').forEach(tr=>{
    const s=ymd(tr.querySelector('.tgl-aktif')?.value);
    const f=ymd(tr.querySelector('.tgl-selesai')?.value);
    const o=tr.querySelector('.kontrak-bulan');
    if(o) o.value = mceil(s,f) || '';
    });
</script>

@endsection