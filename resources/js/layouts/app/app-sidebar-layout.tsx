import { usePage } from '@inertiajs/react';
import { ClinicSidebar } from '@/components/clinic/clinic-sidebar';
import { ClinicTopbar } from '@/components/clinic/clinic-topbar';
import { SidebarInset, SidebarProvider } from '@/components/ui/sidebar';
import type { AppLayoutProps } from '@/types';

export default function AppSidebarLayout({ children }: AppLayoutProps) {
    const { sidebarOpen } = usePage().props;

    return (
        <SidebarProvider defaultOpen={sidebarOpen}>
            <ClinicSidebar />
            <SidebarInset className="min-w-0 overflow-x-clip bg-background">
                <ClinicTopbar />
                <div className="mx-auto w-full max-w-[1600px] flex-1 p-4 md:p-6">
                    {children}
                </div>
            </SidebarInset>
        </SidebarProvider>
    );
}
