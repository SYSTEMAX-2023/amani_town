<div class="row g-2">
    <input type="hidden" name="social" value="{{ $social->id }}" readonly>
    <div class="col-md-6">
        <label for="slug" class="form-label">Social Network</label>
        <select name="slug" id="slug" class="form-select" required>
            <option {{ $social->slug === 'instagram' ? 'selected' : '' }} value="instagram">instagram</option>
            <option {{ $social->slug === 'facebook' ? 'selected' : '' }} value="facebook">facebook</option>
            <option {{ $social->slug === 'youtube' ? 'selected' : '' }} value="youtube">youtube</option>
            <option {{ $social->slug === 'x' ? 'selected' : '' }} value="x">x</option>
            <option {{ $social->slug === 'whatsapp' ? 'selected' : '' }} value="whatsapp">whatsapp</option>
            <option {{ $social->slug === 'thread' ? 'selected' : '' }} value="thread">thread</option>
            <option {{ $social->slug === 'google' ? 'selected' : '' }} value="google">google</option>
            <option {{ $social->slug === 'linkedin' ? 'selected' : '' }} value="linkedin">linkedin</option>
            <option {{ $social->slug === 'tiktok' ? 'selected' : '' }} value="tiktok">tiktok</option>
        </select>
    </div>
    <div class="col-md-6">
        <label for="slug" class="form-label">Show On Website</label>
        <select name="show_on_website" id="slug" class="form-select" required>
            <option {{ $social->show_on_website ? 'selected' : '' }} value="1">Yes</option>
            <option {{ !$social->show_on_website ? 'selected' : '' }} value="0">No</option>
        </select>
    </div>
    <div class="col-md-12">
        <label for="link" class="form-label">Paste your link</label>
        <input type="text" class="form-control" name="link" id="link" value="{{ $social->link }}" placeholder="Enter link" required>
    </div>
</div>
