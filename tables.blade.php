@extends('layouts.main')

@section('content')
<table class="table">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Nama</th>
      <th scope="col">Hewan Peliharaan</th>
      <th scope="col">Jumlah Hewan</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">1</th>
      <td>Palupi</td>
      <td>Kelinci</td>
      <td>2</td>
    </tr>
    <tr>
      <th scope="row">2</th>
      <td>Komariah</td>
      <td>Kucing</td>
      <td>3</td>
    </tr>
    <tr>
      <th scope="row">3</th>
      <td>Dian</td>
      <td>Kucing</td>
      <td>1</td>
    </tr>
     <tr>
      <th scope="row">4</th>
      <td>Chanda</td>
      <td>Ikan Hias</td>
      <td>5</td>
    </tr>
  </tbody>
</table>
@endsection