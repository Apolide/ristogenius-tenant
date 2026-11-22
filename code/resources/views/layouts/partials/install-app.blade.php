<div
  data-pwa-install-dialog
  class="fixed inset-0 hidden items-center justify-center p-4"
  style="z-index: 9999; background-color: rgb(0 0 0 / 60%);"
  role="dialog"
  aria-modal="true"
  aria-labelledby="pwa-install-title"
>
  <div class="w-full max-w-lg overflow-y-auto rounded-xl bg-white p-6 text-defaulttextcolor shadow-2xl dark:bg-bodybg dark:text-white" style="max-height: calc(100dvh - 2rem);">
    <div class="flex items-start justify-between gap-4">
      <div>
        <p class="text-xs font-semibold uppercase tracking-wide text-primary">Ristora.app</p>
        <h2 id="pwa-install-title" class="mt-1 text-xl font-semibold">{{ __('pwa.install_title') }}</h2>
      </div>
      <button
        type="button"
        data-pwa-install-close
        class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-light text-defaulttextcolor hover:bg-gray-200 dark:bg-bodybg2 dark:text-white"
        aria-label="{{ __('pwa.close') }}"
      >
        <i class="bx bx-x text-2xl" aria-hidden="true"></i>
      </button>
    </div>

    <p class="mt-4 text-sm leading-6 text-textmuted dark:text-white/70">{{ __('pwa.install_intro') }}</p>

    <section data-pwa-apple-mobile class="mt-5 hidden">
      <h3 class="font-semibold">{{ __('pwa.apple_mobile_title') }}</h3>
      <ol class="mt-3 space-y-3 text-sm leading-6">
        <li class="flex gap-3"><span class="font-semibold text-primary">1.</span><span>{{ __('pwa.apple_mobile_share') }} <i class="bx bx-share-alt mx-1" aria-hidden="true"></i></span></li>
        <li class="flex gap-3"><span class="font-semibold text-primary">2.</span><span>{{ __('pwa.apple_mobile_home') }}</span></li>
        <li class="flex gap-3"><span class="font-semibold text-primary">3.</span><span>{{ __('pwa.apple_mobile_add') }}</span></li>
      </ol>
      <p class="mt-4 rounded-md bg-light p-3 text-sm leading-6 dark:bg-bodybg2">{{ __('pwa.apple_mobile_safari_fallback') }}</p>
    </section>

    <section data-pwa-mac-safari class="mt-5 hidden">
      <h3 class="font-semibold">{{ __('pwa.mac_title') }}</h3>
      <ol class="mt-3 space-y-3 text-sm leading-6">
        <li class="flex gap-3"><span class="font-semibold text-primary">1.</span><span>{{ __('pwa.mac_file_menu') }}</span></li>
        <li class="flex gap-3"><span class="font-semibold text-primary">2.</span><span>{{ __('pwa.mac_add') }}</span></li>
      </ol>
    </section>

    <section data-pwa-generic class="mt-5 hidden">
      <h3 class="font-semibold">{{ __('pwa.generic_title') }}</h3>
      <ol class="mt-3 space-y-3 text-sm leading-6">
        <li class="flex gap-3"><span class="font-semibold text-primary">1.</span><span>{{ __('pwa.generic_menu') }}</span></li>
        <li class="flex gap-3"><span class="font-semibold text-primary">2.</span><span>{{ __('pwa.generic_install') }}</span></li>
      </ol>
      <p class="mt-4 rounded-md bg-light p-3 text-sm leading-6 dark:bg-bodybg2">{{ __('pwa.generic_unavailable') }}</p>
    </section>

    <button type="button" data-pwa-install-close class="ti-btn ti-btn-primary-full mt-6 w-full">
      {{ __('pwa.understood') }}
    </button>
  </div>
</div>

<script>
  (() => {
    if (window.RistoraInstall) return;

    const dialog = document.querySelector('[data-pwa-install-dialog]');
    const installButtons = () => [...document.querySelectorAll('[data-pwa-install]')];
    const userAgent = navigator.userAgent || '';
    const isAppleMobile = /iPad|iPhone|iPod/.test(userAgent)
      || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    const isMacSafari = (/Macintosh|Mac OS X/.test(userAgent) || navigator.platform === 'MacIntel')
      && /Safari/.test(userAgent)
      && !/Chrome|Chromium|CriOS|FxiOS|EdgiOS|OPR|Android/.test(userAgent);
    const isInstalled = () => window.matchMedia('(display-mode: standalone)').matches
      || window.navigator.standalone === true;
    let deferredInstallPrompt = null;
    let previouslyFocused = null;

    const setButtonVisibility = () => {
      const visible = !isInstalled();
      installButtons().forEach(button => {
        button.classList.toggle('hidden', !visible);
        button.classList.toggle('flex', visible);
      });
    };

    const closeInstructions = () => {
      if (!dialog) return;
      const wasOpen = !dialog.classList.contains('hidden');
      dialog.classList.add('hidden');
      dialog.classList.remove('flex');
      if (wasOpen) {
        document.documentElement.classList.remove('overflow-hidden');
        previouslyFocused?.focus();
      }
      previouslyFocused = null;
    };

    const openInstructions = () => {
      if (!dialog) return;
      previouslyFocused = document.activeElement;
      dialog.querySelector('[data-pwa-apple-mobile]')?.classList.toggle('hidden', !isAppleMobile);
      dialog.querySelector('[data-pwa-mac-safari]')?.classList.toggle('hidden', !isMacSafari || isAppleMobile);
      dialog.querySelector('[data-pwa-generic]')?.classList.toggle('hidden', isAppleMobile || isMacSafari);
      dialog.classList.remove('hidden');
      dialog.classList.add('flex');
      document.documentElement.classList.add('overflow-hidden');
      dialog.querySelector('[data-pwa-install-close]')?.focus();
    };

    const install = async () => {
      if (isInstalled()) {
        setButtonVisibility();
        return;
      }

      if (!deferredInstallPrompt) {
        openInstructions();
        return;
      }

      const prompt = deferredInstallPrompt;
      deferredInstallPrompt = null;

      try {
        await prompt.prompt();
        await prompt.userChoice;
      } catch {
        openInstructions();
      }
    };

    window.RistoraInstall = { install, isInstalled, openInstructions, closeInstructions };

    window.addEventListener('beforeinstallprompt', event => {
      event.preventDefault();
      deferredInstallPrompt = event;
      setButtonVisibility();
    });

    window.addEventListener('appinstalled', () => {
      deferredInstallPrompt = null;
      setButtonVisibility();
      closeInstructions();
    });

    document.addEventListener('click', event => {
      if (event.target.closest('[data-pwa-install]')) {
        event.preventDefault();
        install();
        return;
      }

      if (event.target.closest('[data-pwa-install-close]') || event.target === dialog) {
        closeInstructions();
      }
    });

    document.addEventListener('keydown', event => {
      if (event.key === 'Escape' && !dialog?.classList.contains('hidden')) closeInstructions();
    });

    setButtonVisibility();
  })();
</script>
