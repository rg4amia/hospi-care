import { Link, usePage } from '@inertiajs/react';
import { Bell, ChevronDown, MessageSquare, Plus, Search } from 'lucide-react';
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { SidebarTrigger } from '@/components/ui/sidebar';
import { UserMenuContent } from '@/components/user-menu-content';
import { useInitials } from '@/hooks/use-initials';
import { clinicModules } from '@/lib/clinic-modules';
import clinicRoutes from '@/routes/clinic';

const quickCreateSlugs = ['patients', 'appointments', 'consultations', 'billing'];

export function ClinicTopbar() {
    const { auth } = usePage().props;
    const getInitials = useInitials();

    return (
        <header className="sticky top-0 z-20 flex h-16 shrink-0 items-center gap-3 border-b bg-background/90 px-4 backdrop-blur md:px-6">
            <SidebarTrigger className="-ml-1" />

            <label className="relative hidden w-full max-w-md items-center sm:flex">
                <Search className="absolute left-3 size-4 text-muted-foreground" />
                <input
                    type="search"
                    placeholder="Rechercher patients, rendez-vous, rapports…"
                    className="h-10 w-full rounded-xl border bg-card pr-14 pl-9 text-sm outline-none placeholder:text-muted-foreground focus:border-ring focus:ring-3 focus:ring-ring/15"
                />
                <kbd className="absolute right-3 rounded border bg-muted px-1.5 py-0.5 text-[10px] text-muted-foreground">
                    ⌘ K
                </kbd>
            </label>

            <div className="ml-auto flex items-center gap-1.5">
                <DropdownMenu>
                    <DropdownMenuTrigger asChild>
                        <Button
                            size="icon"
                            className="size-9 rounded-full"
                            aria-label="Créer"
                        >
                            <Plus className="size-5" />
                        </Button>
                    </DropdownMenuTrigger>
                    <DropdownMenuContent align="end" className="w-52">
                        <DropdownMenuLabel>Créer</DropdownMenuLabel>
                        <DropdownMenuSeparator />
                        {clinicModules
                            .filter((module) => quickCreateSlugs.includes(module.slug))
                            .map((module) => (
                                <DropdownMenuItem key={module.slug} asChild>
                                    <Link href={module.href}>
                                        <module.icon className="mr-2" />
                                        {module.actionLabel}
                                    </Link>
                                </DropdownMenuItem>
                            ))}
                    </DropdownMenuContent>
                </DropdownMenu>

                <Button
                    variant="ghost"
                    size="icon"
                    className="size-9 rounded-full"
                    aria-label="Messages"
                >
                    <MessageSquare className="size-5 text-muted-foreground" />
                </Button>

                <Button
                    variant="ghost"
                    size="icon"
                    className="relative size-9 rounded-full"
                    aria-label="Notifications"
                    asChild
                >
                    <Link href={clinicRoutes.notifications()}>
                        <Bell className="size-5 text-muted-foreground" />
                        <span className="absolute top-1 right-1 flex size-4 items-center justify-center rounded-full bg-rose-500 text-[9px] font-bold text-white">
                            6
                        </span>
                    </Link>
                </Button>

                {auth.user && (
                    <DropdownMenu>
                        <DropdownMenuTrigger asChild>
                            <button
                                type="button"
                                className="ml-2 flex items-center gap-3 rounded-xl px-2 py-1 hover:bg-accent"
                            >
                                <Avatar className="size-9">
                                    <AvatarImage src={auth.user.avatar} alt={auth.user.name} />
                                    <AvatarFallback className="bg-secondary text-secondary-foreground">
                                        {getInitials(auth.user.name)}
                                    </AvatarFallback>
                                </Avatar>
                                <span className="hidden text-left md:grid">
                                    <span className="text-sm font-semibold text-foreground">
                                        {auth.user.name}
                                    </span>
                                    <span className="text-xs text-muted-foreground">
                                        {auth.user.email}
                                    </span>
                                </span>
                                <ChevronDown className="hidden size-4 text-muted-foreground md:block" />
                            </button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end" className="w-56">
                            <UserMenuContent user={auth.user} />
                        </DropdownMenuContent>
                    </DropdownMenu>
                )}
            </div>
        </header>
    );
}
