@if (session('success'))
  <div class="mb-4 rounded-lg border border-konter-success/30 bg-konter-success/10 p-3 text-sm text-konter-success">
    {{ session('success') }}
  </div>
@endif

@if (session('error'))
  <div class="mb-4 rounded-lg border border-konter-danger/30 bg-konter-danger/10 p-3 text-sm text-konter-danger">
    {{ session('error') }}
  </div>
@endif
