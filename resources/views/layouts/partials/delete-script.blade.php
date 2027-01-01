{{-- Skrip konfirmasi hapus. Sertakan lewat @include('layouts.partials.delete-script', ['destroyBase' => url('akun/destroy')]).
     Tombol hapus di tabel memanggil deleteConfirm(this) dan menyimpan id pada data-id. --}}
<script>
    function deleteConfirm(e) {
        var tomboldelete = document.getElementById('btn-delete');
        var id = e.getAttribute('data-id');

        var base = "{{ $destroyBase }}";
        tomboldelete.setAttribute("href", base + "/" + id);

        document.getElementById("xid").innerHTML = "Data dengan ID <b>" + id + "</b> akan dihapus.";

        var myModal = new bootstrap.Modal(document.getElementById('deleteModal'), { keyboard: false });
        myModal.show();
    }
</script>
