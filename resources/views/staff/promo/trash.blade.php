@extends('template.app')

@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{ route('staff.promos.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <h5 class="mb-3">Data Sampah Promo</h5>
        <table class="table table-bordered">
            <tr class="text-center">
                <th>#</th>
                <th>Kode Promo</th>
                <th>Total Potongan</th>
                <th>Aksi</th>
            </tr>
            @foreach ($promoTrash as $key => $promo)
                <tr class="text-center">
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $promo['promo_code'] }}</td>
                    <td>
                        @if ($promo['type'] == 'percent')
                            <p>{{ $promo['discount'] }}%</p>
                        @else
                            <p>Rp {{ number_format($promo['discount'], 0, ',', '.') }}</p>
                        @endif
                    </td>
                    <td class="d-flex">
                        <form method="POST" action="{{ route('staff.promos.restore', $promo->id) }}">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-info ms-2">Kembalikan</button>
                        </form>
                        <form method="POST" action="{{ route('staff.promos.delete_permanent', $promo->id) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger ms-2">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
