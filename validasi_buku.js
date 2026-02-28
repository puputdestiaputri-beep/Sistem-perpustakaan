function validasiFormBuku() {
  let judul = document.forms["formBuku"]["judul"].value.trim();
  let penulis = document.forms["formBuku"]["penulis"].value.trim();
  let penerbit = document.forms["formBuku"]["penerbit"].value.trim();
  let tahun = document.forms["formBuku"]["tahun_terbit"].value.trim();

  if (judul === "" || penulis === "" || penerbit === "" || tahun === "") {
    alert("Semua field wajib diisi!");
    return false; // Hentikan submit
  }

  return true;
}
