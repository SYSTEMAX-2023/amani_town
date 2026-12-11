<div class="w-full h-full flex flex-col">
    <label id="termName" style="display: none">[{{ strtoupper($term->type === 'term' ? 'Terms of Service' : 'Services Offered') }}]</label>
    <div class="p-0 flex-1 overflow-auto">
        <iframe
            src="{{ $streamUrl }}"
            class="border rounded w-full h-full"
            style="width:100%; min-height: 70vh;">
        </iframe>
    </div>
</div>
