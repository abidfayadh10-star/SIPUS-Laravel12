@extends('layouts.app')
@section('content')
<div class="hero mb-4"><h2>Katalog Buku – RESTful API</h2><p class="mb-0">Halaman ini membaca dan mengirim data melalui Fetch API ke endpoint /api/buku.</p></div>
<div class="panel mb-3"><h5>Tambah Buku melalui API</h5><form id="formBuku"><div class="row g-2">
<div class="col-md-2"><input class="form-control" name="kode_buku" placeholder="Kode" required></div><div class="col-md-4"><input class="form-control" name="judul_buku" placeholder="Judul buku" required></div><div class="col-md-3"><input class="form-control" name="penulis" placeholder="Penulis" required></div><div class="col-md-2"><input class="form-control" name="stok" type="number" min="0" placeholder="Stok" required></div><div class="col-md-1"><button class="btn btn-primary">+</button></div></div></form><div id="pesan" class="mt-2"></div></div>
<div class="panel"><div class="d-flex justify-content-between"><h5>Daftar Buku</h5><button class="btn btn-sm btn-outline-primary" onclick="muatBuku()">Muat Ulang</button></div>
<div class="table-responsive"><table class="table"><thead><tr><th>Kode</th><th>Judul</th><th>Penulis</th><th>Stok</th><th>Aksi</th></tr></thead><tbody id="daftarBuku"><tr><td colspan="5">Memuat...</td></tr></tbody></table></div></div>
<script>
const endpoint = '/api/buku';
function tampilPesan(teks, ok=true){document.getElementById('pesan').innerHTML=`<div class="alert ${ok?'alert-success':'alert-danger'}">${teks}</div>`;}
async function muatBuku(){
 const res=await fetch(endpoint,{headers:{'Accept':'application/json'}}); const json=await res.json();
 document.getElementById('daftarBuku').innerHTML=json.data.length?json.data.map(b=>`<tr><td>${b.kode_buku}</td><td>${b.judul_buku}</td><td>${b.penulis}</td><td>${b.stok}</td><td><button class="btn btn-sm btn-danger" onclick="hapusBuku(${b.id})">Hapus</button></td></tr>`).join(''):'<tr><td colspan="5">Belum ada buku.</td></tr>';
}
document.getElementById('formBuku').addEventListener('submit',async e=>{
 e.preventDefault(); const data=Object.fromEntries(new FormData(e.target)); data.stok=Number(data.stok);
 const res=await fetch(endpoint,{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json'},body:JSON.stringify(data)});
 const json=await res.json(); tampilPesan(json.pesan+(json.errors?' – '+JSON.stringify(json.errors):''),res.ok); if(res.ok){e.target.reset();muatBuku();}
});
async function hapusBuku(id){if(!confirm('Yakin ingin menghapus buku ini?'))return;
 const res=await fetch(`${endpoint}/${id}`,{method:'DELETE',headers:{'Accept':'application/json'}});const json=await res.json();tampilPesan(json.pesan,res.ok);muatBuku();}
muatBuku();
</script>
@endsection
