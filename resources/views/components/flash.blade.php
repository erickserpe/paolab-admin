@if (session('sucesso'))
    <div class="mb-6 rounded-xl border border-green-700/20 bg-green-50 px-4 py-3 text-sm text-green-900">✓ {{ session('sucesso') }}</div>
@endif
@if (session('erro'))
    <div class="mb-6 rounded-xl border border-red-700/20 bg-red-50 px-4 py-3 text-sm text-red-900">⚠ {{ session('erro') }}</div>
@endif
