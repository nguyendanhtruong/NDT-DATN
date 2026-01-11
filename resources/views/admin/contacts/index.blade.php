@extends('admin.layouts.admin')
@section('title','Liên hệ')

@section('content')
<h1 class="text-2xl font-bold mb-6">Liên hệ khách hàng</h1>

<table class="w-full bg-white rounded shadow">
@foreach($contacts as $c)
<tr class="border-b">
<td class="p-3">{{ $c->name }}</td>
<td>{{ $c->email }}</td>
<td>{{ ucfirst($c->status) }}</td>
<td>
<a href="{{ route('admin.contacts.show',$c) }}" class="text-blue-600">
Xem
</a>
</td>
</tr>
@endforeach
</table>
@endsection
