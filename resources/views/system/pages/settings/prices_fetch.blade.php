<div class="table-responsive">
    <table class="table table-sm table-bordered">
        <thead>
        <tr>
            <th>SN</th>
            <th>Category (Land Use)</th>
            <th>Sqm Price</th>
        </tr>
        </thead>
        <tbody>
        @foreach($categories as $key => $category)
            @php
                $price = \App\Models\PricingStructure::where(['category_id'=>$category->id, 'area_id'=>$areaId])->first();
            @endphp

            <tr class="border-b">
                <td>{{ $key + 1 }}</td>
                <td>{{ $category->name }}</td>
                <td>
                    <input type="number" name="prices[{{ $category->id }}][amount]"
                           value="{{ $price->sqm_price ?? 0 }}"
                           min="1"
                           step="0.01"
                           class="form-control" required />
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    @canPerm('pricing-structure.update|pricing-structure.create')
    <button type="submit" class="btn btn-success mt-2 px-4 py-2 rounded">
        <i class="bx bx-save"></i> Save SQM Prices
    </button>
    @endcanPerm
</div>
