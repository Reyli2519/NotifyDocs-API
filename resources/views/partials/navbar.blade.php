<header class="sticky top-0 z-40 border-b border-slate-800/80 bg-[#090d16]/85 backdrop-blur-md">
  <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
    <a href="{{ route('apps.receipts.index') }}" class="flex items-center gap-2.5 text-white font-bold tracking-tight">
      <img
        src="{{ asset('images/bitacoraweb-logo.jpg') }}"
        alt="NotifyDocs API"
        class="h-10 w-10 rounded-xl object-cover ring-1 ring-cyan-400/30 shadow-lg shadow-cyan-500/20"
      />
      <span class="text-base sm:text-lg">NotifyDocs API</span>
    </a>

    <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-300">
      <a href="{{ route('apps.receipts.index') }}" class="hover:text-emerald-400 transition-colors">Consola API</a>
      <a href="#historial-comprobantes" class="hover:text-emerald-400 transition-colors">Comprobantes</a>
      <a href="{{ route('api.receipts.index') }}" target="_blank" rel="noopener noreferrer" class="hover:text-cyan-300 font-mono text-xs transition-colors">/api/v1/comprobantes</a>
    </nav>

    <a href="https://github.com/Reyli2519/NotifyDocs-API" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-700 bg-slate-900/80 px-3 py-2 text-xs font-medium text-slate-200 hover:border-emerald-500/50 hover:text-emerald-300 transition-colors">
      <i data-lucide="github" class="h-3.5 w-3.5"></i>
      GitHub
    </a>
  </div>
</header>
