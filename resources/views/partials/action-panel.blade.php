{{-- Panel Perlu tindakan. Dibuka dari lonceng di topbar atau tautan di dasbor; isinya dimuat saat dibuka. --}}
<dialog class="drawer drawer-actions-list" id="panel-tindakan" aria-labelledby="panel-tindakan-heading">
    <div class="drawer-head">
        <h2 id="panel-tindakan-heading">Perlu tindakan</h2>
        <button type="button" class="btn btn-outline btn-icon" data-close-dialog aria-label="Tutup"><x-icon name="close" /></button>
    </div>
    <div class="action-groups" data-source="{{ route('actions.index') }}" aria-live="polite"></div>
</dialog>
