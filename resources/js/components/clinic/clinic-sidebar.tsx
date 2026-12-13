import { Link } from '@inertiajs/react';
import { LayoutGrid, Settings, Smartphone } from 'lucide-react';
import { BrandLogo } from '@/components/clinic/brand-logo';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarGroup,
    SidebarGroupLabel,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { useCurrentUrl } from '@/hooks/use-current-url';
import { clinicModules, clinicNavGroups } from '@/lib/clinic-modules';
import { dashboard } from '@/routes';
import { edit as editProfile } from '@/routes/profile';
import type { NavItem } from '@/types';

const activeClasses =
    'h-10 gap-3 rounded-lg px-3 text-[13px] font-medium data-[active=true]:bg-sidebar-primary data-[active=true]:text-sidebar-primary-foreground data-[active=true]:shadow-md data-[active=true]:shadow-primary/25';

function NavLinks({ items }: { items: NavItem[] }) {
    const { isCurrentOrParentUrl } = useCurrentUrl();

    return (
        <SidebarMenu className="gap-1">
            {items.map((item) => (
                <SidebarMenuItem key={item.title}>
                    <SidebarMenuButton
                        asChild
                        isActive={isCurrentOrParentUrl(item.href)}
                        tooltip={{ children: item.title }}
                        className={activeClasses}
                    >
                        <Link href={item.href} prefetch>
                            {item.icon && <item.icon />}
                            <span>{item.title}</span>
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            ))}
        </SidebarMenu>
    );
}

export function ClinicSidebar() {
    return (
        <Sidebar collapsible="icon" className="border-r">
            <SidebarHeader className="px-4 py-5 group-data-[collapsible=icon]:px-2">
                <Link href={dashboard()} prefetch>
                    <BrandLogo className="group-data-[collapsible=icon]:hidden" />
                    <BrandLogo
                        compact
                        className="hidden group-data-[collapsible=icon]:flex"
                    />
                </Link>
            </SidebarHeader>

            <SidebarContent>
                <SidebarGroup>
                    <NavLinks
                        items={[
                            {
                                title: 'Tableau de bord',
                                href: dashboard(),
                                icon: LayoutGrid,
                            },
                        ]}
                    />
                </SidebarGroup>
                {clinicNavGroups.map((group) => (
                    <SidebarGroup key={group} className="py-0">
                        <SidebarGroupLabel className="text-[10px] font-semibold tracking-wider uppercase">
                            {group}
                        </SidebarGroupLabel>
                        <NavLinks
                            items={clinicModules
                                .filter((module) => module.group === group)
                                .map((module) => ({
                                    title: module.label,
                                    href: module.href,
                                    icon: module.icon,
                                }))}
                        />
                    </SidebarGroup>
                ))}
                <SidebarGroup>
                    <NavLinks
                        items={[
                            {
                                title: 'Paramètres',
                                href: editProfile(),
                                icon: Settings,
                            },
                        ]}
                    />
                </SidebarGroup>
            </SidebarContent>

            <SidebarFooter className="p-4 group-data-[collapsible=icon]:hidden">
                <div className="rounded-2xl border bg-gradient-to-br from-secondary to-card p-4">
                    <div className="flex items-center gap-2 text-sm font-semibold text-foreground">
                        <Smartphone className="size-4 text-primary" />
                        MediCore AI Mobile
                    </div>
                    <p className="mt-1 text-xs text-muted-foreground">
                        Dossiers patients, rendez-vous et plus encore, partout.
                    </p>
                </div>
                <p className="px-1 text-[11px] text-muted-foreground">
                    © {new Date().getFullYear()} MediCore AI
                </p>
            </SidebarFooter>
        </Sidebar>
    );
}
