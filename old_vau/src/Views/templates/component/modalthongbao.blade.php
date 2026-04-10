<div class="modal-content">
    <div class="modal-header bg-main-3 text-white">
        <p class="modal-title fs-6 font-semibold uppercase" id="staticChinhSachBaoMatLabel">{{ $item->name }}
        </p>
        <button type="button" class="btn-close text-white !opacity-100 brightness-0 invert saturate-100 sepia-0"
            data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
    <div class="modal-body">
        <div class="content-post">
            {!! $item->content !!}
        </div>
    </div>
</div>
