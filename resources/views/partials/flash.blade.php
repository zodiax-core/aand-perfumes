@if (session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if (session('error'))
  <div class="alert alert-error">{{ session('error') }}</div>
@endif
@if (session('info'))
  <div class="alert alert-info">{{ session('info') }}</div>
@endif
@if ($errors->any())
  @foreach ($errors->all() as $err)
    <div class="alert alert-error">{{ $err }}</div>
  @endforeach
@endif
