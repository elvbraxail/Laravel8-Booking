@extends('layouts.main', ['activePage' => 'users', 'titlePage' => 'Detalles del usuario'])

@section('content')
<div class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header card-header-primary">
                        <div class="card-title">Usuarios</div>
                        <p class="card-category">Vista detallada del usuario {{$user->name}}</p>
                    </div>
                    <!-- body -->
                    <div class="card-body">
                        @if (session('success'))
                                <div class="alert alert-success" role="success">
                                    {{session('success')}}
                                </div>
                        @endif
                        <div class="row">
                            <div class="col-md-4">
                                <div class="card card-user">
                                    <div class="card-body">
                                        <p class="card-text">
                                            <div class="author">
                                                <a href="#">
                                                    <img src="{{asset('/img/userAvatar.png')}}" alt="image" class="avatar">
                                                    <h5 class="tittle mt-3">{{$user->name}}</h5>
                                                </a>
                                                <p class="description">
                                                    {{$user->username}} <br>
                                                    {{$user->email }} <br>
                                                    {{$user->created_at}}<br>
                                                    
                                                </p>
                                            </div>
                                        </p>
                                        <div class="card-desciption">
                                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsum repudiandae quisquam vero mollitia, exercitationem velit distinctio ducimus optio dolor architecto aliquam, natus id cupiditate non nulla sunt quae deleniti sequi.
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="button-container">
                                            <button class="btn btn-sm btn-primary">Editar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="col-md-4">
                                <div class="card card-user">
                                    <div class="card-body">
                                        <p class="card-text">
                                            <div class="author">
                                                <a href="#" class="d-flex">
                                                    <img src="{{asset('/img/userAvatar.png')}}" alt="image" class="avatar">
                                                    <h5 class="tittle mx-3">{{$user->name}}</h5>
                                                </a>
                                                <p class="description">
                                                    {{$user->username}} <br>
                                                    {{$user->email }} <br>
                                                    {{$user->created_at}}<br>
                                                    
                                                </p>
                                            </div>
                                        </p>
                                        <div class="card-desciption">
                                            Lorem ipsum dolor sit amet consectetur adipisicing elit. Ipsum repudiandae quisquam vero mollitia, exercitationem velit distinctio ducimus optio dolor architecto aliquam, natus id cupiditate non nulla sunt quae deleniti sequi.
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <div class="button-container">
                                            <a href="{{route('users.index')}}" class="btn btn-sm btn-success mr-3">Volver</a>
                                            <button class="btn btn-sm btn-primary">Editar</button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card card-user">
                                    <div class="card-body">
                                        <table class="table table-bordered table-striped">
                                        <tbody>
                                            <tr>
                                                <th>ID</th>
                                                <td>{{$user->id}}

                                                </td>
                                            </tr>
                                            <tr>
                                            <th>Name</th>
                                            <td>{{ $user->name }}</td>
                                            </tr>
                                            <tr>
                                                <th>Email</th>
                                                <td><span class="badge badge-primary">{{$user->email}}</span></td>
                                            </tr>
                                            <tr>
                                                <th>Username</th>
                                                <td>{!! $user-> username !!}</td>
                                            </tr>
                                            <tr>
                                                <th>Created at</th>
                                                <td><a href="#" target="_blank">{{ $user->created_at }}</a></td>
                                            </tr>
                                            <tr>
                                                <th>Roles</th>
                                                <td>
                                                    @forelse ($user->roles as $role)
                                                        <span class="badge rounded-pill bg-dark text-white">{{ $role->name }}</span>
                                                    @empty
                                                        <span class="badge badge-danger bg-danger">No roles</span>
                                                    @endforelse
                                                </td>
                                            </tr>
                                        </tbody>
                                        </table>
                                    </div>
                                    <div class="card-footer">
                                        <div class="button-container">
                                            <a href="{{route('users.index')}}" class="btn btn-sm btn-success mr-3">Volver</a>
                                            <button class="btn btn-sm btn-primary">Editar</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> <!-- cierre de card-body -->
                </div> <!-- cierre de card -->
            </div> <!-- cierre de col-md-12 -->
        </div> <!-- cierre de row -->
    </div> <!-- cierre de container-fluid -->
</div> <!-- cierre de content -->
@endsection
