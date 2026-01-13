@extends('layout.app')


@section('contant')
   <div class="container">
    <div class="card p-3">
        <h5>Update employees <a class="float-end" href="{{route("employees.index")}}">Back</a></h5>
        <div class="card-body">
            <form method="GET" action="{{route("employees.update" , $update_row->id)}}" enctype="multipart/form-data">
                 @csrf

                <div class="form-group mb-2">
                    <input name="name" value="{{ old('name') }}" type="text" placeholder="Enter Your Name" class="form-control @error('name') is-invalid @enderror">
                    @error('name')
                       <div class="alert alert-danger"><p> please check your name your name invalid </p></div>
                    @enderror
                </div>

                <div class="form-group mb-2">
                    <input name="salary" type="Number"  value="{{ old('salary') }}" placeholder="Enter Your salary" class="form-control @error('salary') is-invalid @enderror ">
                     @error('salary')
                       <div class="alert alert-danger"><p> please check your salary your salary invalid </p></div>
                    @enderror
                </div>

                <div class="form-group mb-2">
                    <input name='image' type="file" placeholder="Enter Your image" class="form-control ">
                          @error('image')
                            <div class="alert alert-danger"><p> please check your image your image invalid </p></div>
                         @enderror
                </div>


                <div class="form-group mb-2">
                    <select name="department"  id=""  class="form-select @error("department") is-invalid @enderror">
                        <option disabled selected value="">select Derpartment</option>

                        @foreach ($department as $item)
                        @if ($item->id == $update_row->department_id)
                            <option selected disabled value="{{$item->id}}">{{$item->name}}</option>
                        @endif
                            <option value="{{$item->id}}">{{$item->name}}</option>
                        @endforeach

                    </select>
                     @error('department')
                       <div class="alert alert-danger"><p> please check your department your department invalid </p></div>
                    @enderror
                </div>

                <div class="d-grid my-3">
                    <button class="btn btn-info text-light">Create New</button>

                </div>

            </form>
        </div>
    </div>
   </div>

@endsection
