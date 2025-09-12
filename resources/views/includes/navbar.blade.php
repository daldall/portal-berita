<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    {{-- Navbar --}}
    <div class="container-fluid bg-faded fh5co_padd_mediya padding_786">
        <div class="container padding_786">
            <nav class="navbar navbar-toggleable-md navbar-light">
                <button class="navbar-toggler navbar-toggler-right mt-3" type="button" data-toggle="collapse"
                    data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                    aria-expanded="false" aria-label="Toggle navigation">
                    <span class="fa fa-bars"></span>
                </button>

                <a class="navbar-brand" href="/">
                    <img src="{{ asset('template/images/logo.png') }}" style="width:100px;" alt="img" />
                </a>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mr-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="/">Home <span class="sr-only">(current)</span></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/about">About <span class="sr-only">(current)</span></a>
                        </li>

                        @auth

                        <li class="nav-item dropdown">
                        @if(auth()->check() && in_array(auth()->user()->role, ['editor', 'admin']))
                            <a class="nav-link dropdown-toggle" href="#" id="dropdownMenuButton2"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Kategori <span class="sr-only">(current)</span>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink_1">
                                <a class="dropdown-item" href="{{ route('categories.index') }}">Tampil Kategori</a>
                                <a class="dropdown-item" href="{{ route('categories.create') }}">Tambah Kategori</a>
                            </div>
                        </li>
                        @endif

                        
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="dropdownMenuButton2"
                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Berita <span class="sr-only">(current)</span>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="dropdownMenuLink_1">
                                <a class="dropdown-item" href="/news">Tampil Berita</a>
                                @if(auth()->check() && in_array(auth()->user()->role, ['editor', 'admin']))
                                <a class="dropdown-item" href="/news/create">Tambah Berita</a>
                                @endif
                            </div>
                        </li>
                        @endauth

                        @if(auth()->check() && auth()->user()->role == 'admin')
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="roleDropdown"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                Role <span class="sr-only">(current)</span>
                            </a>
                            <div class="dropdown-menu" aria-labelledby="roleDropdown">
                                <a class="dropdown-item" href="{{ route('roles.index') }}">Role Dashboard</a>
                                <a class="dropdown-item" href="{{ route('roles.create') }}">Edit Role</a>
                            </div>
                        </li>
                        @endif


                        @guest
                        <li class="nav-item">
                                <a class="nav-link bg-primary" href="/login" style="color: white">Login
                                    <span class="sr-only">(current)</span>
                                </a>
                        </li>

                        <li class="nav-item">
                                <a class="nav-link bg-primary" href="/register" style="color: white">Register
                                    <span class="sr-only">(current)</span>
                                </a>
                        </li>
                        @endguest

                        @auth
                        <a class="nav-link bg-danger" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                        @endauth
                    </ul>
                </div>
            </nav>
        </div>
    </div>
    {{-- End Navbar --}}
</body>

</html>