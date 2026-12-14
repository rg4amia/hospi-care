import { Head, Link } from '@inertiajs/react';
import { AlertTriangle, ArrowLeft, RefreshCw } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';

export default function MediCoreErrorPage({ title = 'Une erreur est survenue', description = 'Le service MediCore rencontre actuellement un problème temporaire.' }: { title?: string; description?: string }) {
    return (
        <div className="flex min-h-screen items-center justify-center bg-background p-4">
            <Head title={title} />
            <Card className="w-full max-w-2xl">
                <CardHeader>
                    <div className="mb-2 flex size-12 items-center justify-center rounded-2xl bg-rose-50 text-rose-600 dark:bg-rose-500/15 dark:text-rose-300">
                        <AlertTriangle className="size-6" />
                    </div>
                    <CardTitle>{title}</CardTitle>
                    <CardDescription>{description}</CardDescription>
                </CardHeader>
                <CardContent className="flex flex-wrap gap-3">
                    <Button asChild>
                        <Link href="/">
                            <ArrowLeft className="mr-2 size-4" />
                            Retour à l’accueil
                        </Link>
                    </Button>
                    <Button variant="outline" onClick={() => window.location.reload()}>
                        <RefreshCw className="mr-2 size-4" />
                        Réessayer
                    </Button>
                </CardContent>
            </Card>
        </div>
    );
}
