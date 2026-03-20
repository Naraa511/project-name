{{-- resources/views/layouts/footer.blade.php --}}
<footer class="bg-[#15803d] text-white">
  <div class="px-4 py-10 mx-auto max-w-7xl sm:px-6 lg:px-10">

    <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">

      {{-- LEFT: Logo + vertical script --}}
      <div class="flex items-start gap-6 lg:flex-col">
        <img
          src="{{ asset('footer_logo.png') }}"
          alt="MULS"
          class="object-contain w-20 h-20"
        />

        {{-- Vertical Mongolian script image (replace file name if yours is different) --}}
        <img
          src="{{ asset('mongol-script.png') }}"
          alt="Mongol script"
          class="object-contain h-44 md:h-52 lg:h-60"
        />
      </div>

      {{-- COLUMN 1 --}}
      <div>
        <h3 class="mb-4 text-lg font-semibold">Бүрэлдэхүүн сургууль</h3>
        <ul class="space-y-2 text-[15px] leading-relaxed text-white/95">
          <li><a href="#" class="hover:underline">Мал эмнэлгийн сургууль</a></li>
          <li><a href="#" class="hover:underline">Мал аж ахуй, Биотехнологийн сургууль</a></li>
          <li><a href="#" class="hover:underline">Инженер технологийн сургууль</a></li>
          <li><a href="#" class="hover:underline">Агроэкологийн сургууль</a></li>
          <li><a href="#" class="hover:underline">Эдийн засаг бизнесийн сургууль</a></li>
          <li><a href="#" class="hover:underline">Хэрэглээний шинжлэх ухааны сургууль</a></li>
        </ul>
      </div>

      {{-- COLUMN 2 --}}
      <div class="space-y-8">
        <div>
          <h3 class="mb-4 text-lg font-semibold">Салбар сургууль</h3>
          <ul class="space-y-2 text-[15px] leading-relaxed text-white/95">
            <li><a href="#" class="hover:underline">Баянхонгор аймаг дахь салбар сургууль</a></li>
            <li><a href="#" class="hover:underline">Дархан-Уул аймаг дахь салбар сургууль</a></li>
          </ul>
        </div>

        <div>
          <h3 class="mb-4 text-lg font-semibold">Харьяа политехникийн коллеж</h3>
          <ul class="space-y-2 text-[15px] leading-relaxed text-white/95">
            <li><a href="#" class="hover:underline">Булган аймаг дахь политехникийн коллеж</a></li>
            <li><a href="#" class="hover:underline">Сэлэнгэ аймаг дахь политехникийн коллеж</a></li>
            <li><a href="#" class="hover:underline">Төв аймаг дахь политехникийн коллеж</a></li>
          </ul>
        </div>
      </div>

      {{-- COLUMN 3: Contact --}}
      <div>
        <h3 class="mb-4 text-lg font-semibold">Холбоо барих</h3>

        <ul class="space-y-3 text-[15px] leading-relaxed text-white/95">
          <li class="flex gap-3">
            {{-- Location icon --}}
            <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M12 22s7-5.2 7-12a7 7 0 10-14 0c0 6.8 7 12 7 12z" stroke="currentColor" stroke-width="2"/>
              <path d="M12 13a3 3 0 100-6 3 3 0 000 6z" stroke="currentColor" stroke-width="2"/>
            </svg>
            <span>17029 Улаанбаатар, Хан-Уул дүүрэг, 22-р хороо, Зайсан</span>
          </li>

          <li class="flex gap-3">
            {{-- Phone icon --}}
            <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M6.5 3h3l1 5-2 1c1 3 3 5 6 6l1-2 5 1v3c0 1-1 2-2 2C10 19 5 14 4.5 5c0-1 1-2 2-2z" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
            </svg>
            <span>976-75107777, 976-11-341377</span>
          </li>

          <li class="flex gap-3">
            {{-- Email icon --}}
            <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M4 6h16v12H4V6z" stroke="currentColor" stroke-width="2"/>
              <path d="M4 7l8 6 8-6" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
            </svg>
            <a href="mailto:international@muls.edu.mn" class="hover:underline">international@muls.edu.mn</a>
          </li>

          <li class="flex gap-3">
            <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M4 6h16v12H4V6z" stroke="currentColor" stroke-width="2"/>
              <path d="M4 7l8 6 8-6" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
            </svg>
            <a href="mailto:info@muls.edu.mn" class="hover:underline">info@muls.edu.mn</a>
          </li>

          <li class="flex gap-3">
            <svg class="w-5 h-5 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <path d="M4 6h16v12H4V6z" stroke="currentColor" stroke-width="2"/>
              <path d="M4 7l8 6 8-6" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/>
            </svg>
            <a href="#" class="hover:underline">Санал хүсэлт илгээх</a>
          </li>
        </ul>

        {{-- Social --}}
        <div class="flex flex-wrap items-center gap-4 mt-6 text-white/95">
          <a href="#" class="inline-flex items-center gap-2 hover:underline">
            <span class="inline-flex items-center justify-center w-6 h-6 rounded bg-white/15">f</span>
            Facebook
          </a>
          <a href="#" class="inline-flex items-center gap-2 hover:underline">
            <span class="inline-flex items-center justify-center w-6 h-6 rounded bg-white/15">▶</span>
            Youtube
          </a>
          <a href="#" class="inline-flex items-center gap-2 hover:underline">
            <span class="inline-flex items-center justify-center w-6 h-6 rounded bg-white/15">⌁</span>
            Instagram
          </a>
        </div>
      </div>

    </div>

    {{-- Bottom small bar --}}
    <div class="flex flex-col gap-2 pt-6 mt-10 text-sm border-t border-white/20 text-white/80 sm:flex-row sm:items-center sm:justify-between">
      <div>© {{ date('Y') }} Монгол Улсын Хөдөө Аж Ахуйн Их Сургууль</div>
      <div class="text-white/70">All rights reserved.</div>
    </div>

  </div>
</footer>