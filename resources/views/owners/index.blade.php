@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Car Owners</h2>

        @auth
            @if(auth()->user()->hasRole(['moderator', 'admin']))
                <a href="{{ route('owners.create') }}" class="btn btn-primary mb-3">
                    Add Owner
                </a>

                <a href="{{ route('cars.create') }}" class="btn btn-success mb-3 ms-2">
                    Add Car
                </a>
            @endif
        @endauth

        <table class="table table-bordered">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Surname</th>
                <th>Owner Actions</th>
                <th>Cars</th>
                <th>Car Actions</th>
            </tr>

            @foreach($owners as $owner)
                <tr>
                    <td>{{ $owner->id }}</td>
                    <td>{{ $owner->name }}</td>
                    <td>{{ $owner->surname }}</td>
                    <td>
                        @auth
                            @if(auth()->user()->hasRole(['moderator', 'admin']))
                                <a href="{{ route('owners.edit',$owner) }}" class="btn btn-warning btn-sm">
                                    Edit
                                </a>
                            @endif

                            @if(auth()->user()->hasRole(['admin']))
                                <form action="{{ route('owners.destroy',$owner) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </form>
                            @endif
                        @else
                            <span class="text-muted">View only</span>
                        @endauth
                    </td>

                    <td>
                        @foreach($owner->cars as $car)
                            {{ $car->brand }} {{ $car->model }} ({{ $car->reg_number }}) <br>
                        @endforeach
                    </td>

                    <td>
                        @foreach($owner->cars as $car)
                            @auth
                                @if(auth()->user()->hasRole(['moderator', 'admin']))
                                    <a href="{{ route('cars.edit',$car) }}" class="btn btn-warning btn-sm">
                                        Edit
                                    </a>
                                @endif

                                @if(auth()->user()->hasRole(['admin']))
                                    <form action="{{ route('cars.destroy',$car) }}" method="POST" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                @endif
                            @else
                                <span class="text-muted">View only</span>
                            @endauth
                            <br><br>
                        @endforeach
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
