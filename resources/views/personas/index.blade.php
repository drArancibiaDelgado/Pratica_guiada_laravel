@extends('layouts.app') 
@section('title','Listado de Cursos') 
@section('content') 
<h1 class="text-2xl font-bold mb-4">Personas</h1> 
<a href="{{ route('cursos.create') }}" class="bg-blue-500 text-white px-4 py-2  rounded">Nuevo Persona</a> 
<table class="table-auto w-full mt-4 border"> 
    <thead> 
    <tr class="bg-gray-200"> 
    <th class="px-4 py-2">Nombre</th> 
    <th class="px-4 py-2">Email</th> 
    <th class="px-4 py-2">Phone</th> 
    <th class="px-4 py-2">Profesion</th>
    </tr> 
    </thead> 
    <tbody> 
    @foreach($personas as $persona) 
    <tr> 
    <td class="border px-4 py-2">{{ $persona->nombre }}</td> 
    <td class="border px-4 py-2">{{ $persona->email }}</td>  
    <td class="border px-4 py-2">{{ $persona->phone }}</td> 
    <td class="border px-4 py-2">{{ $persona->profesion }}</td> 
    </tr> 
    @endforeach 
    </tbody> 
</table> 
@endsection 
