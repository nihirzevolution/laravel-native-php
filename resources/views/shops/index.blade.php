@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <h1>Shops</h1>
            <a href="/shops/create" class="btn btn-primary mb-3">Add New Shop</a>

            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Address</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($shops as $shop)
                        <tr>
                            <td>{{ $shop->shop_name }}</td>
                            <td>{{ $shop->owner_name }}</td>
                            <td>{{ $shop->location }}</td>
                            <td>
                                <a href="/shops/{{ $shop->id }}/edit" class="btn btn-sm btn-warning">Edit</a>

                                <form action="/shops/{{ $shop->id }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure?')">Delete</button>
                                </form>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
@endsection
