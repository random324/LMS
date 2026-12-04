<div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
    <p class="text-sm text-slate-600">Tes interaktivitas Livewire:</p>
    <p class="mt-2 text-2xl font-bold text-slate-900" data-testid="count-value">{{ $count }}</p>
    <button
        type="button"
        wire:click="increment"
        class="mt-4 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
    >
        Tambah (+1)
    </button>
</div>