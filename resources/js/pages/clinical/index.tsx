import { Head, Link } from '@inertiajs/react';
import { ArrowRight, FileText, HeartPulse, LayoutDashboard, Users } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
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

const modules = [
    {
        title: 'Patients',
        description: 'Dossiers patients, recherche, doublons et identité clinique.',
        icon: Users,
    },
    {
        title: 'Appointments',
        description: 'Disponibilités, réservation, confirmation et reprogrammation.',
        icon: LayoutDashboard,
    },
    {
        title: 'Consultations',
        description: 'Notes médicales, diagnostic, traitement et suivi du soin.',
        icon: HeartPulse,
    },
    {
        title: 'Documents',
        description: 'Examens, ordonnances, pièces jointes et traçabilité.',
        icon: FileText,
    },
];

export default function ClinicalIndex() {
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
                            Cette page de départ rassemble les premiers domaines du produit :
                            patients, rendez-vous, consultations et documents.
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
                    {modules.map((item) => (
                        <Card key={item.title}>
                            <CardHeader>
                                <CardTitle className="flex items-center gap-2 text-base">
                                    <item.icon className="size-4 text-primary" />
                                    {item.title}
                                </CardTitle>
                                <CardDescription>{item.description}</CardDescription>
                            </CardHeader>
                            <CardContent>
                                <p className="text-sm text-muted-foreground">
                                    Squelette prêt pour les écrans métier et les flux validés.
                                </p>
                            </CardContent>
                        </Card>
                    ))}
                </div>
            </section>
        </>
    );
}

ClinicalIndex.layout = {
    breadcrumbs,
};
