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

                    <th>Name</th>
                    <th>Department</th>
                    <th>salary</th>
                    <th>Image</th>

                </tr>

                 <tr>

                    <td>{{$employees->name}}</td>
                    <td>{{$employees->department}}</td>
                    <td>{{$employees->salary}}</td>

                    @if ($employees->image == null)

                        <td><img width="50" height="50"  src="{{asset('upload/download.png')}}"></td>
                     @else
                       <td><img width="50" height="50"  src="{{asset("upload/$employees->image")}}" alt=""></td>
                    @endif

                 </tr>


            </table>

        </div>
    </div>
  </div>
@endsection
