import { Link } from '@inertiajs/react';
import { BrainCircuit, ShieldCheck, Zap } from 'lucide-react';
import { BrandLogo } from '@/components/clinic/brand-logo';
import { home } from '@/routes';
import type { AuthLayoutProps } from '@/types';

const highlights = [
    { label: 'Sécurisé & fiable', icon: ShieldCheck },
    { label: 'Rapide & performant', icon: Zap },
    { label: 'Propulsé par l’IA', icon: BrainCircuit },
];

export default function AuthSplitLayout({
    children,
    title,
    description,
}: AuthLayoutProps) {
    return (
        <div className="grid min-h-dvh lg:grid-cols-2">
            <div className="relative hidden flex-col justify-between overflow-hidden bg-primary p-10 text-primary-foreground lg:flex">
                <div className="absolute -top-24 -right-24 size-96 rounded-full bg-white/10" />
                <div className="absolute -bottom-32 -left-16 size-80 rounded-full bg-white/5" />
                <Link href={home()} className="relative flex items-center gap-3">
                    <BrandLogo compact className="[&>div]:bg-white [&>div]:text-primary" />
                    <span className="text-xl font-bold">MediCore AI</span>
                </Link>
                <div className="relative max-w-md">
                    <h2 className="text-3xl leading-tight font-semibold">
                        Une clinique connectée, pour une santé mieux prise en
                        charge.
                    </h2>
                    <ul className="mt-8 grid gap-3">
                        {highlights.map(({ label, icon: Icon }) => (
                            <li key={label} className="flex items-center gap-3 text-sm text-primary-foreground/90">
                                <span className="flex size-8 items-center justify-center rounded-lg bg-white/15">
                                    <Icon className="size-4" />
                                </span>
                                {label}
                            </li>
                        ))}
                    </ul>
                </div>
                <p className="relative text-xs text-primary-foreground/70">
                    Gestion clinique & hospitalière intelligente
                </p>
            </div>
            <div className="flex items-center justify-center p-6 sm:p-10">
                <div className="flex w-full max-w-sm flex-col gap-6">
                    <Link href={home()} className="lg:hidden">
                        <BrandLogo />
                    </Link>
                    <div className="grid gap-1">
                        <h1 className="text-2xl font-bold tracking-tight">{title}</h1>
                        <p className="text-sm text-muted-foreground">{description}</p>
                    </div>
                    {children}
                </div>
            </div>
        </div>
    );
}
