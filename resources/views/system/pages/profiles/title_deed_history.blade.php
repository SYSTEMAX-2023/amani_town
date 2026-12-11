@if($history->count())
    @foreach($history as $key => $data)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ date('Y-m-d', strtotime($data->created_at)) }}</td>
            <td>{{ $data->booking->bk_reference }}</td>
            <td>{{ $data->progress_note }}</td>
        </tr>
    @endforeach
@endif
