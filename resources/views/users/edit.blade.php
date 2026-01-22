@extends('template.default')
@section('content')

<div class="row">
    <div class="col-12">
        <div class="card card-warning card-outline mb-4">
            <div class="card-header">
                <h1>{{ auth()->user()->name }}</h1>
                <div class="card-title">Update User</div>
                 </div>
                 <form action="{{ url('/users/'.$user_update->id) }}" enctype="multipart/form-data" method="post">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class>
                            <input type="file" name="file">
                        </div>
                        <div class="row mb-3">
                            <label for="inputName3" class="col-sm-2 col-form-label">Name</label>
                            <div class="col-sm-10">
                                 <input type="name" name="name" class="form-control" id="inputName3" value="{{ $user_update->name }}">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputEmail3" class="col-sm-2 col-form-label">Email</label>
                            <div class="col-sm-10">
                                <input type="email" name="email"  class="form-control" id="inputEmail3" value="{{ $user_update->email }}">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="inputPassword3" class="col-sm-2 col-form-label">Password</label>
                            <div class="col-sm-10">
                                <input type="password" name="password" class="form-control" id="inputPassword3" value="{{ $user_update->password }}">
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-success">บันทึก</button>
                        <button type="reset" class="btn float-end">ยกเลิก</button>
                    </div>
                </form>
            </div>
        </div>
        @include('users.table')
    </div>
@endsection
                                
                            
                            


         