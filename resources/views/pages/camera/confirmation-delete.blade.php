<!-- Modal -->
<div class="modal fade" id="confirmationDelete-{{ $item->id }}" tabindex="-1" aria-labelledby="confirmationDeleteLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="/camera/{{ $item->id }}" method="post">
                @csrf
                @method('DELETE')

                <div class="modal-header">
                    <h3 class="modal-title fs-5" id="confirmationDeleteLabel">Konfirmasi Hapus</h3>
                </div>

                <div class="modal-body">
                    <span>Apakah anda yakin akan menghaus data ini?</span>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-outline-danger">Hapus!</button>
                </div>
            </form>
        </div>
    </div>
</div>

