<x-guest-layout>
    <div class="w-full max-w-md">
        <div class=" p-6">
            <div class="mb-6">
                <h1 class="text-xl font-semibold text-konter-text">Login Internal Konter</h1>
                <p class="text-sm text-konter-muted mt-1">Masuk sesuai role: Admin / Kasir</p>
            </div>

            @if ($errors->any())
                <div class="mb-4 rounded-lg border border-konter-border bg-white p-3 text-sm text-konter-danger">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="text-sm font-medium text-konter-text">Email</label>
                    <input name="email" type="email" value="{{ old('email') }}" class="input-base mt-1 w-full"
                        required autofocus>
                </div>

                <div>
                    <label class="text-sm font-medium text-konter-text">Password</label>
                    <input name="password" type="password" class="input-base mt-1 w-full" required>
                </div>

                <div class="pt-2">
                    <button class="btn-primary w-full">Login</button>
                </div>

            </form>
        </div>
    </div>
</x-guest-layout>
