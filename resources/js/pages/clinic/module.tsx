import { Head, Link } from '@inertiajs/react';
import { ArrowRight, Sparkles } from 'lucide-react';
import { PageHeader } from '@/components/clinic/page-header';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { dashboard } from '@/routes';
import { findClinicModule } from '@/lib/clinic-modules';
import type { ClinicModuleSlug } from '@/lib/clinic-modules';

export default function ClinicModulePage({ module: slug }: { module: ClinicModuleSlug }) {
    const module = findClinicModule(slug);

    if (!module) {
        return null;
    }

    const ModuleIcon = module.icon;

    return (
        <>
            <Head title={module.title} />
            <div className="grid gap-5">
                <PageHeader
                    title={module.title}
                    description={module.description}
                    actions={
                        <Button asChild>
                            <Link href={dashboard()}>
                                Retour au dashboard
                                <ArrowRight className="ml-2 size-4" />
                            </Link>
                        </Button>
                    }
                />

                <div className="grid gap-4 lg:grid-cols-[1.3fr_0.9fr]">
                    <Card>
                        <CardHeader>
                            <CardTitle className="flex items-center gap-2 text-base">
                                <ModuleIcon className="size-4 text-primary" />
                                Vue branchée sur les vraies routes
                            </CardTitle>
                            <CardDescription>
                                Le module ne s’appuie plus sur des tableaux de démonstration.
                                Les données métier viendront directement du backend dédié.
                            </CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-4 text-sm text-muted-foreground">
                            <p>
                                Cette page conserve le même point d’entrée, mais elle affiche
                                maintenant un état neutre et lisible à la place des faux patients,
                                tickets et lignes de tableau.
                            </p>
                            <div className="grid gap-3 sm:grid-cols-2">
                                <div className="rounded-xl border bg-muted/30 p-4">
                                    <p className="text-xs uppercase tracking-wide">Slug</p>
                                    <p className="mt-1 font-medium text-foreground">{module.slug}</p>
                                </div>
                                <div className="rounded-xl border bg-muted/30 p-4">
                                    <p className="text-xs uppercase tracking-wide">Groupe</p>
                                    <p className="mt-1 font-medium text-foreground">{module.group}</p>
                                </div>
                                <div className="rounded-xl border bg-muted/30 p-4">
                                    <p className="text-xs uppercase tracking-wide">Action principale</p>
                                    <p className="mt-1 font-medium text-foreground">{module.actionLabel}</p>
                                </div>
                                <div className="rounded-xl border bg-muted/30 p-4">
                                    <p className="text-xs uppercase tracking-wide">Statut</p>
                                    <p className="mt-1 font-medium text-foreground">Prêt à brancher</p>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <Card className="border-dashed">
                        <CardHeader>
                            <CardTitle className="flex items-center gap-2 text-base">
                                <Sparkles className="size-4 text-primary" />
                                Ce qui a été retiré
                            </CardTitle>
                            <CardDescription>
                                Les données fictives de ce module ne sont plus rendues dans le
                                front.
                            </CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-3 text-sm text-muted-foreground">
                            <p>• plus de tableaux hardcodés</p>
                            <p>• plus de patients ou tickets de démonstration</p>
                            <p>• plus de previews spécifiques au module</p>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </>
    );
}
