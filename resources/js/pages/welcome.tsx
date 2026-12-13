import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowRight, BrainCircuit, Cloud, ShieldCheck, Zap } from 'lucide-react';
import { BrandLogo } from '@/components/clinic/brand-logo';
import { Button } from '@/components/ui/button';
import { clinicModules } from '@/lib/clinic-modules';
import { dashboard, login, register } from '@/routes';

const highlights = [
    { label: 'Sécurisé & fiable', icon: ShieldCheck },
    { label: 'Rapide & performant', icon: Zap },
    { label: 'Accessible partout', icon: Cloud },
    { label: 'Propulsé par l’IA', icon: BrainCircuit },
];

export default function Welcome() {
    const { auth } = usePage().props;

    return (
        <>
            <Head title="Gestion clinique & hospitalière intelligente" />
            <div className="min-h-screen bg-gradient-to-b from-secondary/60 via-background to-background">
                <header className="mx-auto flex max-w-7xl items-center justify-between px-6 py-5">
                    <BrandLogo />
                    <nav className="flex items-center gap-2">
                        {auth.user ? (
                            <Button asChild>
                                <Link href={dashboard()}>Tableau de bord</Link>
                            </Button>
                        ) : (
                            <>
                                <Button variant="ghost" asChild>
                                    <Link href={login()}>Se connecter</Link>
                                </Button>
                                <Button asChild>
                                    <Link href={register()}>Créer un compte</Link>
                                </Button>
                            </>
                        )}
                    </nav>
                </header>

                <main className="mx-auto max-w-7xl px-6 pb-20">
                    <section className="grid items-center gap-10 py-12 lg:grid-cols-2 lg:py-20">
                        <div>
                            <h1 className="text-4xl leading-tight font-bold tracking-tight text-foreground md:text-5xl">
                                Une clinique connectée,{' '}
                                <span className="text-primary">
                                    pour une santé mieux prise en charge
                                </span>
                            </h1>
                            <p className="mt-5 max-w-lg text-muted-foreground">
                                Patients, rendez-vous, consultations, laboratoire,
                                pharmacie, hospitalisation et facturation réunis
                                dans une seule plateforme.
                            </p>
                            <Button size="lg" className="mt-8" asChild>
                                <Link href={auth.user ? dashboard() : login()}>
                                    Accéder à la plateforme <ArrowRight />
                                </Link>
                            </Button>
                        </div>
                        <div className="grid grid-cols-2 gap-4">
                            {highlights.map(({ label, icon: Icon }) => (
                                <div
                                    key={label}
                                    className="flex flex-col items-center gap-3 rounded-2xl border bg-card p-6 text-center shadow-sm shadow-primary/5"
                                >
                                    <span className="flex size-12 items-center justify-center rounded-xl bg-secondary text-primary">
                                        <Icon className="size-6" />
                                    </span>
                                    <span className="text-sm font-semibold text-foreground">
                                        {label}
                                    </span>
                                </div>
                            ))}
                        </div>
                    </section>

                    <section>
                        <h2 className="text-xl font-semibold text-foreground">
                            Tous les modules de votre établissement
                        </h2>
                        <div className="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
                            {clinicModules.map((module) => (
                                <div
                                    key={module.slug}
                                    className="rounded-2xl border bg-card p-4 shadow-sm shadow-primary/5"
                                >
                                    <module.icon className="size-5 text-primary" />
                                    <p className="mt-3 text-sm font-semibold text-foreground">
                                        {module.title}
                                    </p>
                                    <p className="mt-1 text-xs text-muted-foreground">
                                        {module.description}
                                    </p>
                                </div>
                            ))}
                        </div>
                    </section>
                </main>
            </div>
        </>
    );
}
