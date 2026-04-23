<form action="/roster/update/{{ $roster->id }}" method="POST">
@csrf
<input name="nama_kelas" value="{{ $roster->nama_kelas }}"><br>
<input name="hari" value="{{ $roster->hari }}"><br>
<input name="jam" value="{{ $roster->jam }}"><br>
<input name="mata_pelajaran" value="{{ $roster->mata_pelajaran }}"><br>
<input name="guru" value="{{ $roster->guru }}"><br>
<button type="submit">Update</button>
</form>