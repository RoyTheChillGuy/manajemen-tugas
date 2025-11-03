{{--

<!-- Button trigger modal -->
<button type="button" class="btn btn-primary">
    Launch demo modal
</button> --}}

<!-- Modal -->
{{-- <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-danger">
                <h1 class="modal-title fs-5" id="exampleModalLabel">
                    Hapus {{$title}}
                </h1>
                <button class="close text-white" data-dismiss="modal" arialabel="Close"->&times;<button>
            </div>
            <div class="modal-body text-left text-black" style="color: black !important;">
                <div class="row">
                    <div class="col-6">
                        Nama
                    </div>
                    <div class="col-6">
                        : {{$item->nama}}
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        Email
                    </div>
                    <div class="col-6">
                        : {{$item->email}}
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        Jabatan
                    </div>
                    <div class="col-6">
                        : {{$item->jabatan}}
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        Status
                    </div>
                    <div class="col-6">
                        : 
                        @if($item->is_tugas == false)
                        <span>
                            Belum Ditugaskan
                        </span>
                        @else
                        <span>Sudah Ditugaskan</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times"></i>
                    Close
                </button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">
                    <i class="fas fa-trash"></i>
                    Delete
                </button>
            </div>
        </div>
    </div>
</div> --}}
</div>

{{-- 🔥 Modal Tunggal --}}
