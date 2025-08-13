<footer class="bg-gradient-to-tr from-gray-900 via-gray-800 to-gray-900 text-gray-300 py-16 mt-16 animate-fadeIn">
  <div class="container mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-10 px-6">

    <!-- Sobre a empresa -->
    <div>
      <h3 class="text-white font-extrabold text-2xl mb-5 tracking-wide">MinhaMarca</h3>
      <p class="text-sm leading-relaxed max-w-[280px]">
        Sua empresa confiável para soluções digitais modernas e eficientes. Transformamos ideias em realidade!
      </p>
    </div>

    <!-- Links úteis -->
    <div>
      <h4 class="text-white font-semibold mb-5 text-lg">Links úteis</h4>
      <ul class="space-y-3 text-sm">
        <li>
          <a href="{{ url('/') }}" class="group hover:text-indigo-500 transition flex items-center gap-2">
            <span class="group-hover:translate-x-1 transition-transform">🏠</span> Home
          </a>
        </li>
        <li>
          <a href="{{ url('/about') }}" class="group hover:text-indigo-500 transition flex items-center gap-2">
            <span class="group-hover:translate-x-1 transition-transform">ℹ️</span> Sobre
          </a>
        </li>
        <li>
          <a href="{{ url('/contact') }}" class="group hover:text-indigo-500 transition flex items-center gap-2">
            <span class="group-hover:translate-x-1 transition-transform">📞</span> Contato
          </a>
        </li>
        <li>
          <a href="{{ url('/privacy') }}" class="group hover:text-indigo-500 transition flex items-center gap-2">
            <span class="group-hover:translate-x-1 transition-transform">🔒</span> Política de Privacidade
          </a>
        </li>
        <li>
          <a href="{{ url('/terms') }}" class="group hover:text-indigo-500 transition flex items-center gap-2">
            <span class="group-hover:translate-x-1 transition-transform">📜</span> Termos de Uso
          </a>
        </li>
        <li>
          <a href="{{ url('/cookies') }}" class="group hover:text-indigo-500 transition flex items-center gap-2">
            <span class="group-hover:translate-x-1 transition-transform">🍪</span> Cookies
          </a>
        </li>
        <li>
          <a href="{{ url('/sitemap.xml') }}" class="group hover:text-indigo-500 transition flex items-center gap-2">
            <span class="group-hover:translate-x-1 transition-transform">🗺️</span> Sitemap
          </a>
        </li>
      </ul>
    </div>

    <!-- Contato -->
    <div>
      <h4 class="text-white font-semibold mb-5 text-lg">Contato</h4>
      <address class="not-italic text-sm space-y-3 max-w-[280px]">
        <p>Rua Exemplo, 123<br />Cidade, Estado, CEP</p>
        <p>Telefone: <a href="tel:+5511999999999" class="hover:text-indigo-500 transition underline">+55 (11) 99999-9999</a></p>
        <p>Email: <a href="mailto:contato@minhamarca.com" class="hover:text-indigo-500 transition underline">contato@minhamarca.com</a></p>
      </address>
    </div>

    <!-- Redes sociais -->
    <div>
      <h4 class="text-white font-semibold mb-5 text-lg">Siga-nos</h4>
      <div class="flex space-x-6 text-3xl">
        <a href="#" aria-label="Facebook" class="hover:text-indigo-500 transition transform hover:-translate-y-1" target="_blank" rel="noopener">
          <!-- Facebook SVG -->
          <svg fill="currentColor" viewBox="0 0 24 24" class="w-7 h-7" xmlns="http://www.w3.org/2000/svg">
            <path d="M22.675 0h-21.35C.6 0 0 .6 0 1.342v21.317C0 23.4.6 24 1.325 24H12.82v-9.294H9.692v-3.622h3.127V8.413c0-3.1 1.893-4.788 4.657-4.788 1.325 0 2.464.1 2.797.143v3.24h-1.917c-1.504 0-1.796.715-1.796 1.763v2.31h3.59l-.467 3.622h-3.123V24h6.116C23.4 24 24 23.4 24 22.658V1.342C24 .6 23.4 0 22.675 0z"/>
          </svg>
        </a>
        <a href="#" aria-label="Twitter" class="hover:text-indigo-500 transition transform hover:-translate-y-1" target="_blank" rel="noopener">
          <!-- Twitter SVG -->
          <svg fill="currentColor" viewBox="0 0 24 24" class="w-7 h-7" xmlns="http://www.w3.org/2000/svg">
            <path d="M23.954 4.569c-.885.39-1.83.654-2.825.775a4.932 4.932 0 0 0 2.163-2.724 9.864 9.864 0 0 1-3.127 1.195 4.916 4.916 0 0 0-8.38 4.482A13.953 13.953 0 0 1 1.671 3.149a4.917 4.917 0 0 0 1.523 6.555 4.902 4.902 0 0 1-2.228-.616v.061a4.92 4.92 0 0 0 3.946 4.827 4.934 4.934 0 0 1-2.224.085 4.923 4.923 0 0 0 4.59 3.416 9.867 9.867 0 0 1-6.102 2.102c-.395 0-.786-.023-1.17-.067a13.94 13.94 0 0 0 7.548 2.209c9.056 0 14.002-7.513 14.002-14.028 0-.213-.005-.425-.014-.636A9.936 9.936 0 0 0 24 4.59z"/>
          </svg>
        </a>
        <a href="#" aria-label="Instagram" class="hover:text-indigo-500 transition transform hover:-translate-y-1" target="_blank" rel="noopener">
          <!-- Instagram SVG -->
          <svg fill="currentColor" viewBox="0 0 24 24" class="w-7 h-7" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5A4.25 4.25 0 0 0 7.75 20.5h8.5a4.25 4.25 0 0 0 4.25-4.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5zm8.75 3a1 1 0 1 1 0 2 1 1 0 0 1 0-2zm-4.25 2.75a4.5 4.5 0 1 1 0 9 4.5 4.5 0 0 1 0-9zm0 1.5a3 3 0 1 0 0 6 3 3 0 0 0 0-6z"/>
          </svg>
        </a>
      </div>
    </div>

  </div>

  <div class="mt-16 border-t border-gray-700 pt-6 text-center text-xs text-gray-500 select-none">
    © 2025 MinhaMarca. Todos os direitos reservados.
  </div>
</footer>

<style>
  @keyframes fadeIn {
    from {opacity: 0; transform: translateY(15px);}
    to {opacity: 1; transform: translateY(0);}
  }
  .animate-fadeIn {
    animation: fadeIn 1s ease forwards;
  }
</style>
