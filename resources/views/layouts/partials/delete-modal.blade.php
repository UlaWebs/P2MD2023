{{-- Modal konfirmasi hapus (Adminto / Bootstrap 5).
     Dipakai bersama fungsi JS deleteConfirm(el) yang men-set href #btn-delete
     berdasarkan atribut data-id pada tombol hapus di tabel. --}}
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="mdi mdi-alert-outline text-danger me-1"></i> Apakah Anda yakin?
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="xid"></div>
            <div class="modal-footer">
                <button class="btn btn-light" type="button" data-bs-dismiss="modal">Batal</button>
                <a id="btn-delete" class="btn btn-danger" href="#">
                    <i class="mdi mdi-trash-can-outline me-1"></i> Hapus
                </a>
            </div>
        </div>
    </div>
</div>
