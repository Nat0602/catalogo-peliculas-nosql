<!DOCTYPE html>
<html>

<head>

<title>Catálogo Películas</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

body{
background:linear-gradient(135deg,#141E30,#243B55);
min-height:100vh;
font-family:'Segoe UI';
}

.glass{
background:rgba(255,255,255,0.08);
backdrop-filter:blur(14px);
border-radius:20px;
box-shadow:0 8px 32px rgba(0,0,0,.35);
color:white;
}

.table{
color:white;
}

.btn{
border-radius:12px;
}

.navbar{
background:rgba(0,0,0,.35);
backdrop-filter:blur(10px);
}

footer{
color:white;
opacity:.7;
}

</style>

</head>

<body>

@if(session('success'))

<script>

Swal.fire({
icon:'success',
title:'Operación Exitosa',
text:'{{ session("success") }}',
timer:1700,
showConfirmButton:false
})

</script>

@endif

@if(session('error'))

<script>

Swal.fire({
icon:'error',
title:'Error',
text:'{{ session("error") }}'
})

</script>

@endif

<nav class="navbar navbar-expand-lg navbar-dark shadow">

<div class="container">

<a class="navbar-brand fw-bold">

🎬 Catálogo Películas NoSQL

</a>

</div>

</nav>

<div class="container py-5">

@if($errors->any())

<div class="alert alert-danger">

<ul>

@foreach($errors->all() as $error)

<li>{{$error}}</li>

@endforeach

</ul>

</div>

@endif

<div class="glass p-4">

<div class="d-flex justify-content-between align-items-center mb-4">

<h1 class="fw-bold">

<i class="bi bi-film"></i>

Películas Registradas

</h1>

<button
class="btn btn-success shadow"
data-bs-toggle="modal"
data-bs-target="#crearModal">

<i class="bi bi-plus-circle"></i>

Agregar Película

</button>

<input
type="text"
id="buscador"

class="form-control w-25"

placeholder="Buscar película...">

</div>

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead>

<tr>
<th>ID</th>
<th>Título</th>
<th>Director</th>
<th>Género</th>
<th>Acciones</th>
</tr>

</thead>

<tbody id="tablaPeliculas">

@foreach($peliculas as $pelicula)

<tr>

<td>{{ substr($pelicula->id,0,8) }}</td>

<td>{{$pelicula->titulo}}</td>

<td>{{$pelicula->director}}</td>

<td>

<span class="badge bg-primary">

{{$pelicula->genero}}

</span>

</td>

<td>

<button
class="btn btn-outline-warning btn-sm"
data-bs-toggle="modal"
data-bs-target="#editar{{$pelicula->id}}">

<i class="bi bi-pencil-square"></i>

</button>

<form
action="/eliminar/{{$pelicula->id}}"
method="POST"
class="d-inline formulario-eliminar">

@csrf
@method('DELETE')

<button
type="submit"
class="btn btn-danger btn-sm">

<i class="bi bi-trash3"></i>

</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

</div>

{{-- MODALES EDITAR --}}

@foreach($peliculas as $pelicula)

<div
class="modal fade"
id="editar{{$pelicula->id}}"
tabindex="-1">

<div class="modal-dialog modal-dialog-centered">

<div class="modal-content bg-dark text-white rounded-4 border-0">

<form
action="/editar/{{$pelicula->id}}"
method="POST">

@csrf
@method('PUT')

<div class="modal-header border-secondary">

<h5 class="modal-title">

<i class="bi bi-pencil-square"></i>

Editar Película

</h5>

<button
type="button"
class="btn-close btn-close-white"
data-bs-dismiss="modal">

</button>

</div>

<div class="modal-body">

<label class="form-label">

Título

</label>

<input
type="text"
name="titulo"
class="form-control mb-3"
value="{{$pelicula->titulo}}"
required>

<label class="form-label">

Director

</label>

<input
type="text"
name="director"
class="form-control mb-3"
value="{{$pelicula->director}}"
required>

<label class="form-label">

Género

</label>

<input
type="text"
name="genero"
class="form-control"
value="{{$pelicula->genero}}"
required>

</div>

<div class="modal-footer border-secondary">

<button
type="button"
class="btn btn-secondary"
data-bs-dismiss="modal">

Cancelar

</button>

<button
type="submit"
class="btn btn-success">

Guardar Cambios

</button>

</div>

</form>

</div>

</div>

</div>

@endforeach

{{-- MODAL CREAR --}}

<div class="modal fade" id="crearModal">

<div class="modal-dialog">

<div class="modal-content">

<form action="/guardar" method="POST">

@csrf

<div class="modal-header">

<h5>Agregar Película</h5>

</div>

<div class="modal-body">

<input
name="titulo"
class="form-control mb-3"
placeholder="Título">

<input
name="director"
class="form-control mb-3"
placeholder="Director">

<input
name="genero"
class="form-control"
placeholder="Género">

</div>

<div class="modal-footer">

<button class="btn btn-success">

Guardar

</button>

</div>

</form>

</div>

</div>

</div>

<footer class="text-center py-4">

App para Datos NoSQL • Natalia Diaz Hernandez

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.querySelectorAll('.formulario-eliminar')

.forEach(form=>{

form.addEventListener('submit',function(e){

e.preventDefault();

Swal.fire({

title:'¿Eliminar película?',

text:'Esta acción no se puede deshacer.',

icon:'warning',

showCancelButton:true,

confirmButtonColor:'#dc3545',

cancelButtonColor:'#6c757d',

confirmButtonText:'Sí, eliminar',

cancelButtonText:'Cancelar'

})

.then((result)=>{

if(result.isConfirmed){

form.submit();

}

})

})

})

</script>

<script>

const buscador=document.getElementById('buscador');

buscador.addEventListener('keyup',()=>{

let valor=buscador.value.toLowerCase();

let filas=document.querySelectorAll('#tablaPeliculas tr');

filas.forEach(fila=>{

fila.style.display=

fila.textContent.toLowerCase()

.includes(valor)

?''

:'none';

});

});

</script>

</body>

</html>