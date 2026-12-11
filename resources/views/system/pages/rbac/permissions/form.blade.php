@props(['permission' => null, 'modules'])
<div class="card">
    <div class="card-body">
        <form method="post" action="{{ $permission ? route('rbac.permissions.update', $permission) : route('rbac.permissions.store') }}" class="row g-2">
            @csrf
            @if($permission)
                @method('put')
            @endif

            <div class="col-12 mb-3">
                <label class="block mb-1">Name</label>
                <input name="name" value="{{ old('name', $permission?->name) }}" required class="form-control w-full">
                @error('name')
                <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 mb-3">
                <label class="block mb-1">Action (slug part)</label>
                <input name="action" value="{{ old('action', $permission?->action) }}" required
                       placeholder="view|create|update|delete|*" class="form-control w-full">
                <div class="text-sm text-gray-500 mt-1">Example: <code>view</code>, <code>create</code>, or <code>*</code> for
                    wildcard.
                </div>
                @error('action')
                <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
            </div>

            {{-- Target type --}}
            <div class="space-y-4">
                <div class="col-12 mb-3">
                    <label class="block mb-1">Target</label>
                    <div class="flex gap-4 items-center">
                        <label><input type="radio" id="target_module" name="target_type" value="module"
                                {{ old('target_type', $permission?->module ? 'module' : ($permission?->subModule ? 'submodule' : 'module')) === 'module' ? 'checked' : '' }}>
                            Module</label>

                        <label><input type="radio" id="target_submodule" name="target_type" value="submodule"
                                {{ old('target_type', $permission?->subModule ? 'submodule' : ($permission?->module ? 'module' : 'module')) === 'submodule' ? 'checked' : '' }}>
                            Submodule</label>
                    </div>
                </div>

                {{-- Module selector (module target) --}}
                <div id="module-target-block" style="display:none;">
                    <label class="block mb-1">Module</label>
                    <select name="module_id" id="module_for_module" class="form-select w-full">
                        <option value="">-- Select module --</option>
                        @foreach($modules as $m)
                            <option
                                value="{{ $m->id }}" {{ old('module_id', $permission?->module_id) === $m->id ? 'selected' : '' }}>
                                {{ $m->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('module_id')
                    <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                {{-- Submodule selector (submodule target) --}}
                <div id="submodule-target-block" style="display:none;">
                    <label class="block mb-1">Module (to load its submodules)</label>
                    <select id="module_for_sub" class="form-select w-full">
                        <option value="">-- Select module --</option>
                        @foreach($modules as $m)
                            <option value="{{ $m->id }}"
                                {{ old('module_id', $permission?->subModule?->module_id) == $m->id ? 'selected' : '' }}>
                                {{ $m->name }}
                            </option>
                        @endforeach
                    </select>

                    <label class="block mb-1 mt-2">Submodule</label>
                    <select id="sub_for_module" name="sub_module_id" class="form-select w-full">
                        <option value="">-- Select submodule --</option>
                    </select>
                    @error('sub_module_id')
                    <div class="text-red-600 text-sm">{{ $message }}</div> @enderror
                </div>

                <div class="mt-3">
                    <button class="btn btn-success">{{ $permission ? 'Update Permission' : 'Create Permission' }}</button>
                    <a href="{{ route('rbac.permissions.index') }}" class="btn btn-danger">Cancel</a>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    // Inline modules → submodules mapping
    window._RBAC_MODULES_SUBS = @json($modules->mapWithKeys(fn($m) => [
      $m->id => $m->subModules->map(fn($s) => ['id'=>$s->id,'name'=>$s->name])
    ]), JSON_THROW_ON_ERROR);

    document.addEventListener('DOMContentLoaded', function () {

        const targetModuleRadio = document.getElementById('target_module');
        const targetSubmoduleRadio = document.getElementById('target_submodule');

        const moduleBlock = document.getElementById('module-target-block');
        const submoduleBlock = document.getElementById('submodule-target-block');

        const moduleForSub = document.getElementById('module_for_sub');
        const subForModule = document.getElementById('sub_for_module');
        const moduleForModule = document.getElementById('module_for_module');

        const oldTarget = "{{ old('target_type', $permission?->subModule ? 'submodule' : ($permission?->module ? 'module' : 'module')) }}";
        const oldSubmodule = "{{ old('sub_module_id', $permission?->sub_module_id) }}";
        const oldModuleForSub = "{{ old('module_id', $permission?->subModule?->module_id) }}";
        const oldModuleForModule = "{{ old('module_id', $permission?->module_id) }}";

        function showBlock(target) {
            if (target === 'module') {
                moduleBlock.style.display = '';
                submoduleBlock.style.display = 'none';
            } else {
                moduleBlock.style.display = 'none';
                submoduleBlock.style.display = '';
            }
        }

        // Initial UI display
        showBlock(oldTarget);

        // Populate submodules for module
        function populateSubmodules(moduleId) {
            subForModule.innerHTML = '<option value="">-- Select submodule --</option>';
            if (!moduleId) return;

            const subs = window._RBAC_MODULES_SUBS[moduleId] ?? [];

            subs.forEach(s => {
                let opt = document.createElement('option');
                opt.value = s.id;
                opt.textContent = s.name;
                if (String(s.id) === String(oldSubmodule)) opt.selected = true;
                subForModule.appendChild(opt);
            });
        }

        // If editing → prepopulate
        if (oldModuleForSub) {
            populateSubmodules(oldModuleForSub);
            moduleForSub.value = oldModuleForSub;
        }

        if (moduleForModule) {
            moduleForModule.value = oldModuleForModule || '';
        }

        // Change events
        targetModuleRadio.addEventListener('change', () => showBlock('module'));
        targetSubmoduleRadio.addEventListener('change', () => showBlock('submodule'));

        moduleForSub.addEventListener('change', (e) => {
            populateSubmodules(e.target.value);
        });
    });
</script>
