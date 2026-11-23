@if(config('services.turnstile.enabled') && config('services.turnstile.site_key'))
@php($turnstileAction = app(\App\Services\TurnstileService::class)->actionForRoute(request()->route()?->getName()))
<script>
(() => {
    if (window.RistoraTurnstile) return;
    const api = window.RistoraTurnstile = {
        widgets: new Map(),
        render(root = document) {
            if (location.pathname === '/manage' || location.pathname.startsWith('/manage/')) return;
            const routeAction = @js($turnstileAction);
            root.querySelectorAll('form[method="POST" i]:not([data-turnstile-ignore])').forEach((form) => {
                if (!routeAction) return;
                if (form.querySelector('[data-turnstile-widget]') || form.hasAttribute('wire:submit') || form.hasAttribute('wire:submit.prevent')) return;
                const field = document.createElement('div');
                field.className = 'turnstile-field'; field.dataset.turnstileWidget = ''; field.dataset.sitekey = @js(config('services.turnstile.site_key')); field.dataset.action = routeAction;
                const submit = form.querySelector('[type="submit"], button:not([type])');
                submit ? form.insertBefore(field, submit) : form.appendChild(field);
            });
            root.querySelectorAll('[data-turnstile-widget]').forEach((field) => {
                if (api.widgets.has(field) || !window.turnstile) return;
                const id = turnstile.render(field, {
                    sitekey: field.dataset.sitekey || @js(config('services.turnstile.site_key')),
                    action: field.dataset.action,
                    callback(token) {
                        const component = field.closest('[wire\\:id]');
                        if (field.dataset.wireModel && component && window.Livewire) Livewire.find(component.getAttribute('wire:id')).set(field.dataset.wireModel, token, false);
                    },
                    'expired-callback'() {
                        const component = field.closest('[wire\\:id]');
                        if (field.dataset.wireModel && component && window.Livewire) Livewire.find(component.getAttribute('wire:id')).set(field.dataset.wireModel, '', false);
                    }
                });
                api.widgets.set(field, id);
            });
        },
        reset() {
            api.widgets.forEach((id, field) => field.isConnected && window.turnstile ? turnstile.reset(id) : api.widgets.delete(field));
            api.render();
        }
    };
    window.ristoraTurnstileLoaded = () => api.render();
    new MutationObserver(() => api.render()).observe(document.documentElement, {childList: true, subtree: true});
    window.addEventListener('turnstile-reset', () => api.reset());
    document.addEventListener('livewire:navigated', () => api.render());
    document.addEventListener('DOMContentLoaded', () => api.render());
})();
</script>
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js?onload=ristoraTurnstileLoaded&render=explicit" async defer></script>
@endif
