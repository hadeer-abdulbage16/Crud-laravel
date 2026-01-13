@extends('layout.app')
  @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@section('contant')
  <div class="container">
    <div class="card p-3">
        <h5 >list of employees <a class="float-end" href="{{route('employees.create')}}">Create Employees</a></h5>
        <div class="card-body">
            <table class="table text-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Image</th>
                    <th colspan="3" >Action</th>
                </tr>
                @foreach ($employee as $item)
                 <tr>
                    <td>{{$item->id}}</td>
                    <td>{{$item->name}}</td>
                    <td><img src="{{'upload/'.$item->image}}" width="50" height="50"  alt=""></td>
                    <td><a href="{{route("employees.edit" ,$item->id)}}"><i class="text-light fa-solid fa-pen-to-square"></i></a></td>
                    <td><a href="{{route("employees.show" , $item->id)}}"><i class="text-info px-2 fa-solid fa-eye"></i></a></td>
                    <td><a href="{{route("employees.delete" , $item->id)}}"><i class="text-danger px-2 fa-solid fa-trash"></i></a></td>

                 </tr>

                @endforeach
            </table>
            <div>
                {{$employee->links('pagination::bootstrap-5')}}
            </div>
        </div>
    </div>
  </div>
@endsection
