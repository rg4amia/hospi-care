import { Head, Link } from '@inertiajs/react';
import { ArrowRight } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { clinicModules } from '@/lib/clinic-modules';
import { dashboard } from '@/routes';
import clinical from '@/routes/clinical';
import type { BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard(),
    },
    {
        title: 'Clinical',
        href: clinical.index(),
    },
];

export default function Clinical() {
    return (
        <>
            <Head title="Clinical" />

            <section className="space-y-6 p-4 md:p-6">
                <div className="flex flex-col gap-4 rounded-xl border border-sidebar-border/70 bg-background p-6 dark:border-sidebar-border">
                    <div className="space-y-2">
                        <p className="text-sm font-medium text-muted-foreground">
                            Plateforme de gestion clinique
                        </p>
                        <h1 className="text-2xl font-semibold tracking-tight">
                            Socle fonctionnel du parcours patient
                        </h1>
                        <p className="max-w-3xl text-sm text-muted-foreground">
                            Les modules métier sont branchés sur les vraies routes Inertia et
                            renvoient désormais vers les écrans dédiés au lieu de jeux de données
                            fictifs.
                        </p>
                    </div>
                    <div className="flex flex-wrap gap-3">
                        <Button asChild>
                            <Link href={dashboard()}>
                                Ouvrir le dashboard
                                <ArrowRight className="ml-2 size-4" />
                            </Link>
                        </Button>
                    </div>
                </div>

                <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                    {clinicModules.map((item) => (
                        <Card key={item.slug}>
                            <CardHeader>
                                <CardTitle className="flex items-center gap-2 text-base">
                                    <item.icon className="size-4 text-primary" />
                                    {item.title}
                                </CardTitle>
                                <CardDescription>{item.description}</CardDescription>
                            </CardHeader>
                            <CardContent className="flex items-center justify-between gap-3">
                                <div className="space-y-1 text-sm text-muted-foreground">
                                    <p>{item.group}</p>
                                    <p>{item.actionLabel}</p>
                                </div>
                                <Button asChild variant="outline" size="sm">
                                    <Link href={item.href}>Ouvrir</Link>
                                </Button>
                            </CardContent>
                        </Card>
                    ))}
                </div>
            </section>
        </>
    );
}

Clinical.layout = {
    breadcrumbs,
};
