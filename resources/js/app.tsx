import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { Toaster } from '@/components/ui/sonner';
import { TooltipProvider } from '@/components/ui/tooltip';
import { initializeTheme } from '@/hooks/use-appearance';
import AppLayout from '@/layouts/app-layout';
import AuthLayout from '@/layouts/auth-layout';
import SettingsLayout from '@/layouts/settings/layout';

const appName = import.meta.env.VITE_APP_NAME || 'MediCore AI';

void (createInertiaApp as any)({
    resolve: async (name: string) => {
        const page = (await resolvePageComponent(
            `./pages/${name}.tsx`,
            import.meta.glob('./pages/**/*.{js,jsx,ts,tsx}'),
        )) as { default: any };

        const component = page.default;

        if (name === 'welcome') {
            component.layout = null;
        } else if (name.startsWith('auth/')) {
            component.layout = AuthLayout;
        } else if (name.startsWith('settings/')) {
            component.layout = [AppLayout, SettingsLayout];
        } else {
            component.layout = AppLayout;
        }

        return component;
    },
    title: (title: string) => (title ? `${title} - ${appName}` : appName),
    setup({ el, App, props }: { el: HTMLElement; App: any; props: any }) {
        createRoot(el).render(
            <TooltipProvider delayDuration={0}>
                <App {...props} />
                <Toaster />
            </TooltipProvider>,
        );
    },
    progress: {
        color: '#0878df',
    },
});

initializeTheme();
