{{-- Modal konfirmasi generik (Adminto / Bootstrap 5).
     Dipakai untuk aksi hapus maupun jurnal: fungsi JS men-set href #btn-delete
     dan isi #xid, lalu menampilkan modal. Tombol aksi netral (OK). --}}
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="mdi mdi-help-circle-outline text-warning me-1"></i> Apakah Anda yakin?
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="xid"></div>
            <div class="modal-footer">
                <button class="btn btn-light" type="button" data-bs-dismiss="modal">Batal</button>
                <a id="btn-delete" class="btn btn-primary" href="#">OK</a>
            </div>
        </div>
    </div>
</div>
